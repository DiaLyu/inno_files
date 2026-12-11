<?php

use Comly\ImageConverter\Admin\WorkerStatus;
use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Environment\CapabilityChecker;
use Comly\ImageConverter\Environment\CronCommand;
use Comly\ImageConverter\Image\BackupCleaner;
use Comly\ImageConverter\Image\ConverterFactory;
use Comly\ImageConverter\Image\FileReplacer;
use Comly\ImageConverter\Image\Filesystem;
use Comly\ImageConverter\Image\Maintenance;
use Comly\ImageConverter\Image\OrphanCleaner;
use Comly\ImageConverter\Image\VariantBuilder;
use Comly\ImageConverter\Image\VariantStorage;
use Comly\ImageConverter\Queue\ArchiveEnqueuer;
use Comly\ImageConverter\Queue\DirectoryEnqueuer;
use Comly\ImageConverter\Queue\EnqueueBuffer;
use Comly\ImageConverter\Queue\QueueRepository;
use Comly\ImageConverter\Queue\StaleTaskPruner;
use Comly\ImageConverter\Worker\Heartbeat;
use Comly\ImageConverter\Worker\Runner;
use Bitrix\Main\DI\ServiceLocator;

/**
 * Композиция сервисов модуля (Bitrix\Main\DI\ServiceLocator).
 * Сервисы создаются лениво и живут один хит; переопределить любой можно
 * в /bitrix/.settings_extra.php в секции services под тем же ключом.
 */
$get = static fn (string $id): object => ServiceLocator::getInstance()->get($id);

return [
    'services' => [
        'value' => [
            Paths::class => [
                'constructor' => static fn (): Paths => Paths::fromEnvironment(),
            ],
            SettingsRepository::class => [
                'className' => SettingsRepository::class,
            ],
            QueueRepository::class => [
                'className' => QueueRepository::class,
            ],
            EnqueueBuffer::class => [
                'constructor' => static fn (): EnqueueBuffer => new EnqueueBuffer($get(QueueRepository::class)),
            ],
            Filesystem::class => [
                'className' => Filesystem::class,
            ],
            ConverterFactory::class => [
                'className' => ConverterFactory::class,
            ],
            CapabilityChecker::class => [
                'constructor' => static fn (): CapabilityChecker => new CapabilityChecker($get(ConverterFactory::class)),
            ],
            VariantStorage::class => [
                'constructor' => static fn (): VariantStorage => new VariantStorage(
                    $get(Paths::class)->documentRoot,
                    $get(Paths::class)->variantPaths(),
                    $get(Filesystem::class),
                ),
            ],
            VariantBuilder::class => [
                'constructor' => static fn (): VariantBuilder => new VariantBuilder(
                    $get(Paths::class)->documentRoot,
                    $get(Paths::class)->variantPaths(),
                    $get(VariantStorage::class),
                    $get(Filesystem::class),
                ),
            ],
            FileReplacer::class => [
                'constructor' => static fn (): FileReplacer => new FileReplacer(
                    $get(Paths::class)->documentRoot,
                    $get(Paths::class)->uploadDirectory,
                    $get(VariantStorage::class),
                    $get(Filesystem::class),
                ),
            ],
            OrphanCleaner::class => [
                'constructor' => static fn (): OrphanCleaner => new OrphanCleaner(
                    $get(Paths::class)->documentRoot,
                    $get(Paths::class)->variantPaths(),
                    $get(Filesystem::class),
                ),
            ],
            Maintenance::class => [
                'constructor' => static fn (): Maintenance => new Maintenance(
                    $get(Paths::class)->documentRoot,
                    $get(OrphanCleaner::class),
                    $get(VariantStorage::class),
                    $get(QueueRepository::class),
                    $get(SettingsRepository::class),
                ),
            ],
            BackupCleaner::class => [
                'constructor' => static fn (): BackupCleaner => new BackupCleaner($get(Paths::class)->backupDirectory()),
            ],
            ArchiveEnqueuer::class => [
                'constructor' => static fn (): ArchiveEnqueuer => new ArchiveEnqueuer(
                    $get(SettingsRepository::class),
                    $get(QueueRepository::class),
                    $get(Paths::class),
                ),
            ],
            DirectoryEnqueuer::class => [
                'constructor' => static fn (): DirectoryEnqueuer => new DirectoryEnqueuer(
                    $get(SettingsRepository::class),
                    $get(QueueRepository::class),
                    $get(Paths::class),
                ),
            ],
            StaleTaskPruner::class => [
                'constructor' => static fn (): StaleTaskPruner => new StaleTaskPruner(
                    $get(Paths::class)->documentRoot,
                    $get(Paths::class)->uploadDirectory,
                    $get(QueueRepository::class),
                ),
            ],
            Heartbeat::class => [
                'className' => Heartbeat::class,
            ],
            CronCommand::class => [
                'constructor' => static fn (): CronCommand => new CronCommand($get(Paths::class)),
            ],
            WorkerStatus::class => [
                'constructor' => static fn (): WorkerStatus => new WorkerStatus($get(Heartbeat::class), $get(CronCommand::class)),
            ],
            Runner::class => [
                'constructor' => static fn (): Runner => new Runner(
                    $get(SettingsRepository::class),
                    $get(QueueRepository::class),
                    $get(Paths::class),
                    $get(ConverterFactory::class),
                    $get(VariantBuilder::class),
                    $get(VariantStorage::class),
                    $get(FileReplacer::class),
                    $get(Heartbeat::class),
                    $get(StaleTaskPruner::class),
                ),
            ],
        ],
        'readonly' => true,
    ],
];
