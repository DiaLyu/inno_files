<?php

namespace Comly\ImageConverter\Worker;

use Bitrix\Main\Application;
use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Config\Settings;
use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Config\StorageMode;
use Comly\ImageConverter\Domain\SourcePathPolicy;
use Comly\ImageConverter\Environment\LoadGuard;
use Comly\ImageConverter\Exception\ConversionSkippedException;
use Comly\ImageConverter\Image\ConverterFactory;
use Comly\ImageConverter\Image\ConverterInterface;
use Comly\ImageConverter\Image\FileReplacer;
use Comly\ImageConverter\Image\VariantBuilder;
use Comly\ImageConverter\Image\VariantStorage;
use Comly\ImageConverter\Queue\QueueItem;
use Comly\ImageConverter\Queue\QueueRepository;
use Comly\ImageConverter\Queue\StaleTaskPruner;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Обработка очереди (CLI). Один запуск на сайт, лимиты времени и файлов, пауза при нагрузке.
 * Ночной запуск, разобрав очередь, оставшееся время тратит на уборку задач без исходника.
 */
final class Runner
{
    private const LOCK_NAME = 'comly_imageconverter_worker';
    private const STALE_AFTER_SECONDS = 900;
    private const MEMORY_SHARE = 0.8;

    public function __construct(
        private readonly SettingsRepository $settingsRepository,
        private readonly QueueRepository $queue,
        private readonly Paths $paths,
        private readonly ConverterFactory $converterFactory,
        private readonly VariantBuilder $variantBuilder,
        private readonly VariantStorage $variantStorage,
        private readonly FileReplacer $fileReplacer,
        private readonly Heartbeat $heartbeat,
        private readonly StaleTaskPruner $staleTaskPruner,
    ) {
    }

    public function run(RunProfile $profile): RunReport
    {
        $report = $this->execute($profile);
        $this->heartbeat->record($report);

        return $report;
    }

    private function execute(RunProfile $profile): RunReport
    {
        $settings = $this->settingsRepository->get();

        if (!$settings->enabled) {
            return new RunReport(RunReport::STATUS_DISABLED);
        }

        $loadGuard = new LoadGuard($settings->maxLoadAverage, $settings->loadSharePercent);

        if ($loadGuard->isOverloaded()) {
            $report = new RunReport(RunReport::STATUS_OVERLOADED);
            $report->message = sprintf('load %.2f > %.2f', $loadGuard->currentLoad(), $loadGuard->threshold());

            return $report;
        }

        try {
            $converter = $this->converterFactory->create($settings);
        } catch (\RuntimeException $exception) {
            $report = new RunReport(RunReport::STATUS_NO_ENGINE);
            $report->message = $exception->getMessage();

            return $report;
        }

        $connection = Application::getConnection();

        if (!$connection->lock(self::LOCK_NAME, 0)) {
            return new RunReport(RunReport::STATUS_LOCKED);
        }

        try {
            $this->queue->releaseStale(self::STALE_AFTER_SECONDS);

            return $this->process($settings, $profile, $converter, $loadGuard);
        } finally {
            $connection->unlock(self::LOCK_NAME);
        }
    }

    private function process(Settings $settings, RunProfile $profile, ConverterInterface $converter, LoadGuard $loadGuard): RunReport
    {
        $report = new RunReport();
        $policy = $this->paths->sourcePolicy($settings);
        $workerId = substr(gethostname() . ':' . getmypid(), 0, 64);
        $deadline = microtime(true) + $profile->timeLimit($settings);
        $fileLimit = $profile->fileLimit($settings);
        $memoryLimit = self::memoryLimitBytes();
        $isQueueEmpty = false;

        while ($report->processed + $report->skipped + $report->failed < $fileLimit && microtime(true) < $deadline) {
            if ($loadGuard->isOverloaded()) {
                $report->status = RunReport::STATUS_OVERLOADED;
                $report->message = sprintf('load %.2f > %.2f', $loadGuard->currentLoad(), $loadGuard->threshold());
                break;
            }

            if ($memoryLimit > 0 && memory_get_usage(true) > $memoryLimit * self::MEMORY_SHARE) {
                $report->message = 'memory limit is close, stopping early';
                break;
            }

            $item = $this->queue->claimNext($workerId);

            if ($item === null) {
                $isQueueEmpty = true;
                break;
            }

            $this->processItem($item, $settings, $policy, $converter, $report);

            if ($settings->pauseMs > 0) {
                usleep($settings->pauseMs * 1000);
            }
        }

        if ($profile === RunProfile::Bulk && $isQueueEmpty && microtime(true) < $deadline) {
            $report->pruned = $this->staleTaskPruner->prune($deadline);
        }

        return $report;
    }

    private function processItem(QueueItem $item, Settings $settings, SourcePathPolicy $policy, ConverterInterface $converter, RunReport $report): void
    {
        try {
            $result = $this->variantBuilder->build($item->sourcePath, $item->format, $settings, $policy, $converter);
            $backupPath = null;

            if ($settings->storageMode === StorageMode::Replace && $item->fileId !== null) {
                $backupPath = $this->fileReplacer->replace($item->fileId, $item->sourcePath, $result, $item->format);
            }

            $this->queue->complete($item, $result->sourceSize, $result->resultSize, $backupPath);
            $report->processed++;
            $report->savedBytes += max(0, $result->sourceSize - $result->resultSize);
        } catch (ConversionSkippedException $exception) {
            $this->queue->skip($item, $exception->reason, $exception->sourceSize, $exception->resultSize);
            $report->skipped++;
        } catch (\Throwable $exception) {
            if ($this->queue->fail($item, $exception->getMessage())) {
                $this->variantStorage->markSkipped($item->sourcePath, $item->format);
            }

            $report->failed++;
        }
    }

    private static function memoryLimitBytes(): int
    {
        $limit = trim((string) ini_get('memory_limit'));

        if ($limit === '' || $limit === '-1') {
            return 0;
        }

        $value = (int) $limit;

        return match (strtolower(substr($limit, -1))) {
            'g' => $value * 1024 ** 3,
            'm' => $value * 1024 ** 2,
            'k' => $value * 1024,
            default => $value,
        };
    }
}
