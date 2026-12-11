<?php

namespace Comly\ImageConverter\Image;

use Comly\ImageConverter\Config\Settings;
use Comly\ImageConverter\Domain\SkipReason;
use Comly\ImageConverter\Domain\SourcePathPolicy;
use Comly\ImageConverter\Domain\TargetFormat;
use Comly\ImageConverter\Domain\VariantPaths;
use Comly\ImageConverter\Exception\ConversionSkippedException;
use RuntimeException;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class VariantBuilder
{
    private const MIME_BY_TYPE = [
        IMAGETYPE_JPEG => 'image/jpeg',
        IMAGETYPE_PNG => 'image/png',
    ];

    public function __construct(
        private readonly string $documentRoot,
        private readonly VariantPaths $paths,
        private readonly VariantStorage $storage,
        private readonly Filesystem $filesystem,
    ) {
    }

    /**
     * @throws ConversionSkippedException
     * @throws RuntimeException
     */
    public function build(string $sourcePath, TargetFormat $format, Settings $settings, SourcePathPolicy $policy, ConverterInterface $converter): BuildResult
    {
        if (!$policy->accepts($sourcePath)) {
            throw new ConversionSkippedException(SkipReason::PathNotAllowed);
        }

        $sourceFile = $this->documentRoot . $sourcePath;
        $variantPath = $this->paths->variant($sourcePath, $format);
        $variantFile = $this->documentRoot . $variantPath;

        if (!is_file($sourceFile)) {
            throw new ConversionSkippedException(SkipReason::SourceMissing);
        }

        $sourceSize = (int) filesize($sourceFile);

        if ($this->storage->isFresh($sourcePath, $format)) {
            return new BuildResult($variantPath, $sourceSize, (int) filesize($variantFile));
        }

        $sourceMime = $this->inspect($sourcePath, $sourceFile, $sourceSize, $format, $settings);

        $this->filesystem->ensureDirectory(dirname($variantFile));
        $temporaryFile = $variantFile . '.' . bin2hex(random_bytes(6)) . '.tmp';

        try {
            $converter->convert(new ConversionRequest(
                $sourceFile,
                $sourceMime,
                $temporaryFile,
                $format,
                $settings->qualityMode->isLosslessFor($sourceMime, $format->value),
                $settings->qualityFor($format),
            ));

            clearstatcache(true, $temporaryFile);
            $resultSize = is_file($temporaryFile) ? (int) filesize($temporaryFile) : 0;

            if ($resultSize < 1) {
                throw new RuntimeException('Encoder produced an empty file.');
            }

            if ($resultSize > $sourceSize * (100 - $settings->minSavingPercent) / 100) {
                $this->storage->markSkipped($sourcePath, $format);
                throw new ConversionSkippedException(SkipReason::NotSmaller, $sourceSize, $resultSize);
            }

            if (!@rename($temporaryFile, $variantFile)) {
                throw new RuntimeException('Cannot publish the variant file.');
            }
        } finally {
            $this->filesystem->delete($temporaryFile);
        }

        $this->filesystem->applyFilePermissions($variantFile);
        // Иначе вариант будет считаться устаревшим.
        @touch($variantFile, max(time(), (int) filemtime($sourceFile)));
        $this->storage->clearSkipped($sourcePath, $format);

        return new BuildResult($variantPath, $sourceSize, $resultSize);
    }

    private function inspect(string $sourcePath, string $sourceFile, int $sourceSize, TargetFormat $format, Settings $settings): string
    {
        if ($sourceSize < 1 || $sourceSize > $settings->maxSourceSizeMb * 1024 * 1024) {
            $this->storage->markSkipped($sourcePath, $format);
            throw new ConversionSkippedException(SkipReason::SizeLimit, $sourceSize);
        }

        $info = @getimagesize($sourceFile);
        $mime = $info !== false ? (self::MIME_BY_TYPE[$info[2]] ?? null) : null;

        if ($mime === null) {
            $this->storage->markSkipped($sourcePath, $format);
            throw new ConversionSkippedException(SkipReason::InvalidImage, $sourceSize);
        }

        if ($info[0] * $info[1] > $settings->maxMegapixels * 1_000_000) {
            $this->storage->markSkipped($sourcePath, $format);
            throw new ConversionSkippedException(SkipReason::TooManyPixels, $sourceSize);
        }

        return $mime;
    }
}
