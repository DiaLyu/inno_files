<?php

namespace Comly\ImageConverter\Worker;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class RunReport
{
    public const STATUS_OK = 'ok';
    public const STATUS_DISABLED = 'disabled';
    public const STATUS_LOCKED = 'locked';
    public const STATUS_OVERLOADED = 'overloaded';
    public const STATUS_NO_ENGINE = 'no_engine';

    public int $processed = 0;
    public int $skipped = 0;
    public int $failed = 0;
    public int $savedBytes = 0;
    public int $pruned = 0;
    public ?string $message = null;

    public function __construct(public string $status = self::STATUS_OK)
    {
    }

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'processed' => $this->processed,
            'skipped' => $this->skipped,
            'failed' => $this->failed,
            'saved_bytes' => $this->savedBytes,
            'pruned' => $this->pruned,
            'message' => $this->message,
        ];
    }
}
