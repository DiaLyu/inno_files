<?php

namespace Comly\ImageConverter\Queue;

use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Domain\QueuePriority;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Файлы каталога, которых нет в b_file. Только для CLI.
 */
final class DirectoryEnqueuer
{
    private const BATCH = 500;

    public function __construct(
        private readonly SettingsRepository $settingsRepository,
        private readonly QueueRepository $queue,
        private readonly Paths $paths,
    ) {
    }

    /**
     * @param string $directory путь от корня сайта, например /upload/resize_cache
     * @return int
     */
    public function enqueue(string $directory): int
    {
        $settings = $this->settingsRepository->get();
        $policy = $this->paths->sourcePolicy($settings);
        $root = $this->paths->documentRoot;
        $absolute = $root . '/' . trim($directory, '/');

        if (!is_dir($absolute)) {
            throw new \InvalidArgumentException('Directory does not exist: ' . $directory);
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($absolute, \FilesystemIterator::SKIP_DOTS)
        );
        $batch = [];
        $total = 0;

        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }

            $path = substr($file->getPathname(), strlen($root));

            if (!$policy->accepts($path)) {
                continue;
            }

            $batch[$path] = null;

            if (count($batch) >= self::BATCH) {
                $this->queue->enqueue($batch, $settings->formats, QueuePriority::ARCHIVE);
                $total += count($batch);
                $batch = [];
            }
        }

        $this->queue->enqueue($batch, $settings->formats, QueuePriority::ARCHIVE);

        return $total + count($batch);
    }
}
