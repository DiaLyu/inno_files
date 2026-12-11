<?php

/**
 * CLI модуля comly.imageconverter.
 *
 *   php worker.php run [normal|bulk]      обработать порцию очереди
 *   php worker.php enqueue-archive [N]    поставить в очередь весь архив b_file порциями по N (500)
 *   php worker.php enqueue-dir <dir>      поставить в очередь файлы каталога (от корня сайта)
 *   php worker.php cleanup-backup         удалить резервные копии старше срока хранения
 *   php worker.php clean-orphans          удалить копии и задачи, у которых нет исходника
 *   php worker.php purge-variants --yes   удалить все копии и очистить очередь (оригиналы и backup не трогает)
 *   php worker.php stats                  статистика очереди
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only' . PHP_EOL);
}

// В cron может оказаться другой PHP, чем у сайта.
if (PHP_VERSION_ID < 80100) {
    fwrite(STDERR, 'comly.imageconverter: PHP 8.1+ required, cron runs ' . PHP_VERSION . ' (' . PHP_BINARY . "). Use the command from the module settings.\n");
    exit(1);
}

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../../..');

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('NO_AGENT_CHECK', true);
define('NO_AGENT_STATISTIC', true);
define('STOP_STATISTICS', true);
define('BX_SECURITY_SESSION_VIRTUAL', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;
use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Image\BackupCleaner;
use Comly\ImageConverter\Image\Maintenance;
use Comly\ImageConverter\Module;
use Comly\ImageConverter\Queue\ArchiveEnqueuer;
use Comly\ImageConverter\Queue\DirectoryEnqueuer;
use Comly\ImageConverter\Queue\QueueRepository;
use Comly\ImageConverter\Worker\RunProfile;
use Comly\ImageConverter\Worker\Runner;

if (!Loader::includeModule('comly.imageconverter')) {
    fwrite(STDERR, "Module comly.imageconverter is not installed.\n");
    exit(1);
}

$command = $argv[1] ?? 'run';
$argument = $argv[2] ?? null;

// Старый формат: worker.php normal|bulk.
if (RunProfile::tryFrom($command) !== null) {
    [$command, $argument] = ['run', $command];
}

$output = static function (array $data): void {
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
};

try {
    switch ($command) {
        case 'run':
            $profile = RunProfile::tryFrom($argument ?? 'normal');

            if ($profile === null) {
                fwrite(STDERR, "Profile must be normal or bulk.\n");
                exit(2);
            }

            $output(Module::get(Runner::class)->run($profile)->toArray());
            break;

        case 'enqueue-archive':
            $batch = max(1, min((int) ($argument ?? 500), ArchiveEnqueuer::MAX_BATCH));
            $result = Module::get(ArchiveEnqueuer::class)->enqueueAll($batch);

            $output(['added' => $result['added'], 'cursor' => $result['cursor']]);
            break;

        case 'enqueue-dir':
            if ($argument === null) {
                fwrite(STDERR, "Usage: worker.php enqueue-dir /upload/resize_cache\n");
                exit(2);
            }

            $output(['added' => Module::get(DirectoryEnqueuer::class)->enqueue($argument)]);
            break;

        case 'cleanup-backup':
            $days = Module::get(SettingsRepository::class)->get()->backupRetentionDays;
            $output(['removed' => Module::get(BackupCleaner::class)->removeOlderThan($days)]);
            break;

        case 'clean-orphans':
            $output(Module::get(Maintenance::class)->cleanOrphans());
            break;

        case 'purge-variants':
            if ($argument !== '--yes') {
                fwrite(STDERR, "Deletes all converted copies and clears the queue. Originals and backups are kept.\nRun: worker.php purge-variants --yes\n");
                exit(2);
            }

            $output(Module::get(Maintenance::class)->purgeVariants());
            break;

        case 'stats':
            $output(Module::get(QueueRepository::class)->statistics());
            break;

        default:
            fwrite(STDERR, "Unknown command. Use: run, enqueue-archive, enqueue-dir, cleanup-backup, clean-orphans, purge-variants, stats.\n");
            exit(2);
    }
} catch (\Throwable $exception) {
    fwrite(STDERR, get_class($exception) . ': ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
