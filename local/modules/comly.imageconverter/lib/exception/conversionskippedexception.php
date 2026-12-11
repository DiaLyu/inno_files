<?php

namespace Comly\ImageConverter\Exception;

use Comly\ImageConverter\Domain\SkipReason;
use RuntimeException;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Вариант не нужен: задача закрывается как SKIPPED, не как ошибка.
 */
final class ConversionSkippedException extends RuntimeException
{
    public function __construct(
        public readonly SkipReason $reason,
        public readonly ?int $sourceSize = null,
        public readonly ?int $resultSize = null,
    ) {
        parent::__construct('Skipped: ' . $reason->value);
    }
}
