<?php

namespace Tichiy\Admin\Helpers;

use Bitrix\Main\Localization\Loc;

class Option
{
    public static function getValue($code) {
        return unserialize(\Bitrix\Main\Config\Option::get('tichiy.admin', $code));
    }
}
