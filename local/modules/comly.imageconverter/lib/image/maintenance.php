<?php

namespace Comly\ImageConverter\Image;

use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Queue\QueueRepository;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Обслуживание файлов модуля. Оригиналы и backup режима замены не удаляются.
 */
final class Maintenance
{
    public function __construct(
        private readonly string $documentRoot,
        private readonly OrphanCleaner $orphanCleaner,
        private readonly VariantStorage $variantStorage,
        private readonly QueueRepository $queue,
        private readonly SettingsRepository $settingsRepository,
    ) {
    }

    /**
     * Копии и задачи, у которых больше нет исходника.
     *
     * @return array{checked: int, removed: int, tasks: int, finished: bool}
     */
    public function cleanOrphans(float $timeLimit = 0): array
    {
        $deadline = $timeLimit > 0 ? microtime(true) + $timeLimit : null;
        $files = $this->orphanCleaner->clean($timeLimit);
        $tasks = $this->queue->pruneMissingSources(
            fn (string $path): bool => is_file($this->documentRoot . $path),
            $deadline
        );

        return [
            'checked' => $files['checked'],
            'removed' => $files['removed'],
            'tasks' => $tasks['removed'],
            'finished' => $files['finished'] && $tasks['finished'],
        ];
    }

    /**
     * Все WebP/AVIF-копии и очередь. Если модуль включён, картинки обработаются заново.
     *
     * @return array{tasks: int}
     */
    public function purgeVariants(): array
    {
        $this->variantStorage->deleteAll();
        $tasks = $this->queue->deleteAllWithoutBackup();
        $this->settingsRepository->setArchiveCursor(0);

        return ['tasks' => $tasks];
    }
}
