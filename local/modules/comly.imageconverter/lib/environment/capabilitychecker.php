<?php

namespace Comly\ImageConverter\Environment;

use Comly\ImageConverter\Config\Settings;
use Comly\ImageConverter\Domain\TargetFormat;
use Comly\ImageConverter\Image\ConverterFactory;
use Comly\ImageConverter\Image\GdConverter;
use Comly\ImageConverter\Image\ImagickConverter;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class CapabilityChecker
{
    public function __construct(private readonly ConverterFactory $converterFactory)
    {
    }

    /**
     * @return array<string, bool>
     */
    public function getStatus(): array
    {
        $imagick = new ImagickConverter(64);
        $gd = new GdConverter();

        return [
            'imagick' => ImagickConverter::isAvailable(),
            'imagick_webp' => $imagick->supports(TargetFormat::Webp),
            'imagick_avif' => $imagick->supports(TargetFormat::Avif),
            'gd' => GdConverter::isAvailable(),
            'gd_webp' => $gd->supports(TargetFormat::Webp),
            'gd_avif' => $gd->supports(TargetFormat::Avif),
            'load_average' => function_exists('sys_getloadavg') && sys_getloadavg() !== false,
        ];
    }

    /**
     * @return string|null текст проблемы или null
     */
    public function getProblem(Settings $settings): ?string
    {
        try {
            $this->converterFactory->create($settings);

            return null;
        } catch (\RuntimeException $exception) {
            return $exception->getMessage();
        }
    }
}
