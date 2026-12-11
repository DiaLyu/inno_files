<?php

/**
 * @global CMain $APPLICATION
 */

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\AdminPageNavigation;
use Comly\ImageConverter\Admin\WorkerStatus;
use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Domain\QueueStatus;
use Comly\ImageConverter\Domain\TargetFormat;
use Comly\ImageConverter\Image\BackupCleaner;
use Comly\ImageConverter\Image\FileReplacer;
use Comly\ImageConverter\Image\Maintenance;
use Comly\ImageConverter\Module;
use Comly\ImageConverter\Queue\ArchiveEnqueuer;
use Comly\ImageConverter\Queue\QueueRepository;
use Comly\ImageConverter\Queue\QueueTable;

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php';

Loc::loadMessages(__FILE__);

$moduleId = 'comly.imageconverter';
$moduleRight = $APPLICATION->GetGroupRight($moduleId);

if ($moduleRight < 'R') {
    $APPLICATION->AuthForm(Loc::getMessage('ACCESS_DENIED'));
}

if (!Loader::includeModule($moduleId)) {
    require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';
    CAdminMessage::ShowMessage(Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_NOT_INSTALLED'));
    require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';

    return;
}

$request = Application::getInstance()->getContext()->getRequest();
$queue = Module::get(QueueRepository::class);
$settingsRepository = Module::get(SettingsRepository::class);
$canWrite = $moduleRight >= 'W';
$tableId = 'tbl_comly_imageconverter_queue';
$sort = new CAdminSorting($tableId, 'ID', 'desc');
$adminList = new CAdminList($tableId, $sort);
$notice = null;
// Сколько секунд может длиться одно действие из меню, чтобы не упереться в лимиты веб-сервера.
$actionTimeLimit = 20;

$action = (string) $request->getPost('queue_action');

$queueActions = [
    'enqueue_archive' => static function () use (&$action, $actionTimeLimit): int {
        $result = Module::get(ArchiveEnqueuer::class)->enqueueAll(ArchiveEnqueuer::MAX_BATCH, $actionTimeLimit);

        if (!$result['finished']) {
            $action = 'enqueue_archive_partial';
        }

        return $result['added'];
    },
    'retry_errors' => static fn (): int => $queue->retryErrors(),
    'cleanup_backup' => static fn (): int => Module::get(BackupCleaner::class)
        ->removeOlderThan($settingsRepository->get()->backupRetentionDays),
    'reset_archive' => static function (): int {
        Module::get(ArchiveEnqueuer::class)->reset();

        return 0;
    },
    'clean_orphans' => static function () use (&$action, $actionTimeLimit): int {
        $result = Module::get(Maintenance::class)->cleanOrphans($actionTimeLimit);

        if (!$result['finished']) {
            $action = 'clean_orphans_partial';
        }

        return $result['removed'] + $result['tasks'];
    },
    'purge_variants' => static fn (): int => Module::get(Maintenance::class)->purgeVariants()['tasks'],
];

if (isset($queueActions[$action]) && $canWrite && check_bitrix_sessid()) {
    $count = $queueActions[$action]();
    LocalRedirect($APPLICATION->GetCurPageParam('done=' . $action . '&count=' . $count, ['done', 'count']));
}

if ($canWrite && ($ids = $adminList->GroupAction())) {
    $ids = array_map('intval', $ids);

    switch ($adminList->GetAction()) {
        case 'retry':
            $queue->retryErrors($ids);
            break;
        case 'delete':
            $queue->deleteByIds($ids);
            break;
        case 'restore':
            foreach ($ids as $id) {
                $row = $queue->findBackup($id);

                if ($row === null) {
                    continue;
                }

                try {
                    Module::get(FileReplacer::class)->restore((int) $row['FILE_ID'], $row['SOURCE_PATH'], $row['BACKUP_PATH']);
                    $queue->markRestored($id);
                } catch (\Throwable $exception) {
                    $adminList->AddGroupError($exception->getMessage(), $id);
                }
            }
            break;
    }
}

$filterFields = ['find_status', 'find_format', 'find_path'];
$adminList->InitFilter($filterFields);
$filter = [];

if (!empty($find_status) && QueueStatus::tryFrom($find_status) !== null) {
    $filter['=STATUS'] = $find_status;
}

if (!empty($find_format)) {
    $filter['=TARGET_FORMAT'] = $find_format;
}

if (!empty($find_path)) {
    $filter['%SOURCE_PATH'] = $find_path;
}

$sortableFields = ['ID', 'STATUS', 'PRIORITY', 'ATTEMPTS', 'UPDATED_AT', 'SOURCE_SIZE', 'RESULT_SIZE'];
$by = in_array(strtoupper((string) $by), $sortableFields, true) ? strtoupper($by) : 'ID';
$order = strtoupper((string) $order) === 'ASC' ? 'ASC' : 'DESC';

$navigation = new AdminPageNavigation('nav_' . $tableId);
$result = QueueTable::getList([
    'select' => ['*'],
    'filter' => $filter,
    'order' => [$by => $order],
    'count_total' => true,
    'offset' => $navigation->getOffset(),
    'limit' => $navigation->getLimit(),
]);
$navigation->setRecordCount($result->getCount());
$adminList->setNavigation($navigation, Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_NAV'));

$adminList->AddHeaders([
    ['id' => 'ID', 'content' => 'ID', 'sort' => 'ID', 'default' => true],
    ['id' => 'STATUS', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_STATUS'), 'sort' => 'STATUS', 'default' => true],
    ['id' => 'TARGET_FORMAT', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_FORMAT'), 'default' => false],
    ['id' => 'SOURCE_PATH', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_SOURCE'), 'default' => true],
    ['id' => 'FILE_ID', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_FILE_ID'), 'default' => false],
    ['id' => 'SAVING', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_SAVING'), 'sort' => 'RESULT_SIZE', 'default' => true],
    ['id' => 'PRIORITY', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_PRIORITY'), 'sort' => 'PRIORITY', 'default' => false],
    ['id' => 'ATTEMPTS', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_ATTEMPTS'), 'sort' => 'ATTEMPTS', 'default' => false],
    ['id' => 'ERROR', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_ERROR'), 'default' => true],
    ['id' => 'BACKUP_PATH', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_BACKUP'), 'default' => false],
    ['id' => 'UPDATED_AT', 'content' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_UPDATED'), 'sort' => 'UPDATED_AT', 'default' => true],
]);

$describe = static function (array $item): string {
    $code = (string) $item['ERROR'];

    if ($code === '') {
        return '';
    }

    if (($text = Loc::getMessage('COMLY_IMAGECONVERTER_REASON_' . strtoupper($code))) !== null && $text !== '') {
        return $text;
    }

    $title = Loc::getMessage($item['STATUS'] === QueueStatus::Error->value
        ? 'COMLY_IMAGECONVERTER_REASON_FAILED'
        : 'COMLY_IMAGECONVERTER_REASON_RETRYING');

    return $title . '<br><small style="color:#888">' . htmlspecialcharsbx(mb_substr($code, 0, 300)) . '</small>';
};

$paths = Module::get(Paths::class);
/*
 * Точки в пути кодируются: обработчики OnEndBufferContent других модулей правят страницу
 * заменой подстрок (например, dw.deluxe: «logo.png» → «logo.png?v=…»), и «logo.png.webp»
 * превращался в «logo.png?v=.webp». Веб-сервер раскодирует %2E и отдаст тот же файл.
 */
$url = static fn (string $path): string => str_replace('.', '%2E', implode('/', array_map('rawurlencode', explode('/', $path))));
$pathText = static fn (string $path): string => str_replace('.', '&#46;', htmlspecialcharsbx($path));

/**
 * Оригинал и версия в WebP/AVIF. В режиме замены оригинал лежит в backup,
 * а версия в WebP/AVIF — на месте файла из b_file.
 */
$previewPaths = static function (array $item) use ($paths): array {
    if (!empty($item['BACKUP_PATH'])) {
        $result = (int) $item['FILE_ID'] > 0 ? (string) CFile::GetPath((int) $item['FILE_ID']) : '';

        return [$item['BACKUP_PATH'], $result];
    }

    $format = TargetFormat::tryFrom((string) $item['TARGET_FORMAT']);

    return [
        $item['SOURCE_PATH'],
        $format !== null && $item['STATUS'] === QueueStatus::Done->value ? $paths->variantPaths()->variant($item['SOURCE_PATH'], $format) : '',
    ];
};

$thumb = static function (string $path, string $caption) use ($paths, $url): string {
    if ($path === '' || !is_file($paths->documentRoot . $path)) {
        return '';
    }

    $href = htmlspecialcharsbx($url($path));

    return '<a class="comly-thumb" href="' . $href . '" target="_blank" title="' . htmlspecialcharsbx(Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_OPEN')) . '">'
        . '<img src="' . $href . '" loading="lazy" alt="">' . htmlspecialcharsbx($caption) . '</a>';
};

while ($item = $result->fetch()) {
    $row = &$adminList->AddRow($item['ID'], $item);
    [$originalPath, $resultPath] = $previewPaths($item);
    // В колонке «Картинка»: её набор колонок пользователя не скрывает.
    $preview = $thumb($originalPath, Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_ORIGINAL'))
        . $thumb($resultPath, strtoupper((string) $item['TARGET_FORMAT']));
    $row->AddViewField('STATUS', Loc::getMessage('COMLY_IMAGECONVERTER_STATUS_' . $item['STATUS']) ?: htmlspecialcharsbx($item['STATUS']));
    $row->AddViewField('SOURCE_PATH', ($preview !== '' ? '<div class="comly-compare">' . $preview . '</div>' : '')
        . '<a href="' . htmlspecialcharsbx($url($item['SOURCE_PATH'])) . '" target="_blank" style="word-break:break-all">'
        . $pathText($item['SOURCE_PATH']) . '</a>');
    $row->AddViewField('ERROR', $describe($item));
    $row->AddViewField('BACKUP_PATH', '<span style="word-break:break-all">' . htmlspecialcharsbx((string) $item['BACKUP_PATH']) . '</span>');
    $row->AddViewField('SAVING', $item['RESULT_SIZE'] !== null && (int) $item['SOURCE_SIZE'] > 0
        ? CFile::FormatSize((int) $item['SOURCE_SIZE']) . ' → ' . CFile::FormatSize((int) $item['RESULT_SIZE'])
            . ' (' . round(100 - $item['RESULT_SIZE'] / $item['SOURCE_SIZE'] * 100) . '%)'
        : '');

    $actions = [];

    if ($canWrite && $item['STATUS'] === QueueStatus::Error->value) {
        $actions[] = ['TEXT' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_RETRY'), 'ACTION' => $adminList->ActionDoGroup($item['ID'], 'retry')];
    }

    if ($canWrite && !empty($item['BACKUP_PATH'])) {
        $actions[] = ['TEXT' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_RESTORE'), 'ACTION' => $adminList->ActionDoGroup($item['ID'], 'restore')];
    }

    if ($canWrite) {
        $actions[] = ['TEXT' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_DELETE'), 'ACTION' => $adminList->ActionDoGroup($item['ID'], 'delete')];
    }

    $row->AddActions($actions);
}

$settingsUrl = '/bitrix/admin/settings.php?lang=' . LANGUAGE_ID . '&mid=comly.imageconverter&mid_menu=1';
$contextMenu = [[
    'TEXT' => Loc::getMessage('COMLY_IMAGECONVERTER_ACTION_SETTINGS'),
    'TITLE' => Loc::getMessage('COMLY_IMAGECONVERTER_ACTION_SETTINGS_TITLE'),
    'LINK' => $settingsUrl,
    'ICON' => 'btn_list',
]];

if ($canWrite) {
    $adminList->AddGroupActionTable([
        'retry' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_RETRY'),
        'restore' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_RESTORE'),
        'delete' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_DELETE'),
    ], ['disable_action_target' => true]);

    $submit = static fn (string $queueAction): string => 'BX.submit(BX("comly-queue-action-' . $queueAction . '"))';
    $label = static fn (string $queueAction, string $suffix = ''): string => (string) Loc::getMessage('COMLY_IMAGECONVERTER_ACTION_' . strtoupper($queueAction) . $suffix);

    foreach (['enqueue_archive', 'retry_errors'] as $queueAction) {
        $contextMenu[] = ['TEXT' => $label($queueAction), 'TITLE' => $label($queueAction, '_TITLE'), 'LINK' => 'javascript:' . $submit($queueAction)];
    }

    $contextMenu[] = [
        'TEXT' => Loc::getMessage('COMLY_IMAGECONVERTER_ACTION_MORE'),
        'MENU' => [
            ...array_map(
                static fn (string $queueAction): array => ['TEXT' => $label($queueAction), 'TITLE' => $label($queueAction, '_TITLE'), 'ACTION' => $submit($queueAction)],
                ['clean_orphans', 'reset_archive', 'cleanup_backup']
            ),
            ['SEPARATOR' => true],
            [
                'TEXT' => $label('purge_variants'),
                'TITLE' => $label('purge_variants', '_TITLE'),
                'ACTION' => 'if (confirm(' . CUtil::PhpToJSObject($label('purge_variants', '_CONFIRM')) . ')) ' . $submit('purge_variants'),
            ],
        ],
    ];
}

$adminList->AddAdminContextMenu($contextMenu, false);

$adminList->CheckListMode();

$statistics = $queue->statistics();
$archiveRemaining = Module::get(ArchiveEnqueuer::class)->remaining();
$APPLICATION->SetTitle(Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_TITLE'));

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';
?>
<style>
    .comly-compare { margin-bottom: 4px; white-space: nowrap; }
    .comly-thumb { display: inline-block; margin: 0 4px 0 0; font-size: 11px; color: #555; text-align: center; vertical-align: top; white-space: normal; }
    .comly-thumb img { display: block; width: 56px; height: 56px; object-fit: contain; margin-bottom: 2px; border: 1px solid #dde0e3; background: #fff; }
</style>
<?php
if (!$settingsRepository->get()->enabled) {
    CAdminMessage::ShowMessage([
        'TYPE' => 'ERROR',
        'MESSAGE' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_DISABLED_TITLE'),
        'DETAILS' => Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_DISABLED_TEXT', [
            '#SETTINGS_URL#' => $settingsUrl,
        ]),
        'HTML' => true,
    ]);
}

Module::get(WorkerStatus::class)->show($settingsRepository->get());

if (($done = (string) $request->get('done')) !== '') {
    CAdminMessage::ShowNote(Loc::getMessage('COMLY_IMAGECONVERTER_DONE_' . strtoupper($done), ['#COUNT#' => (int) $request->get('count')]));
}
?>
<?= BeginNote() ?><?= Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_INTRO') ?><?= EndNote() ?>
<div class="adm-info-message-wrap">
    <div class="adm-info-message">
        <?php foreach ($statistics['counts'] as $status => $count): ?>
            <?= Loc::getMessage('COMLY_IMAGECONVERTER_STATUS_' . $status) ?>: <b><?= (int) $count ?></b>&nbsp;&nbsp;
        <?php endforeach; ?>
        <br><?= Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_SAVED', ['#SIZE#' => CFile::FormatSize($statistics['saved_bytes'])]) ?>
        <br><?= $archiveRemaining > 0
            ? Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_ARCHIVE_REMAINING', ['#COUNT#' => $archiveRemaining])
            : Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_ARCHIVE_DONE') ?>
    </div>
</div>

<?php foreach ($canWrite ? array_keys($queueActions) : [] as $queueAction): ?>
    <form id="comly-queue-action-<?= $queueAction ?>" method="post" action="<?= $APPLICATION->GetCurPageParam('', ['done', 'count']) ?>">
        <?= bitrix_sessid_post() ?>
        <input type="hidden" name="queue_action" value="<?= $queueAction ?>">
    </form>
<?php endforeach; ?>

<form name="find_form" method="get" action="<?= $APPLICATION->GetCurPage() ?>">
    <?php
    $filterControl = new CAdminFilter($tableId . '_filter', [
        Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_FORMAT'),
        Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_SOURCE'),
    ]);
    $filterControl->Begin();
    ?>
    <tr>
        <td><?= Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_STATUS') ?>:</td>
        <td>
            <select name="find_status">
                <option value=""><?= Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_ANY') ?></option>
                <?php foreach (QueueStatus::cases() as $status): ?>
                    <option value="<?= $status->value ?>"<?= ($find_status ?? '') === $status->value ? ' selected' : '' ?>>
                        <?= Loc::getMessage('COMLY_IMAGECONVERTER_STATUS_' . $status->value) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
    <tr>
        <td><?= Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_FORMAT') ?>:</td>
        <td>
            <select name="find_format">
                <option value=""><?= Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_ANY') ?></option>
                <option value="webp"<?= ($find_format ?? '') === 'webp' ? ' selected' : '' ?>>WebP</option>
                <option value="avif"<?= ($find_format ?? '') === 'avif' ? ' selected' : '' ?>>AVIF</option>
            </select>
        </td>
    </tr>
    <tr>
        <td><?= Loc::getMessage('COMLY_IMAGECONVERTER_QUEUE_SOURCE') ?>:</td>
        <td><input type="text" name="find_path" size="40" value="<?= htmlspecialcharsbx($find_path ?? '') ?>"></td>
    </tr>
    <?php
    $filterControl->Buttons(['table_id' => $tableId, 'url' => $APPLICATION->GetCurPage(), 'form' => 'find_form']);
    $filterControl->End();
    ?>
</form>
<?php
$adminList->DisplayList();

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
