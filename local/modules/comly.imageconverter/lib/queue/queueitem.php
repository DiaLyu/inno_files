<?php

namespace Comly\ImageConverter\Queue;

use Comly\ImageConverter\Domain\TargetFormat;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class QueueItem
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $fileId,
        public readonly string $sourcePath,
        public readonly TargetFormat $format,
        public readonly int $attempts,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['ID'],
            (int) $row['FILE_ID'] > 0 ? (int) $row['FILE_ID'] : null,
            (string) $row['SOURCE_PATH'],
            TargetFormat::from((string) $row['TARGET_FORMAT']),
            (int) $row['ATTEMPTS'],
        );
    }
}
