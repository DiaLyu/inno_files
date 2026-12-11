<?php

namespace Comly\ImageConverter\Image;

use Comly\ImageConverter\Domain\TargetFormat;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Кодировщик: только пишет $request->targetFile, остальное делает VariantBuilder.
 */
interface ConverterInterface
{
    public function supports(TargetFormat $format): bool;

    /**
     * @throws \RuntimeException
     */
    public function convert(ConversionRequest $request): void;
}
