<?php

namespace Comly\ImageConverter\Image;

use Comly\ImageConverter\Domain\TargetFormat;
use Comly\ImageConverter\Domain\VariantPaths;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class VariantStorage
{
    public function __construct(
        private readonly string $documentRoot,
        private readonly VariantPaths $paths,
        private readonly Filesystem $filesystem,
    ) {
    }

    public function absolute(string $path): string
    {
        return $this->documentRoot . $path;
    }

    public function isFresh(string $sourcePath, TargetFormat $format): bool
    {
        $sourceModifiedAt = @filemtime($this->absolute($sourcePath));
        $variantModifiedAt = @filemtime($this->absolute($this->paths->variant($sourcePath, $format)));

        return $sourceModifiedAt !== false && $variantModifiedAt !== false && $variantModifiedAt >= $sourceModifiedAt;
    }

    public function markSkipped(string $sourcePath, TargetFormat $format): void
    {
        $this->filesystem->touch($this->absolute($this->paths->skipMarker($sourcePath, $format)));
    }

    public function clearSkipped(string $sourcePath, TargetFormat $format): void
    {
        $this->filesystem->delete($this->absolute($this->paths->skipMarker($sourcePath, $format)));
    }

    public function deleteAll(): void
    {
        $this->filesystem->deleteDirectory($this->absolute($this->paths->root()));
    }

    public function deleteForSource(string $sourcePath): void
    {
        foreach (TargetFormat::cases() as $format) {
            $this->filesystem->delete($this->absolute($this->paths->variant($sourcePath, $format)));
            $this->filesystem->delete($this->absolute($this->paths->skipMarker($sourcePath, $format)));
        }

        $this->filesystem->pruneEmptyParents(
            dirname($this->absolute($this->paths->variant($sourcePath, TargetFormat::Webp))),
            $this->absolute($this->paths->root())
        );
    }

    /**
     * /upload/resize_cache/<SUBDIR>/<размер>/<FILE_NAME>
     */
    public function deleteForFileInResizeCache(string $resizeDirectory, string $fileName): void
    {
        $variantDirectory = $this->absolute($this->paths->directory($resizeDirectory));

        if (!is_dir($variantDirectory)) {
            return;
        }

        foreach (new \DirectoryIterator($variantDirectory) as $sizeDirectory) {
            if ($sizeDirectory->isDir() && !$sizeDirectory->isDot()) {
                $this->deleteForSource(rtrim($resizeDirectory, '/') . '/' . $sizeDirectory->getFilename() . '/' . $fileName);
            }
        }
    }
}
