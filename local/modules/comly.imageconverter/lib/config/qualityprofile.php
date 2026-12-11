<?php

namespace Comly\ImageConverter\Config;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Уровни качества. Custom: значения задаются вручную.
 */
enum QualityProfile: string
{
    case High = 'high';
    case Balanced = 'balanced';
    case Compact = 'compact';
    case Custom = 'custom';

    /**
     * @return array<string, string>
     */
    public function overrides(): array
    {
        return match ($this) {
            self::High => ['webp_quality' => '90', 'avif_quality' => '65'],
            self::Balanced => ['webp_quality' => '82', 'avif_quality' => '55'],
            self::Compact => ['webp_quality' => '72', 'avif_quality' => '45'],
            self::Custom => [],
        };
    }
}
