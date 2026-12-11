<?php

namespace Comly\ImageConverter\Image;

use RuntimeException;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Работа с файлами с учётом BX_DIR_PERMISSIONS / BX_FILE_PERMISSIONS.
 */
final class Filesystem
{
    public function ensureDirectory(string $directory): void
    {
        if (is_dir($directory)) {
            return;
        }

        $mode = defined('BX_DIR_PERMISSIONS') ? BX_DIR_PERMISSIONS : 0755;

        if (!@mkdir($directory, $mode, true) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create directory ' . $directory);
        }
    }

    /**
     * copy+unlink, если rename не сработал (разные ФС).
     */
    public function move(string $from, string $to): void
    {
        $this->ensureDirectory(dirname($to));

        if (@rename($from, $to)) {
            return;
        }

        if (!@copy($from, $to)) {
            throw new RuntimeException('Cannot move ' . $from . ' to ' . $to);
        }

        @unlink($from);
    }

    public function applyFilePermissions(string $file): void
    {
        @chmod($file, defined('BX_FILE_PERMISSIONS') ? BX_FILE_PERMISSIONS : 0644);
    }

    public function touch(string $file): void
    {
        $this->ensureDirectory(dirname($file));
        @touch($file);
    }

    public function delete(string $file): void
    {
        if (is_file($file) || is_link($file)) {
            @unlink($file);
        }
    }

    /**
     * Удаляет каталог целиком. По симлинкам не переходит.
     */
    public function deleteDirectory(string $directory): void
    {
        if (!is_dir($directory) || is_link($directory)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            $item->isDir() && !$item->isLink() ? @rmdir($item->getPathname()) : @unlink($item->getPathname());
        }

        @rmdir($directory);
    }

    /**
     * Удаляет пустые каталоги вверх до $stopAt.
     */
    public function pruneEmptyParents(string $directory, string $stopAt): void
    {
        $stopAt = rtrim($stopAt, '/');

        while (str_starts_with($directory, $stopAt . '/') && is_dir($directory) && @rmdir($directory)) {
            $directory = dirname($directory);
        }
    }
}
