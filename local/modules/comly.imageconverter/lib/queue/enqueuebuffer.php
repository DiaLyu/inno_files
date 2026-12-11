<?php

namespace Comly\ImageConverter\Queue;

use Bitrix\Main\Application;
use Comly\ImageConverter\Domain\TargetFormat;
use Comly\ImageConverter\ErrorLogger;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Копит задачи за хит и пишет их одним запросом после отправки ответа (addBackgroundJob).
 */
final class EnqueueBuffer
{
    private const FLUSH_THRESHOLD = 500;

    /** @var array<int, array{sources: array<string, int|null>, formats: TargetFormat[], requeue: bool}> */
    private array $pending = [];
    private bool $jobRegistered = false;

    public function __construct(private readonly QueueRepository $repository)
    {
    }

    /**
     * @param array<string, int|null> $sources путь => ID файла
     * @param TargetFormat[] $formats
     * @param bool $requeueFinished вернуть в работу DONE/SKIPPED
     */
    public function add(array $sources, array $formats, int $priority, bool $requeueFinished = false): void
    {
        if ($sources === [] || $formats === []) {
            return;
        }

        $this->pending[$priority] ??= ['sources' => [], 'formats' => $formats, 'requeue' => false];
        $this->pending[$priority]['sources'] = $sources + $this->pending[$priority]['sources'];
        $this->pending[$priority]['requeue'] = $this->pending[$priority]['requeue'] || $requeueFinished;

        if (PHP_SAPI === 'cli' || count($this->pending[$priority]['sources']) >= self::FLUSH_THRESHOLD) {
            $this->flush();

            return;
        }

        if (!$this->jobRegistered) {
            Application::getInstance()->addBackgroundJob([$this, 'flush']);
            $this->jobRegistered = true;
        }
    }

    public function flush(): void
    {
        $pending = $this->pending;
        $this->pending = [];

        try {
            foreach ($pending as $priority => $batch) {
                $this->repository->enqueue($batch['sources'], $batch['formats'], $priority, $batch['requeue']);
            }
        } catch (\Throwable $exception) {
            ErrorLogger::log('ENQUEUE', $exception);
        }
    }
}
