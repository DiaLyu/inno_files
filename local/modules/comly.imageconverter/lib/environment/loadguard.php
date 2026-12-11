<?php

namespace Comly\ImageConverter\Environment;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Пауза воркера при высоком load average.
 */
final class LoadGuard
{
    private ?float $threshold = null;

    /**
     * @param float $maxLoadAverage явный порог; 0 — считать от числа ядер
     * @param int $sharePercent доля ядер для автоматического порога
     */
    public function __construct(
        private readonly float $maxLoadAverage,
        private readonly int $sharePercent = 75,
    ) {
    }

    public function isOverloaded(): bool
    {
        $load = function_exists('sys_getloadavg') ? sys_getloadavg() : false;

        return is_array($load) && $load[0] > $this->threshold();
    }

    public function currentLoad(): ?float
    {
        $load = function_exists('sys_getloadavg') ? sys_getloadavg() : false;

        return is_array($load) ? (float) $load[0] : null;
    }

    public function threshold(): float
    {
        if ($this->threshold === null) {
            $this->threshold = $this->maxLoadAverage > 0
                ? $this->maxLoadAverage
                : max(1.0, self::cpuCount() * $this->sharePercent / 100);
        }

        return $this->threshold;
    }

    public static function cpuCount(): int
    {
        $cpuInfo = @file_get_contents('/proc/cpuinfo');

        if (is_string($cpuInfo) && ($count = preg_match_all('/^processor\s*:/m', $cpuInfo)) > 0) {
            return $count;
        }

        return 1;
    }
}
