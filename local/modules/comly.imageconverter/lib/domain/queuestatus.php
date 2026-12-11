<?php

namespace Comly\ImageConverter\Domain;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

enum QueueStatus: string
{
    case New = 'NEW';
    case Processing = 'PROCESSING';
    case Done = 'DONE';
    /** Вариант не нужен (см. SkipReason). */
    case Skipped = 'SKIPPED';
    case Error = 'ERROR';
}
