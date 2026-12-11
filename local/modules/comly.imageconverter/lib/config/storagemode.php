<?php

namespace Comly\ImageConverter\Config;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

enum StorageMode: string
{
    /** Варианты рядом с оригиналом. */
    case Variants = 'variants';
    /** Файл в b_file заменяется, оригинал уходит в backup. */
    case Replace = 'replace';
}
