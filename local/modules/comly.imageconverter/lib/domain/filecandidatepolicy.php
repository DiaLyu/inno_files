<?php

namespace Comly\ImageConverter\Domain;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class FileCandidatePolicy
{
    public const SOURCE_CONTENT_TYPES = ['image/jpeg', 'image/pjpeg', 'image/png'];

    public function __construct(
        private readonly SourcePathPolicy $pathPolicy,
        private readonly string $uploadDirectory,
        private readonly int $maxSourceSizeMb,
    ) {
    }

    /**
     * @return string|null путь от корня сайта или null, если файл не подходит
     */
    public function sourcePathOf(array $file): ?string
    {
        if (!empty($file['HANDLER_ID'])) {
            // Файл в облаке.
            return null;
        }

        $contentType = strtolower((string) ($file['CONTENT_TYPE'] ?? ''));
        $fileSize = (int) ($file['FILE_SIZE'] ?? 0);

        if (!in_array($contentType, self::SOURCE_CONTENT_TYPES, true)) {
            return null;
        }

        if ($fileSize < 1 || $fileSize > $this->maxSourceSizeMb * 1024 * 1024) {
            return null;
        }

        $fileName = (string) ($file['FILE_NAME'] ?? '');

        if ($fileName === '' || basename($fileName) !== $fileName) {
            return null;
        }

        $subdir = trim((string) ($file['SUBDIR'] ?? ''), '/');
        $path = '/' . trim($this->uploadDirectory, '/') . '/' . ($subdir !== '' ? $subdir . '/' : '') . $fileName;

        return $this->pathPolicy->accepts($path) ? $path : null;
    }
}
