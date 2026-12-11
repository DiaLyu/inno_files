<?php

namespace Comly\ImageConverter\Worker;

use Comly\ImageConverter\Config\Settings;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

enum RunProfile: string
{
    case Normal = 'normal';
    case Bulk = 'bulk';

    public function timeLimit(Settings $settings): int
    {
        return $this === self::Bulk ? $settings->bulkTimeLimit : $settings->normalTimeLimit;
    }

    public function fileLimit(Settings $settings): int
    {
        return $this === self::Bulk ? $settings->bulkFileLimit : $settings->normalFileLimit;
    }
}
