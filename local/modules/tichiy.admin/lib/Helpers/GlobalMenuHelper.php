<?php

namespace Tichiy\Admin\Helpers;

use Bitrix\Main\Localization\Loc;

class GlobalMenuHelper
{
    const TICHIY_GLOBAL_MENU_ID = 'global_menu_tichiy';
    const TICHIY_MENU_ID = 'menu_tichiy';

    public static function buildTichiyGlobalMenu(array &$arGlobalMenu)
    {
        if (!array_key_exists(self::TICHIY_GLOBAL_MENU_ID, $arGlobalMenu)) {
            Loc::loadMessages(__FILE__);

            $arGlobalMenu[GlobalMenuHelper::TICHIY_GLOBAL_MENU_ID] = [
                'menu_id'  => GlobalMenuHelper::TICHIY_MENU_ID,
                'text'     => Loc::getMessage('GENERAL_TITLE_MENU_TEXT'),
                'title'    => Loc::getMessage('GENERAL_TITLE_MENU_TITLE'),
                'sort'     => 500,
                'items_id' => GlobalMenuHelper::TICHIY_GLOBAL_MENU_ID,
                'items'    => []
            ];
        }
    }
}
