<?php

namespace Comly\ImageConverter\Domain;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Причина пропуска. Хранится код, текст в lang-файлах.
 */
enum SkipReason: string
{
    case NotSmaller = 'not_smaller';
    case SourceMissing = 'source_missing';
    case PathNotAllowed = 'path_not_allowed';
    case SizeLimit = 'size_limit';
    case InvalidImage = 'invalid_image';
    case TooManyPixels = 'too_many_pixels';
    case Restored = 'restored';
}
