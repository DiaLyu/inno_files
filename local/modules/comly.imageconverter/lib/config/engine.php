<?php

namespace Comly\ImageConverter\Config;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

enum Engine: string
{
    /** Imagick, если поддерживает все форматы, иначе GD. */
    case Auto = 'auto';
    case Imagick = 'imagick';
    case Gd = 'gd';
}
