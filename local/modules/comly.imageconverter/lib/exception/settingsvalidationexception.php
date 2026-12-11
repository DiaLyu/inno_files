<?php

namespace Comly\ImageConverter\Exception;

use InvalidArgumentException;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Содержит код поля, текст ошибки подставляет интерфейс.
 */
final class SettingsValidationException extends InvalidArgumentException
{
    public function __construct(public readonly string $field, public readonly string $reason = 'invalid')
    {
        parent::__construct(sprintf('Invalid setting "%s": %s.', $field, $reason));
    }
}
