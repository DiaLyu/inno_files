<?php

namespace Comly\ImageConverter\Domain;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Проверка пути от корня сайта (без обращения к диску).
 */
final class SourcePathPolicy
{
    private const EXTENSIONS = ['jpg', 'jpeg', 'png'];

    /**
     * shell.php.jpg -> shell.php.jpg.webp: при AddHandler .php такой файл может выполниться.
     */
    private const DANGEROUS_INNER_EXTENSIONS = '~\.(php\d*|phtml|pht|phar|phps|inc|cgi|pl|py|sh|asp|aspx|jsp|shtml|htaccess|htpasswd|user\.ini)(\.|$)~i';

    /**
     * @param string[] $sourceDirectories вида "/upload/"
     * @param string[] $excludePaths префиксы ("/upload/medialibrary/") или glob-маски ("*\/watermark*")
     * @param string $moduleDirectory каталог модуля, всегда исключается
     */
    public function __construct(
        private readonly array $sourceDirectories,
        private readonly array $excludePaths,
        private readonly string $moduleDirectory,
    ) {
    }

    public function accepts(string $path): bool
    {
        if (!self::isSafe($path)) {
            return false;
        }

        if (!in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), self::EXTENSIONS, true)) {
            return false;
        }

        if (preg_match(self::DANGEROUS_INNER_EXTENSIONS, basename($path)) || str_starts_with(basename($path), '.')) {
            return false;
        }

        if (str_starts_with($path, $this->moduleDirectory)) {
            return false;
        }

        if (!$this->isInsideSourceDirectory($path)) {
            return false;
        }

        return !$this->isExcluded($path);
    }

    public static function isSafe(string $path): bool
    {
        if ($path === '' || $path[0] !== '/' || str_contains($path, '//') || preg_match('/[\x00-\x1F\\\\]/', $path)) {
            return false;
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '.' || $segment === '..') {
                return false;
            }
        }

        return true;
    }

    private function isInsideSourceDirectory(string $path): bool
    {
        foreach ($this->sourceDirectories as $directory) {
            if (str_starts_with($path, $directory)) {
                return true;
            }
        }

        return false;
    }

    private function isExcluded(string $path): bool
    {
        foreach ($this->excludePaths as $rule) {
            $isMask = strpbrk($rule, '*?[') !== false;

            if ($isMask ? fnmatch($rule, $path) : str_starts_with($path, '/' . ltrim($rule, '/'))) {
                return true;
            }
        }

        return false;
    }
}
