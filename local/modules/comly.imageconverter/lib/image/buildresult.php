<?php

namespace Comly\ImageConverter\Image;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class BuildResult
{
    public function __construct(
        public readonly string $variantPath,
        public readonly int $sourceSize,
        public readonly int $resultSize,
    ) {
    }
}
