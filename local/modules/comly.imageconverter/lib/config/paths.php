<?php

namespace Comly\ImageConverter\Config;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Comly\ImageConverter\Domain\FileCandidatePolicy;
use Comly\ImageConverter\Domain\SourcePathPolicy;
use Comly\ImageConverter\Domain\VariantPaths;
use Comly\ImageConverter\Module;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Пути сайта (с учётом main:upload_dir) и политики отбора файлов.
 */
final class Paths
{
    public function __construct(
        public readonly string $documentRoot,
        public readonly string $uploadDirectory,
    ) {
    }

    public static function fromEnvironment(): self
    {
        return new self(
            rtrim(Application::getDocumentRoot(), '/'),
            trim((string) Option::get('main', 'upload_dir', 'upload'), '/')
        );
    }

    /**
     * @return string путь от корня сайта со слешем в конце
     */
    public function moduleDirectory(): string
    {
        return '/' . $this->uploadDirectory . '/' . Module::UPLOAD_SUBDIR . '/';
    }

    public function variantPaths(): VariantPaths
    {
        return new VariantPaths($this->moduleDirectory() . 'variants');
    }

    /**
     * Lock-файл для flock в cron. Уникален для сайта, т.к. на сервере их может быть несколько.
     */
    public function workerLockFile(): string
    {
        return '/tmp/comly-imageconverter-' . substr(md5($this->documentRoot), 0, 12) . '.lock';
    }

    public function backupDirectory(): string
    {
        return $this->documentRoot . $this->moduleDirectory() . 'backup';
    }

    public function sourcePolicy(Settings $settings): SourcePathPolicy
    {
        return new SourcePathPolicy($settings->sourceDirectories, $settings->excludePaths, $this->moduleDirectory());
    }

    public function fileCandidatePolicy(Settings $settings): FileCandidatePolicy
    {
        return new FileCandidatePolicy($this->sourcePolicy($settings), $this->uploadDirectory, $settings->maxSourceSizeMb);
    }
}
