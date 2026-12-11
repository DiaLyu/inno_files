<?php

/**
 * @global CMain $APPLICATION
 */

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Comly\ImageConverter\Admin\WorkerStatus;
use Comly\ImageConverter\Config\LoadProfile;
use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Config\Settings;
use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Domain\QueueStatus;
use Comly\ImageConverter\Environment\CapabilityChecker;
use Comly\ImageConverter\Environment\CronCommand;
use Comly\ImageConverter\Environment\LoadGuard;
use Comly\ImageConverter\Exception\SettingsValidationException;
use Comly\ImageConverter\Module;
use Comly\ImageConverter\Queue\QueueRepository;
use Comly\ImageConverter\Worker\RunProfile;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

$module_id = 'comly.imageconverter';

Loc::loadMessages(Application::getDocumentRoot() . BX_ROOT . '/modules/main/options.php');
Loc::loadMessages(__FILE__);

$moduleRight = $APPLICATION->GetGroupRight($module_id);

if ($moduleRight < 'R') {
    $APPLICATION->AuthForm(Loc::getMessage('ACCESS_DENIED'));
}

if (!Loader::includeModule($module_id)) {
    CAdminMessage::ShowMessage(Loc::getMessage('COMLY_IMAGECONVERTER_MODULE_NOT_INSTALLED'));

    return;
}

$request = Application::getInstance()->getContext()->getRequest();
$settingsRepository = Module::get(SettingsRepository::class);
$capabilityChecker = Module::get(CapabilityChecker::class);
$paths = Module::get(Paths::class);
$errors = [];

$fieldNames = [
    'load_profile', 'quality_profile', 'storage_mode', 'quality_mode', 'engine',
    'webp_quality', 'avif_quality', 'min_saving_percent',
    'normal_time_limit', 'normal_file_limit', 'bulk_time_limit', 'bulk_file_limit',
    'max_source_size_mb', 'max_megapixels', 'max_load_average', 'load_share_percent', 'pause_ms', 'memory_limit_mb',
    'source_dirs', 'exclude_paths', 'exclude_pages', 'backup_retention_days',
];
$flagNames = ['enabled', 'delivery_enabled', 'delivery_check_accept', 'lazy_discovery'];

$isSubmit = $request->isPost()
    && ($request->getPost('Update') !== null || $request->getPost('Apply') !== null || $request->getPost('RestoreDefaults') !== null)
    && $moduleRight >= 'W'
    && check_bitrix_sessid();

if ($isSubmit) {
    if ($request->getPost('RestoreDefaults') !== null) {
        $settingsRepository->restoreDefaults();
    } else {
        $values = [];

        foreach ($fieldNames as $name) {
            $values[$name] = (string) $request->getPost($name);
        }

        foreach ($flagNames as $name) {
            $values[$name] = $request->getPost($name) === 'Y' ? 'Y' : 'N';
        }

        $values['formats'] = implode(',', array_map('strval', (array) $request->getPost('formats')));

        try {
            $candidate = Settings::fromArray($values);
            $problem = $candidate->enabled ? $capabilityChecker->getProblem($candidate) : null;

            if ($problem !== null) {
                $errors[] = Loc::getMessage('COMLY_IMAGECONVERTER_ERROR_ENGINE', ['#DETAILS#' => htmlspecialcharsbx($problem)]);
            } else {
                $settingsRepository->save($values);
            }
        } catch (SettingsValidationException $exception) {
            $errors[] = Loc::getMessage('COMLY_IMAGECONVERTER_ERROR_' . strtoupper($exception->reason === 'invalid' ? $exception->field : $exception->reason))
                ?: Loc::getMessage('COMLY_IMAGECONVERTER_ERROR_FIELD', ['#FIELD#' => $exception->field]);
        }
    }

    if ($errors === []) {
        // Сохранение вкладки «Доступ».
        $Update = $request->getPost('Update') ?? $request->getPost('Apply') ?? '';
        $REQUEST_METHOD = 'POST';
        ob_start();
        require Application::getDocumentRoot() . BX_ROOT . '/modules/main/admin/group_rights.php';
        ob_end_clean();

        LocalRedirect($APPLICATION->GetCurPage() . '?' . http_build_query([
            'mid' => $module_id,
            'lang' => LANGUAGE_ID,
            'mid_menu' => $request->get('mid_menu'),
            'comly_imageconverter_tabs_active_tab' => $request->getPost('comly_imageconverter_tabs_active_tab'),
        ]));
    }
}

$settings = $settingsRepository->get();
$current = $errors === [] ? $settings->toArray() : array_merge($settings->toArray(), $values ?? []);
$currentFormats = explode(',', $current['formats']);
$status = $capabilityChecker->getStatus();
$statistics = Module::get(QueueRepository::class)->statistics();
$counts = $statistics['counts'];
$loadGuard = new LoadGuard($settings->maxLoadAverage, $settings->loadSharePercent);
$readOnly = $moduleRight < 'W' ? ' disabled' : '';
$cronCommand = Module::get(CronCommand::class);
$variantRoot = $paths->variantPaths()->root();
$queueUrl = '/bitrix/admin/comly_imageconverter_queue.php?lang=' . LANGUAGE_ID;
$arModuleVersion = [];
include __DIR__ . '/install/version.php';
$moduleVersion = (string) ($arModuleVersion['VERSION'] ?? '');
// SVG встраиваются в страницу: каталог модуля из браузера недоступен.
$brandImage = static fn (string $name): string => (string) @file_get_contents(__DIR__ . '/install/images/' . basename($name));
$number = static fn (int $value): string => number_format($value, 0, ',', ' ');
$avifSupported = $status['imagick_avif'] || $status['gd_avif'];
$webpSupported = $status['imagick_webp'] || $status['gd_webp'];

$message = static fn (string $code, array $replace = []): string => (string) Loc::getMessage('COMLY_IMAGECONVERTER_' . $code, $replace);

$tabControl = new CAdminTabControl('comly_imageconverter_tabs', [
    ['DIV' => 'main', 'TAB' => $message('TAB_MAIN'), 'TITLE' => $message('TAB_MAIN_TITLE')],
    ['DIV' => 'site', 'TAB' => $message('TAB_SITE'), 'TITLE' => $message('TAB_SITE_TITLE')],
    ['DIV' => 'load', 'TAB' => $message('TAB_LOAD'), 'TITLE' => $message('TAB_LOAD_TITLE')],
    ['DIV' => 'help', 'TAB' => $message('TAB_HELP'), 'TITLE' => $message('TAB_HELP_TITLE')],
    ['DIV' => 'expert', 'TAB' => $message('TAB_EXPERT'), 'TITLE' => $message('TAB_EXPERT_TITLE')],
    ['DIV' => 'rights', 'TAB' => Loc::getMessage('MAIN_TAB_RIGHTS'), 'TITLE' => Loc::getMessage('MAIN_TAB_TITLE_RIGHTS')],
]);

$hint = static function (string $code) use ($message): void {
    if (($text = $message($code)) !== '') {
        echo '<div class="comly-hint">' . $text . '</div>';
    }
};

$renderCheckbox = static function (string $name) use ($current, $readOnly, $message, $hint): void {
    ?>
    <tr>
        <td width="40%" class="adm-detail-valign-top"><label for="<?= $name ?>"><?= $message('FIELD_' . strtoupper($name)) ?></label></td>
        <td width="60%">
            <input type="checkbox" name="<?= $name ?>" id="<?= $name ?>" value="Y"<?= $current[$name] === 'Y' ? ' checked' : '' ?><?= $readOnly ?>>
            <?php $hint('HINT_' . strtoupper($name)); ?>
        </td>
    </tr>
    <?php
};

$renderChoice = static function (string $name, array $options, array $extra = []) use ($current, $readOnly, $message, $hint): void {
    ?>
    <tr>
        <td width="40%" class="adm-detail-valign-top"><?= $message('FIELD_' . strtoupper($name)) ?></td>
        <td width="60%">
            <?php foreach ($options as $value): ?>
                <?php $id = $name . '_' . $value; ?>
                <div class="comly-choice">
                    <input type="radio" name="<?= $name ?>" id="<?= $id ?>" value="<?= $value ?>"<?= $current[$name] === $value ? ' checked' : '' ?><?= $readOnly ?>>
                    <label for="<?= $id ?>"><b><?= $message(strtoupper($name) . '_' . strtoupper($value)) ?></b></label>
                    <div class="comly-hint"><?= $message(strtoupper($name) . '_' . strtoupper($value) . '_TEXT', $extra[$value] ?? []) ?></div>
                </div>
            <?php endforeach; ?>
            <?php $hint('HINT_' . strtoupper($name)); ?>
        </td>
    </tr>
    <?php
};

$renderInput = static function (string $name, string $type = 'number') use ($current, $readOnly, $message, $hint): void {
    ?>
    <tr>
        <td width="40%" class="adm-detail-valign-top"><label for="<?= $name ?>"><?= $message('FIELD_' . strtoupper($name)) ?></label></td>
        <td width="60%">
            <?php if ($type === 'textarea'): ?>
                <textarea name="<?= $name ?>" id="<?= $name ?>" rows="4" cols="50"<?= $readOnly ?>><?= htmlspecialcharsbx($current[$name]) ?></textarea>
            <?php else: ?>
                <input type="<?= $type ?>" name="<?= $name ?>" id="<?= $name ?>" value="<?= htmlspecialcharsbx($current[$name]) ?>" size="10"<?= $type === 'number' ? ' step="any"' : '' ?><?= $readOnly ?>>
            <?php endif; ?>
            <?php $hint('HINT_' . strtoupper($name)); ?>
        </td>
    </tr>
    <?php
};

$renderSelect = static function (string $name, array $options) use ($current, $readOnly, $message, $hint): void {
    ?>
    <tr>
        <td width="40%" class="adm-detail-valign-top"><label for="<?= $name ?>"><?= $message('FIELD_' . strtoupper($name)) ?></label></td>
        <td width="60%">
            <select name="<?= $name ?>" id="<?= $name ?>"<?= $readOnly ?>>
                <?php foreach ($options as $value): ?>
                    <option value="<?= $value ?>"<?= $current[$name] === $value ? ' selected' : '' ?>><?= $message(strtoupper($name) . '_' . strtoupper($value)) ?></option>
                <?php endforeach; ?>
            </select>
            <?php $hint('HINT_' . strtoupper($name)); ?>
        </td>
    </tr>
    <?php
};

$loadExtra = [];

foreach (LoadProfile::cases() as $profile) {
    $profileSettings = Settings::fromArray(['load_profile' => $profile->value] + $current);
    $loadExtra[$profile->value] = [
        '#PER_HOUR#' => $number($profileSettings->normalFileLimit * 60),
        '#PER_NIGHT#' => $number($profileSettings->bulkFileLimit * 30 * 5),
        '#SHARE#' => $profileSettings->loadSharePercent,
    ];
}

$currentLoad = $loadGuard->currentLoad();
$loadPercent = $currentLoad !== null ? (int) round($currentLoad / max(1, LoadGuard::cpuCount()) * 100) : null;
?>
<style>
    .comly-hint { color: #6b7280; font-size: 12px; line-height: 1.45; margin: 3px 0 0; max-width: 640px; }
    .comly-choice { margin: 0 0 10px; }
    .comly-choice .comly-hint { margin-left: 22px; }
    .comly-summary { display: flex; flex-wrap: wrap; gap: 8px 28px; margin: 6px 0 2px; }
    .comly-summary b { font-size: 16px; }
    .comly-intro p { margin: 0 0 8px; max-width: 760px; line-height: 1.5; }
    .comly-faq dt { font-weight: bold; margin-top: 12px; }
    .comly-faq dd { margin: 4px 0 0; max-width: 760px; line-height: 1.5; }
    .comly-developer-logo { display: inline-block; margin: 4px 0 10px; }
    .comly-developer-logo svg { display: block; height: 34px; width: auto; }
    /* Низ надписи уходит под нижнюю границу блока, как в подвале comly.dev. */
    .comly-wordmark { display: block; overflow: hidden; aspect-ratio: 9.3 / 1; margin: 18px 0 -20px; }
    .comly-wordmark svg { display: block; width: 100%; height: auto; }
    .comly-code { background: #f5f6f7; padding: 8px 10px; white-space: pre-wrap; word-break: break-all; font-size: 12px; font-family: monospace; }
</style>
<?php
foreach ($errors as $error) {
    CAdminMessage::ShowMessage(['MESSAGE' => $error, 'HTML' => true]);
}

CAdminMessage::ShowMessage([
    'TYPE' => $settings->enabled ? 'OK' : 'ERROR',
    'MESSAGE' => $message($settings->enabled ? 'SUMMARY_ON' : 'SUMMARY_OFF'),
    'DETAILS' => '<div class="comly-summary">'
        . '<span>' . $message('SUMMARY_DONE') . ': <b>' . $number($counts[QueueStatus::Done->value]) . '</b></span>'
        . '<span>' . $message('SUMMARY_WAITING') . ': <b>' . $number($counts[QueueStatus::New->value] + $counts[QueueStatus::Processing->value]) . '</b></span>'
        . '<span>' . $message('SUMMARY_SAVED') . ': <b>' . CFile::FormatSize($statistics['saved_bytes']) . '</b></span>'
        . ($counts[QueueStatus::Error->value] > 0 ? '<span>' . $message('SUMMARY_ERRORS') . ': <b>' . $number($counts[QueueStatus::Error->value]) . '</b></span>' : '')
        . '</div><a href="' . $queueUrl . '">' . $message('SUMMARY_QUEUE_LINK') . '</a>',
    'HTML' => true,
]);

if ($settings->enabled && ($problem = $capabilityChecker->getProblem($settings)) !== null) {
    CAdminMessage::ShowMessage(['MESSAGE' => $message('ERROR_ENGINE', ['#DETAILS#' => htmlspecialcharsbx($problem)]), 'HTML' => true]);
}

Module::get(WorkerStatus::class)->show($settings);
?>
<form method="post" action="<?= $APPLICATION->GetCurPage() ?>?mid=<?= urlencode($module_id) ?>&amp;lang=<?= LANGUAGE_ID ?>">
    <?= bitrix_sessid_post() ?>
    <?php $tabControl->Begin(); ?>

    <?php /* ---------- Основное ---------- */ ?>
    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td colspan="2" class="comly-intro"><?= BeginNote() ?><?= $message('INTRO') ?><?= EndNote() ?></td>
    </tr>
    <?php $renderCheckbox('enabled'); ?>
    <tr>
        <td width="40%" class="adm-detail-valign-top"><?= $message('FIELD_FORMATS') ?></td>
        <td width="60%">
            <?php foreach (['webp' => $webpSupported, 'avif' => $avifSupported] as $format => $supported): ?>
                <div class="comly-choice">
                    <input type="checkbox" name="formats[]" id="format_<?= $format ?>" value="<?= $format ?>"
                        <?= in_array($format, $currentFormats, true) ? ' checked' : '' ?><?= $readOnly ?>>
                    <label for="format_<?= $format ?>"><b><?= $message('FORMAT_' . strtoupper($format)) ?></b></label>
                    <div class="comly-hint">
                        <?= $message('FORMAT_' . strtoupper($format) . '_TEXT') ?>
                        <?php if (!$supported): ?><br><span style="color:#b00"><?= $message('FORMAT_NOT_SUPPORTED') ?></span><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </td>
    </tr>
    <?php
    $renderChoice('quality_profile', ['high', 'balanced', 'compact', 'custom']);
    $renderChoice('storage_mode', ['variants', 'replace']);
    $renderInput('backup_retention_days');
    ?>

    <?php /* ---------- Показ на сайте ---------- */ ?>
    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td colspan="2" class="comly-intro"><?= BeginNote() ?><?= $message('SITE_INTRO') ?><?= EndNote() ?></td>
    </tr>
    <?php
    $renderCheckbox('delivery_enabled');
    $renderCheckbox('delivery_check_accept');
    $renderCheckbox('lazy_discovery');
    $renderInput('exclude_pages', 'textarea');
    ?>

    <?php /* ---------- Нагрузка ---------- */ ?>
    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td colspan="2" class="comly-intro">
            <?= BeginNote() ?>
            <?= $message('LOAD_INTRO') ?>
            <?php if ($loadPercent !== null): ?>
                <p><?= $message($currentLoad > $loadGuard->threshold() ? 'LOAD_NOW_BUSY' : 'LOAD_NOW_OK', ['#PERCENT#' => $loadPercent]) ?></p>
            <?php endif; ?>
            <?= EndNote() ?>
        </td>
    </tr>
    <?php $renderChoice('load_profile', ['gentle', 'balanced', 'fast', 'custom'], $loadExtra); ?>

    <?php /* ---------- Справка ---------- */ ?>
    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td colspan="2">
            <dl class="comly-faq">
                <?php for ($i = 1; ($question = $message('FAQ_' . $i . '_Q')) !== ''; $i++): ?>
                    <dt><?= $question ?></dt>
                    <dd><?= $message('FAQ_' . $i . '_A', ['#QUEUE_URL#' => $queueUrl]) ?></dd>
                <?php endfor; ?>
            </dl>
        </td>
    </tr>
    <tr class="heading"><td colspan="2"><?= $message('HEADING_DEVELOPER') ?></td></tr>
    <tr>
        <td colspan="2" class="comly-intro">
            <a class="comly-developer-logo" href="https://comly.dev/" target="_blank" rel="noopener"><?= $brandImage('comly-logo.svg') ?></a>
            <?= $message('DEVELOPER', ['#VERSION#' => htmlspecialcharsbx($moduleVersion)]) ?>
            <a class="comly-wordmark" href="https://comly.dev/" target="_blank" rel="noopener"><?= $brandImage('comly-wordmark.svg') ?></a>
        </td>
    </tr>

    <?php /* ---------- Для специалиста ---------- */ ?>
    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td colspan="2" class="comly-intro"><?= BeginNote() ?><?= $message('EXPERT_INTRO') ?><?= EndNote() ?></td>
    </tr>
    <tr class="heading"><td colspan="2"><?= $message('HEADING_CRON') ?></td></tr>
    <tr>
        <td colspan="2">
            <div class="comly-hint"><?= $message('EXPERT_CRON_TEXT') ?></div>
            <div class="comly-hint"><?= $cronCommand->installHint() ?></div>
            <div class="comly-code"><?= htmlspecialcharsbx(
                $cronCommand->line(RunProfile::Normal) . "\n" . $cronCommand->line(RunProfile::Bulk)
            ) ?></div>
        </td>
    </tr>
    <tr class="heading"><td colspan="2"><?= $message('HEADING_CLI') ?></td></tr>
    <tr>
        <td colspan="2">
            <div class="comly-hint"><?= $message('EXPERT_CLI_TEXT') ?></div>
            <?php foreach ([
                'CLI_ARCHIVE' => 'enqueue-archive',
                'CLI_DIR' => 'enqueue-dir /' . $paths->uploadDirectory . '/resize_cache',
                'CLI_ORPHANS' => 'clean-orphans',
                'CLI_STATS' => 'stats',
            ] as $code => $command): ?>
                <p style="margin:12px 0 4px"><?= $message($code) ?></p>
                <div class="comly-code"><?= htmlspecialcharsbx($cronCommand->command($command)) ?></div>
            <?php endforeach; ?>
        </td>
    </tr>
    <tr class="heading"><td colspan="2"><?= $message('HEADING_NGINX') ?></td></tr>
    <tr>
        <td colspan="2">
            <div class="comly-hint"><?= $message('EXPERT_NGINX_TEXT') ?></div>
            <div class="comly-code"><?= htmlspecialcharsbx(<<<NGINX
map \$http_accept \$comly_webp_suffix {
    default "";
    "~*image/webp" ".webp";
}

location ~* ^/upload/.+\\.(jpe?g|png)$ {
    add_header Vary Accept;
    try_files {$variantRoot}\$uri\$comly_webp_suffix \$uri =404;
}
NGINX) ?></div>
        </td>
    </tr>
    <tr class="heading"><td colspan="2"><?= $message('HEADING_SERVER_HARDENING') ?></td></tr>
    <tr>
        <td colspan="2"><div class="comly-hint"><?= $message('EXPERT_SERVER_HARDENING_TEXT') ?></div></td>
    </tr>
    <tr class="heading"><td colspan="2"><?= $message('HEADING_ENVIRONMENT') ?></td></tr>
    <?php foreach ($status as $capability => $available): ?>
        <tr>
            <td width="40%"><?= $message('CAPABILITY_' . strtoupper($capability)) ?></td>
            <td width="60%">
                <?= $available
                    ? '<span style="color:green">' . $message('AVAILABLE') . '</span>'
                    : '<span style="color:#b00">' . $message('NOT_AVAILABLE') . '</span>' ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td width="40%"><?= $message('CAPABILITY_CPU') ?></td>
        <td width="60%"><?= $message('CAPABILITY_CPU_VALUE', [
            '#CPU#' => LoadGuard::cpuCount(),
            '#LOAD#' => $currentLoad !== null ? number_format($currentLoad, 2, '.', '') : '—',
            '#THRESHOLD#' => number_format($loadGuard->threshold(), 2, '.', ''),
        ]) ?></td>
    </tr>
    <tr class="heading"><td colspan="2"><?= $message('HEADING_ENCODING') ?></td></tr>
    <?php
    $renderSelect('engine', ['auto', 'imagick', 'gd']);
    $renderSelect('quality_mode', ['auto', 'lossy', 'lossless']);
    $renderInput('webp_quality');
    $renderInput('avif_quality');
    $renderInput('min_saving_percent');
    $renderInput('max_source_size_mb');
    $renderInput('max_megapixels');
    $renderInput('memory_limit_mb');
    ?>
    <tr class="heading"><td colspan="2"><?= $message('HEADING_LIMITS') ?></td></tr>
    <?php
    $renderInput('load_share_percent');
    $renderInput('max_load_average');
    $renderInput('pause_ms');
    $renderInput('normal_time_limit');
    $renderInput('normal_file_limit');
    $renderInput('bulk_time_limit');
    $renderInput('bulk_file_limit');
    ?>
    <tr class="heading"><td colspan="2"><?= $message('HEADING_SOURCES') ?></td></tr>
    <?php
    $renderInput('source_dirs', 'textarea');
    $renderInput('exclude_paths', 'textarea');
    ?>

    <?php /* ---------- Доступ ---------- */ ?>
    <?php $tabControl->BeginNextTab(); ?>
    <?php require Application::getDocumentRoot() . BX_ROOT . '/modules/main/admin/group_rights.php'; ?>

    <?php $tabControl->Buttons(); ?>
    <input type="submit" name="Update" value="<?= Loc::getMessage('MAIN_SAVE') ?>" title="<?= Loc::getMessage('MAIN_OPT_SAVE_TITLE') ?>" class="adm-btn-save"<?= $readOnly ?>>
    <input type="submit" name="Apply" value="<?= Loc::getMessage('MAIN_OPT_APPLY') ?>" title="<?= Loc::getMessage('MAIN_OPT_APPLY_TITLE') ?>"<?= $readOnly ?>>
    <input type="submit" name="RestoreDefaults" value="<?= Loc::getMessage('MAIN_RESTORE_DEFAULTS') ?>" title="<?= Loc::getMessage('MAIN_HINT_RESTORE_DEFAULTS') ?>" onclick="return confirm('<?= CUtil::JSEscape(Loc::getMessage('MAIN_HINT_RESTORE_DEFAULTS_WARNING')) ?>')"<?= $readOnly ?>>
    <?php $tabControl->End(); ?>
</form>
