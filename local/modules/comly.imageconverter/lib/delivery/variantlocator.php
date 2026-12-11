<?php

namespace Comly\ImageConverter\Delivery;

use Comly\ImageConverter\Domain\SourcePathPolicy;
use Comly\ImageConverter\Domain\TargetFormat;
use Comly\ImageConverter\Domain\VariantPaths;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Ищет готовые варианты на диске (только stat) и собирает пути без вариантов.
 */
final class VariantLocator implements VariantResolverInterface
{
    /** @var string[] */
    private array $missing = [];

    /**
     * @param TargetFormat[] $acceptedFormats что поддерживает клиент, по приоритету
     * @param TargetFormat[] $configuredFormats форматы из настроек
     */
    public function __construct(
        private readonly string $documentRoot,
        private readonly SourcePathPolicy $pathPolicy,
        private readonly VariantPaths $variantPaths,
        private readonly array $acceptedFormats,
        private readonly array $configuredFormats,
    ) {
    }

    public function resolve(string $sourcePath): ?TargetFormat
    {
        if (!$this->pathPolicy->accepts($sourcePath)) {
            return null;
        }

        $sourceModifiedAt = @filemtime($this->documentRoot . $sourcePath);

        if ($sourceModifiedAt === false) {
            return null;
        }

        $found = null;
        $needsQueue = false;

        foreach ($this->configuredFormats as $format) {
            $variantModifiedAt = @filemtime($this->documentRoot . $this->variantPaths->variant($sourcePath, $format));
            $isFresh = $variantModifiedAt !== false && $variantModifiedAt >= $sourceModifiedAt;

            if ($isFresh && $found === null && in_array($format, $this->acceptedFormats, true)) {
                $found = $format;
            }

            if (!$isFresh && !$this->isMarkedSkipped($sourcePath, $format, $sourceModifiedAt)) {
                $needsQueue = true;
            }
        }

        if ($needsQueue) {
            $this->missing[$sourcePath] = $sourcePath;
        }

        return $found;
    }

    /**
     * @return string[]
     */
    public function getMissing(): array
    {
        return array_values($this->missing);
    }

    private function isMarkedSkipped(string $sourcePath, TargetFormat $format, int $sourceModifiedAt): bool
    {
        $markerModifiedAt = @filemtime($this->documentRoot . $this->variantPaths->skipMarker($sourcePath, $format));

        return $markerModifiedAt !== false && $markerModifiedAt >= $sourceModifiedAt;
    }
}
