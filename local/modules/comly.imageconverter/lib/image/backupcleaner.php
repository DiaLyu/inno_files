<?php

namespace Comly\ImageConverter\Image;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class BackupCleaner
{
    public function __construct(private readonly string $backupDirectory)
    {
    }

    public function removeOlderThan(int $days): int
    {
        if (!is_dir($this->backupDirectory)) {
            return 0;
        }

        $deadline = time() - $days * 86400;
        $removed = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->backupDirectory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isDir()) {
                // Непустой каталог rmdir не удалит.
                @rmdir($item->getPathname());
            } elseif ($item->getMTime() < $deadline && @unlink($item->getPathname())) {
                $removed++;
            }
        }

        return $removed;
    }
}
