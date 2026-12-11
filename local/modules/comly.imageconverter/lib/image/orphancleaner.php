<?php

namespace Comly\ImageConverter\Image;

use Comly\ImageConverter\Domain\SourcePathPolicy;
use Comly\ImageConverter\Domain\VariantPaths;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Удаляет из каталога вариантов файлы, у которых больше нет исходника.
 * Работает только внутри каталога вариантов; оригиналы и backup не трогает.
 */
final class OrphanCleaner
{
    private const VARIANT_SUFFIXES = ['.webp', '.avif', '.webp.skip', '.avif.skip'];

    /** Незавершённые временные файлы старше часа. */
    private const TMP_TTL = 3600;

    public function __construct(
        private readonly string $documentRoot,
        private readonly VariantPaths $paths,
        private readonly Filesystem $filesystem,
    ) {
    }

    /**
     * @param float $timeLimit секунд, 0 - без ограничения
     * @return array{checked: int, removed: int, finished: bool}
     */
    public function clean(float $timeLimit = 0): array
    {
        $root = $this->documentRoot . $this->paths->root();
        $result = ['checked' => 0, 'removed' => 0, 'finished' => true];

        if (!is_dir($root)) {
            return $result;
        }

        $deadline = $timeLimit > 0 ? microtime(true) + $timeLimit : null;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            if ($deadline !== null && microtime(true) > $deadline) {
                $result['finished'] = false;
                break;
            }

            if ($item->isLink()) {
                continue;
            }

            if ($item->isDir()) {
                @rmdir($item->getPathname());
                continue;
            }

            $result['checked']++;

            if ($this->isOrphan(substr($item->getPathname(), strlen($root)), $item)) {
                $this->filesystem->delete($item->getPathname());
                $result['removed']++;
            }
        }

        return $result;
    }

    private function isOrphan(string $relative, \SplFileInfo $item): bool
    {
        if (str_ends_with($relative, '.tmp')) {
            return $item->getMTime() < time() - self::TMP_TTL;
        }

        foreach (self::VARIANT_SUFFIXES as $suffix) {
            if (str_ends_with($relative, $suffix)) {
                $sourcePath = substr($relative, 0, -strlen($suffix));

                return SourcePathPolicy::isSafe($sourcePath) && !is_file($this->documentRoot . $sourcePath);
            }
        }

        // Чужие файлы в каталоге не удаляем.
        return false;
    }
}
