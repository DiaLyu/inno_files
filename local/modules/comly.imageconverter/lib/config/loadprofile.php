<?php

namespace Comly\ImageConverter\Config;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Режимы нагрузки. Custom: значения задаются вручную.
 */
enum LoadProfile: string
{
    case Gentle = 'gentle';
    case Balanced = 'balanced';
    case Fast = 'fast';
    case Custom = 'custom';

    /**
     * @return array<string, string>
     */
    public function overrides(): array
    {
        return match ($this) {
            self::Gentle => ['normal_file_limit' => '10', 'bulk_file_limit' => '100', 'pause_ms' => '500', 'load_share_percent' => '50', 'max_load_average' => '0'],
            self::Balanced => ['normal_file_limit' => '30', 'bulk_file_limit' => '200', 'pause_ms' => '50', 'load_share_percent' => '75', 'max_load_average' => '0'],
            self::Fast => ['normal_file_limit' => '100', 'bulk_file_limit' => '600', 'pause_ms' => '0', 'load_share_percent' => '90', 'max_load_average' => '0'],
            self::Custom => [],
        };
    }
}
