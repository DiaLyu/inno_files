<?php

namespace Comly\ImageConverter\Domain;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Чем больше, тем раньше задача попадёт в обработку.
 */
final class QueuePriority
{
    public const UPLOAD = 300;
    public const RESIZE = 200;
    public const PAGE = 100;
    public const ARCHIVE = 10;

    private function __construct()
    {
    }
}
