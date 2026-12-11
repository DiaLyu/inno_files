<?php

namespace Comly\ImageConverter\Event;

use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Domain\QueuePriority;
use Comly\ImageConverter\ErrorLogger;
use Comly\ImageConverter\Image\VariantStorage;
use Comly\ImageConverter\Module;
use Comly\ImageConverter\Queue\EnqueueBuffer;
use Comly\ImageConverter\Queue\QueueRepository;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Обработчики событий main. Только ставят файлы в очередь, ошибки пишут в журнал.
 */
final class FileHandler
{
    public static function onAfterFileSave(array $file): void
    {
        self::guard(static function () use ($file): void {
            $settings = Module::get(SettingsRepository::class)->get();

            if (!$settings->enabled) {
                return;
            }

            $path = Module::get(Paths::class)->fileCandidatePolicy($settings)->sourcePathOf($file);
            $fileId = (int) ($file['ID'] ?? 0);

            if ($path !== null && $fileId > 0) {
                Module::get(EnqueueBuffer::class)->add([$path => $fileId], $settings->formats, QueuePriority::UPLOAD);
            }
        });
    }

    /**
     * Ничего не возвращаем, чтобы не прерывать цепочку обработчиков.
     */
    public static function onAfterResizeImage($file, $params, $callbackData, $cacheImageFile): void
    {
        self::guard(static function () use ($file, $cacheImageFile): void {
            $settings = Module::get(SettingsRepository::class)->get();

            if (!$settings->enabled || !is_string($cacheImageFile)) {
                return;
            }

            $paths = Module::get(Paths::class);

            if ($paths->sourcePolicy($settings)->accepts($cacheImageFile)) {
                // FILE_ID оригинала, чтобы при удалении чистить задачи по индексу.
                $fileId = is_array($file) ? (int) ($file['ID'] ?? 0) : 0;
                Module::get(EnqueueBuffer::class)->add([$cacheImageFile => $fileId ?: null], $settings->formats, QueuePriority::RESIZE, true);
            }
        });
    }

    /**
     * Работает и при выключенном модуле, чтобы не оставалось лишних файлов.
     */
    public static function onFileDelete(array $file): void
    {
        self::guard(static function () use ($file): void {
            $paths = Module::get(Paths::class);
            $storage = Module::get(VariantStorage::class);
            $subdir = trim((string) ($file['SUBDIR'] ?? ''), '/');
            $fileName = (string) ($file['FILE_NAME'] ?? '');

            if ($fileName === '' || basename($fileName) !== $fileName || str_contains($subdir, '..')) {
                return;
            }

            $sourcePath = '/' . $paths->uploadDirectory . '/' . ($subdir !== '' ? $subdir . '/' : '') . $fileName;
            $resizeDirectory = '/' . $paths->uploadDirectory . '/resize_cache/' . $subdir;

            $storage->deleteForSource($sourcePath);
            $storage->deleteForFileInResizeCache($resizeDirectory, $fileName);

            if ((int) ($file['ID'] ?? 0) > 0) {
                Module::get(QueueRepository::class)->deleteByFileId((int) $file['ID']);
            }
        });
    }

    private static function guard(callable $callback): void
    {
        try {
            $callback();
        } catch (\Throwable $exception) {
            ErrorLogger::log('FILE_EVENT', $exception);
        }
    }
}
