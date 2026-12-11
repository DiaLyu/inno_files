<?php

namespace Comly\ImageConverter\Image;

use Comly\ImageConverter\Domain\TargetFormat;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class ConversionRequest
{
    public function __construct(
        public readonly string $sourceFile,
        /** image/jpeg или image/png, по getimagesize. */
        public readonly string $sourceMime,
        public readonly string $targetFile,
        public readonly TargetFormat $format,
        public readonly bool $lossless,
        public readonly int $quality,
    ) {
    }
}
