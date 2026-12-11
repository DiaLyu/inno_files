<?php

namespace Comly\ImageConverter\Image;

use Comly\ImageConverter\Config\Engine;
use Comly\ImageConverter\Config\Settings;
use Comly\ImageConverter\Domain\TargetFormat;
use RuntimeException;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class ConverterFactory
{
    public function create(Settings $settings): ConverterInterface
    {
        $candidates = match ($settings->engine) {
            Engine::Imagick => [new ImagickConverter($settings->memoryLimitMb)],
            Engine::Gd => [new GdConverter()],
            Engine::Auto => [new ImagickConverter($settings->memoryLimitMb), new GdConverter()],
        };

        foreach ($candidates as $converter) {
            if ($this->supportsAll($converter, $settings->formats)) {
                return $converter;
            }
        }

        throw new RuntimeException(sprintf(
            'No image engine supports formats: %s.',
            implode(', ', TargetFormat::values($settings->formats))
        ));
    }

    /**
     * @param TargetFormat[] $formats
     */
    private function supportsAll(ConverterInterface $converter, array $formats): bool
    {
        foreach ($formats as $format) {
            if (!$converter->supports($format)) {
                return false;
            }
        }

        return true;
    }
}
