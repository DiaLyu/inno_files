<?php

namespace Comly\ImageConverter\Worker;

use Bitrix\Main\Config\Option;
use Comly\ImageConverter\Module;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Время и результат последнего запуска воркера.
 */
final class Heartbeat
{
    public const OPTION = 'worker_heartbeat';

    public const ALIVE_SECONDS = 600;

    public function record(RunReport $report): void
    {
        Option::set(Module::ID, self::OPTION, json_encode(['time' => time()] + $report->toArray()));
    }

    /**
     * @return array{time: int, status: string, processed: int, skipped: int, failed: int, message: ?string}|null
     */
    public function last(): ?array
    {
        $data = json_decode((string) Option::get(Module::ID, self::OPTION, ''), true);

        return is_array($data) && isset($data['time']) ? $data : null;
    }

    public function isAlive(): bool
    {
        $last = $this->last();

        return $last !== null && time() - (int) $last['time'] <= self::ALIVE_SECONDS;
    }
}
