<?php

namespace Comly\ImageConverter\Domain;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * /upload/iblock/a1/photo.jpg -> /upload/comly.imageconverter/variants/upload/iblock/a1/photo.jpg.webp
 *
 * Путь вычисляется из пути исходника, поэтому его же может повторить правило nginx.
 */
final class VariantPaths
{
    private const SKIP_MARKER_SUFFIX = '.skip';

    public function __construct(private readonly string $variantRoot)
    {
    }

    public function root(): string
    {
        return $this->variantRoot;
    }

    public function variant(string $sourcePath, TargetFormat $format): string
    {
        return $this->variantRoot . $sourcePath . '.' . $format->extension();
    }

    /**
     * Маркер пропущенного файла, чтобы не ставить его в очередь на каждом хите.
     */
    public function skipMarker(string $sourcePath, TargetFormat $format): string
    {
        return $this->variant($sourcePath, $format) . self::SKIP_MARKER_SUFFIX;
    }

    public function directory(string $sourceDirectory): string
    {
        return $this->variantRoot . '/' . trim($sourceDirectory, '/');
    }
}
