<?php

namespace Comly\ImageConverter\Config;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

enum QualityMode: string
{
    /** JPEG с потерями, PNG -> WebP без потерь. */
    case Auto = 'auto';
    case Lossy = 'lossy';
    case Lossless = 'lossless';

    public function isLosslessFor(string $sourceMimeType, string $targetFormat): bool
    {
        return match ($this) {
            self::Lossless => true,
            self::Lossy => false,
            self::Auto => $sourceMimeType === 'image/png' && $targetFormat === 'webp',
        };
    }
}
