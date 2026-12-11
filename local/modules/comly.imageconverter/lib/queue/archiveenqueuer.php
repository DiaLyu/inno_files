<?php

namespace Comly\ImageConverter\Queue;

use Bitrix\Main\FileTable;
use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Domain\FileCandidatePolicy;
use Comly\ImageConverter\Domain\QueuePriority;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Обход b_file порциями, курсор хранится в опциях.
 */
final class ArchiveEnqueuer
{
    public const MAX_BATCH = 2000;

    /** Пауза между порциями, чтобы не держать БД занятой подряд. */
    private const BATCH_PAUSE_MICROSECONDS = 100000;

    public function __construct(
        private readonly SettingsRepository $settingsRepository,
        private readonly QueueRepository $queue,
        private readonly Paths $paths,
    ) {
    }

    /**
     * @return array{added: int, cursor: int, finished: bool}
     */
    public function enqueueBatch(int $limit = 500): array
    {
        $limit = max(1, min($limit, self::MAX_BATCH));
        $settings = $this->settingsRepository->get();
        $policy = $this->paths->fileCandidatePolicy($settings);
        $cursor = $this->settingsRepository->getArchiveCursor();

        $rows = FileTable::getList([
            'select' => ['ID', 'SUBDIR', 'FILE_NAME', 'CONTENT_TYPE', 'FILE_SIZE', 'HANDLER_ID'],
            'filter' => ['>ID' => $cursor],
            'order' => ['ID' => 'ASC'],
            'limit' => $limit,
        ]);

        $sources = [];
        $read = 0;

        while ($file = $rows->fetch()) {
            $read++;
            $cursor = (int) $file['ID'];
            $path = $policy->sourcePathOf($file);

            if ($path !== null) {
                $sources[$path] = (int) $file['ID'];
            }
        }

        $this->queue->enqueue($sources, $settings->formats, QueuePriority::ARCHIVE);
        $this->settingsRepository->setArchiveCursor($cursor);

        return ['added' => count($sources), 'cursor' => $cursor, 'finished' => $read < $limit];
    }

    /**
     * Порции подряд до конца архива или до истечения времени; следующий вызов продолжит с курсора.
     *
     * @param float $timeLimit секунд, 0 - без ограничения
     * @return array{added: int, cursor: int, finished: bool}
     */
    public function enqueueAll(int $batch = 500, float $timeLimit = 0): array
    {
        $deadline = $timeLimit > 0 ? microtime(true) + $timeLimit : null;
        $added = 0;

        while (true) {
            $result = $this->enqueueBatch($batch);
            $added += $result['added'];

            if ($result['finished'] || ($deadline !== null && microtime(true) >= $deadline)) {
                return ['added' => $added, 'cursor' => $result['cursor'], 'finished' => $result['finished']];
            }

            usleep(self::BATCH_PAUSE_MICROSECONDS);
        }
    }

    /**
     * Сколько JPEG/PNG в b_file ещё не просмотрено. Оценка сверху: размер и каталог не учитываются.
     */
    public function remaining(): int
    {
        return (int) FileTable::getCount([
            '>ID' => $this->settingsRepository->getArchiveCursor(),
            '@CONTENT_TYPE' => FileCandidatePolicy::SOURCE_CONTENT_TYPES,
        ]);
    }

    public function reset(): void
    {
        $this->settingsRepository->setArchiveCursor(0);
    }
}
