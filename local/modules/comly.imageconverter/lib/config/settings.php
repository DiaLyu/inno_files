<?php

namespace Comly\ImageConverter\Config;

use Comly\ImageConverter\Domain\TargetFormat;
use Comly\ImageConverter\Exception\SettingsValidationException;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Настройки модуля. Вся валидация здесь: и для b_option, и для формы.
 */
final class Settings
{
    /**
     * @param TargetFormat[] $formats порядок = приоритет отдачи (AVIF раньше WebP)
     * @param string[] $sourceDirectories каталоги от корня сайта вида "/upload/"
     * @param string[] $excludePaths префиксы или glob-маски путей от корня сайта
     * @param string[] $excludePages префиксы URL страниц без подмены
     */
    public function __construct(
        public readonly bool $enabled,
        public readonly bool $deliveryEnabled,
        public readonly bool $deliveryCheckAccept,
        public readonly bool $lazyDiscovery,
        public readonly StorageMode $storageMode,
        public readonly array $formats,
        public readonly QualityMode $qualityMode,
        public readonly Engine $engine,
        public readonly int $webpQuality,
        public readonly int $avifQuality,
        public readonly int $minSavingPercent,
        public readonly int $normalTimeLimit,
        public readonly int $normalFileLimit,
        public readonly int $bulkTimeLimit,
        public readonly int $bulkFileLimit,
        public readonly int $maxSourceSizeMb,
        public readonly int $maxMegapixels,
        public readonly float $maxLoadAverage,
        public readonly int $loadSharePercent,
        public readonly int $pauseMs,
        public readonly int $memoryLimitMb,
        public readonly array $sourceDirectories,
        public readonly array $excludePaths,
        public readonly array $excludePages,
        public readonly int $backupRetentionDays,
        public readonly LoadProfile $loadProfile,
        public readonly QualityProfile $qualityProfile,
    ) {
    }

    /**
     * @throws SettingsValidationException
     */
    public static function fromArray(array $values): self
    {
        $loadProfile = self::enum(LoadProfile::class, $values['load_profile'] ?? 'custom', 'load_profile');
        $qualityProfile = self::enum(QualityProfile::class, $values['quality_profile'] ?? 'custom', 'quality_profile');
        // Ручные значения действуют только в режиме custom.
        $values = $loadProfile->overrides() + $qualityProfile->overrides() + $values;

        $formats = TargetFormat::listFrom(explode(',', (string) ($values['formats'] ?? '')));
        $requested = array_filter(array_map('trim', explode(',', (string) ($values['formats'] ?? ''))));

        if ($formats === [] || count($formats) !== count(array_unique($requested))) {
            throw new SettingsValidationException('formats');
        }

        usort($formats, static fn (TargetFormat $a, TargetFormat $b): int => $a === TargetFormat::Avif ? -1 : ($b === TargetFormat::Avif ? 1 : 0));

        $storageMode = self::enum(StorageMode::class, $values['storage_mode'] ?? null, 'storage_mode');

        if ($storageMode === StorageMode::Replace && count($formats) !== 1) {
            throw new SettingsValidationException('formats', 'replace_requires_single_format');
        }

        $sourceDirectories = self::directories($values['source_dirs'] ?? '');

        if ($sourceDirectories === []) {
            throw new SettingsValidationException('source_dirs');
        }

        return new self(
            self::flag($values['enabled'] ?? 'N'),
            self::flag($values['delivery_enabled'] ?? 'N'),
            self::flag($values['delivery_check_accept'] ?? 'Y'),
            self::flag($values['lazy_discovery'] ?? 'Y'),
            $storageMode,
            $formats,
            self::enum(QualityMode::class, $values['quality_mode'] ?? null, 'quality_mode'),
            self::enum(Engine::class, $values['engine'] ?? null, 'engine'),
            self::integer($values, 'webp_quality', 1, 100),
            self::integer($values, 'avif_quality', 1, 100),
            self::integer($values, 'min_saving_percent', 0, 90),
            self::integer($values, 'normal_time_limit', 5, 55),
            self::integer($values, 'normal_file_limit', 1, 500),
            self::integer($values, 'bulk_time_limit', 5, 55),
            self::integer($values, 'bulk_file_limit', 1, 2000),
            self::integer($values, 'max_source_size_mb', 1, 200),
            self::integer($values, 'max_megapixels', 1, 200),
            self::decimal($values, 'max_load_average', 0, 512),
            self::integer($values, 'load_share_percent', 10, 100),
            self::integer($values, 'pause_ms', 0, 5000),
            self::integer($values, 'memory_limit_mb', 64, 4096),
            $sourceDirectories,
            self::lines($values['exclude_paths'] ?? ''),
            self::lines($values['exclude_pages'] ?? ''),
            self::integer($values, 'backup_retention_days', 1, 3650),
            $loadProfile,
            $qualityProfile,
        );
    }

    /**
     * @return array<string, string> значения для b_option
     */
    public function toArray(): array
    {
        return [
            'enabled' => $this->enabled ? 'Y' : 'N',
            'delivery_enabled' => $this->deliveryEnabled ? 'Y' : 'N',
            'delivery_check_accept' => $this->deliveryCheckAccept ? 'Y' : 'N',
            'lazy_discovery' => $this->lazyDiscovery ? 'Y' : 'N',
            'storage_mode' => $this->storageMode->value,
            'formats' => implode(',', TargetFormat::values($this->formats)),
            'quality_mode' => $this->qualityMode->value,
            'engine' => $this->engine->value,
            'webp_quality' => (string) $this->webpQuality,
            'avif_quality' => (string) $this->avifQuality,
            'min_saving_percent' => (string) $this->minSavingPercent,
            'normal_time_limit' => (string) $this->normalTimeLimit,
            'normal_file_limit' => (string) $this->normalFileLimit,
            'bulk_time_limit' => (string) $this->bulkTimeLimit,
            'bulk_file_limit' => (string) $this->bulkFileLimit,
            'max_source_size_mb' => (string) $this->maxSourceSizeMb,
            'max_megapixels' => (string) $this->maxMegapixels,
            'max_load_average' => (string) $this->maxLoadAverage,
            'load_share_percent' => (string) $this->loadSharePercent,
            'load_profile' => $this->loadProfile->value,
            'quality_profile' => $this->qualityProfile->value,
            'pause_ms' => (string) $this->pauseMs,
            'memory_limit_mb' => (string) $this->memoryLimitMb,
            'source_dirs' => implode("\n", array_map(static fn (string $dir): string => trim($dir, '/'), $this->sourceDirectories)),
            'exclude_paths' => implode("\n", $this->excludePaths),
            'exclude_pages' => implode("\n", $this->excludePages),
            'backup_retention_days' => (string) $this->backupRetentionDays,
        ];
    }

    public function qualityFor(TargetFormat $format): int
    {
        return $format === TargetFormat::Avif ? $this->avifQuality : $this->webpQuality;
    }

    public function hasFormat(TargetFormat $format): bool
    {
        return in_array($format, $this->formats, true);
    }

    /**
     * @template T of \BackedEnum
     * @param class-string<T> $enumClass
     * @return T
     */
    private static function enum(string $enumClass, mixed $value, string $field): \BackedEnum
    {
        $case = is_string($value) ? $enumClass::tryFrom($value) : null;

        if ($case === null) {
            throw new SettingsValidationException($field);
        }

        return $case;
    }

    private static function flag(mixed $value): bool
    {
        return $value === 'Y' || $value === true;
    }

    private static function integer(array $values, string $field, int $min, int $max): int
    {
        $integer = filter_var($values[$field] ?? null, FILTER_VALIDATE_INT);

        if ($integer === false || $integer < $min || $integer > $max) {
            throw new SettingsValidationException($field);
        }

        return $integer;
    }

    private static function decimal(array $values, string $field, float $min, float $max): float
    {
        $number = filter_var(str_replace(',', '.', (string) ($values[$field] ?? '')), FILTER_VALIDATE_FLOAT);

        if ($number === false || $number < $min || $number > $max) {
            throw new SettingsValidationException($field);
        }

        return (float) $number;
    }

    /**
     * @return string[]
     */
    private static function lines(mixed $value): array
    {
        $lines = is_array($value) ? $value : preg_split('/\R/', (string) $value);

        return array_values(array_unique(array_filter(array_map(
            static fn ($line): string => trim((string) $line),
            $lines
        ), static fn (string $line): bool => $line !== '')));
    }

    /**
     * @return string[]
     */
    private static function directories(mixed $value): array
    {
        $directories = [];

        foreach (self::lines($value) as $line) {
            $directory = trim(str_replace('\\', '/', $line), '/');

            if ($directory === '' || str_contains($directory, '..') || str_contains($directory, "\0")) {
                throw new SettingsValidationException('source_dirs');
            }

            $directories[] = '/' . $directory . '/';
        }

        return array_values(array_unique($directories));
    }
}
