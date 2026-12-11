<?php

namespace Comly\ImageConverter\Image;

use Bitrix\Main\Application;
use Bitrix\Main\File\Internal\FileDuplicateTable;
use Bitrix\Main\File\Internal\FileHashTable;
use Bitrix\Main\File\Internal\FileVersionTable;
use Comly\ImageConverter\Domain\TargetFormat;
use Comly\ImageConverter\Module;
use RuntimeException;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Режим замены: b_file (тот же ID) указывает на сконвертированный файл, оригинал уходит в backup.
 */
final class FileReplacer
{
    /** Та же блокировка, что в CFile::Delete. */
    private const LOCK_NAME = 'b_file';
    private const LOCK_TIMEOUT = 10;

    public function __construct(
        private readonly string $documentRoot,
        private readonly string $uploadDirectory,
        private readonly VariantStorage $variantStorage,
        private readonly Filesystem $filesystem,
    ) {
    }

    /**
     * @return string|null путь backup; null, если заменять нельзя (ресайз, облако, дубликаты)
     */
    public function replace(int $fileId, string $sourcePath, BuildResult $result, TargetFormat $format): ?string
    {
        return $this->withLock(function () use ($fileId, $sourcePath, $result, $format): ?string {
            $file = \CFile::GetByID($fileId)->Fetch();

            if (
                !is_array($file)
                || $this->pathOf($file) !== $sourcePath
                || !empty($file['HANDLER_ID'])
                || $this->isShared($fileId)
            ) {
                return null;
            }

            $sourceFile = $this->documentRoot . $sourcePath;
            $targetName = $this->freeName(dirname($sourceFile), pathinfo($file['FILE_NAME'], PATHINFO_FILENAME), $fileId, $format);
            $targetFile = dirname($sourceFile) . '/' . $targetName;
            $backupPath = $this->backupPathFor($fileId, $file['FILE_NAME']);
            $backupFile = $this->documentRoot . $backupPath;

            $this->filesystem->move($this->documentRoot . $result->variantPath, $targetFile);

            try {
                $this->filesystem->move($sourceFile, $backupFile);
            } catch (\Throwable $exception) {
                $this->filesystem->move($targetFile, $this->documentRoot . $result->variantPath);
                throw $exception;
            }

            // rename сохраняет mtime, а срок хранения считаем от замены.
            @touch($backupFile);

            try {
                $this->updateRecord($fileId, $targetFile, $targetName, $format->mimeType());
            } catch (\Throwable $exception) {
                $this->filesystem->move($backupFile, $sourceFile);
                $this->filesystem->delete($targetFile);
                throw $exception;
            }

            $this->dropDerivedFiles($file);

            return $backupPath;
        });
    }

    public function restore(int $fileId, string $sourcePath, string $backupPath): void
    {
        $this->withLock(function () use ($fileId, $sourcePath, $backupPath): void {
            $file = \CFile::GetByID($fileId)->Fetch();

            if (!is_array($file)) {
                throw new RuntimeException('b_file record does not exist.');
            }

            $backupFile = $this->documentRoot . $backupPath;
            $sourceFile = $this->documentRoot . $sourcePath;
            $currentFile = $this->documentRoot . $this->pathOf($file);

            if (!is_file($backupFile)) {
                throw new RuntimeException('Backup file no longer exists.');
            }

            if (is_file($sourceFile)) {
                throw new RuntimeException('Original path is occupied by another file.');
            }

            $info = @getimagesize($backupFile);
            $this->filesystem->move($backupFile, $sourceFile);
            $this->updateRecord($fileId, $sourceFile, basename($sourcePath), (string) ($info['mime'] ?? 'image/jpeg'));

            if ($currentFile !== $sourceFile) {
                $this->filesystem->delete($currentFile);
            }

            $this->dropDerivedFiles($file);
        });
    }

    private function withLock(callable $callback): mixed
    {
        $connection = Application::getConnection();

        if (!$connection->lock(self::LOCK_NAME, self::LOCK_TIMEOUT)) {
            throw new RuntimeException('Cannot acquire b_file lock.');
        }

        try {
            return $callback();
        } finally {
            $connection->unlock(self::LOCK_NAME);
        }
    }

    private function pathOf(array $file): string
    {
        $subdir = trim((string) $file['SUBDIR'], '/');

        return '/' . $this->uploadDirectory . '/' . ($subdir !== '' ? $subdir . '/' : '') . $file['FILE_NAME'];
    }

    /**
     * Файл используется несколькими записями b_file (дубликаты, версии).
     */
    private function isShared(int $fileId): bool
    {
        if (class_exists(FileDuplicateTable::class)) {
            $duplicate = FileDuplicateTable::query()
                ->setSelect(['DUPLICATE_ID'])
                ->where(\Bitrix\Main\ORM\Query\Query::filter()->logic('or')->where('DUPLICATE_ID', $fileId)->where('ORIGINAL_ID', $fileId))
                ->setLimit(1)
                ->fetch();

            if ($duplicate) {
                return true;
            }
        }

        if (class_exists(FileVersionTable::class)) {
            $version = FileVersionTable::query()
                ->setSelect(['ORIGINAL_ID'])
                ->where(\Bitrix\Main\ORM\Query\Query::filter()->logic('or')->where('VERSION_ID', $fileId)->where('ORIGINAL_ID', $fileId))
                ->setLimit(1)
                ->fetch();

            if ($version) {
                return true;
            }
        }

        return false;
    }

    private function freeName(string $directory, string $baseName, int $fileId, TargetFormat $format): string
    {
        $name = $baseName . '.' . $format->extension();

        return is_file($directory . '/' . $name) ? $baseName . '-' . $fileId . '.' . $format->extension() : $name;
    }

    private function backupPathFor(int $fileId, string $fileName): string
    {
        return '/' . $this->uploadDirectory . '/' . Module::UPLOAD_SUBDIR . '/backup/' . date('Y/m/d') . '/' . $fileId . '/' . $fileName;
    }

    private function updateRecord(int $fileId, string $file, string $fileName, string $contentType): void
    {
        clearstatcache(true, $file);
        $size = @getimagesize($file);
        $connection = Application::getConnection();
        $helper = $connection->getSqlHelper();

        [$set] = $helper->prepareUpdate('b_file', [
            'FILE_NAME' => $fileName,
            'FILE_SIZE' => (int) filesize($file),
            'CONTENT_TYPE' => $contentType,
            'WIDTH' => (int) ($size[0] ?? 0),
            'HEIGHT' => (int) ($size[1] ?? 0),
        ]);

        $connection->queryExecute(
            'UPDATE b_file SET ' . $set . ', TIMESTAMP_X = ' . $helper->getCurrentDateTimeFunction() . ' WHERE ID = ' . $fileId
        );

        if (class_exists(FileHashTable::class)) {
            // Хеш относится к старому содержимому.
            FileHashTable::delete($fileId);
        }

        \CFile::CleanCache($fileId);
    }

    private function dropDerivedFiles(array $file): void
    {
        \CFile::ResizeImageDelete($file);

        $resizeDirectory = '/' . $this->uploadDirectory . '/resize_cache/' . trim((string) $file['SUBDIR'], '/');
        $this->variantStorage->deleteForFileInResizeCache($resizeDirectory, (string) $file['FILE_NAME']);
    }
}
