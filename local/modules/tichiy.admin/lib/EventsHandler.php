<?php

namespace Tichiy\Admin;

use Tichiy\Admin\Core\AbstractEventHandler;
use Tichiy\Admin\Helpers\GlobalMenuHelper;
use Bitrix\Main\EventManager;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Context;
use Bitrix\Main\Localization\Loc;

class EventsHandler extends AbstractEventHandler
{
    public static function registerEvents(EventManager $eventManager)
    {
        $eventManager->registerEventHandler('main', 'OnBuildGlobalMenu', self::MODULE_ID, static::class, 'onBuildGlobalMenu');
        $eventManager->registerEventHandler('main', 'OnPageStart', self::MODULE_ID, static::class, 'onPageStart');
    }

    public static function unRegisterEvents(EventManager $eventManager)
    {
        $eventManager->unRegisterEventHandler('main', 'OnBuildGlobalMenu', self::MODULE_ID, static::class, 'onBuildGlobalMenu');
        $eventManager->unRegisterEventHandler('main', 'OnPageStart', self::MODULE_ID, static::class, 'onPageStart');
    }

    public static function onBuildGlobalMenu(array &$arGlobalMenu, array &$arModuleMenu)
    {
        Loc::loadMessages(__FILE__);

        GlobalMenuHelper::buildTichiyGlobalMenu($arGlobalMenu);

        $arGlobalMenu[GlobalMenuHelper::TICHIY_GLOBAL_MENU_ID]['items'][] = [
            'parent_menu' => GlobalMenuHelper::TICHIY_MENU_ID,
            'sort'        => 10,
            'url'         => '/bitrix/admin/tichiy_preferences.php?lang=' . SITE_ID,
            'text'        => Loc::getMessage('PREFERENCES_MENU_TEXT'),
            'title'       => Loc::getMessage('PREFERENCES_MENU_TITLE'),
            'items_id'    => 'menu_tichiy_preferences'
        ];
/*
        $arGlobalMenu[GlobalMenuHelper::TICHIY_GLOBAL_MENU_ID]['items'][] = [
            'parent_menu' => GlobalMenuHelper::TICHIY_GLOBAL_MENU_ID,
            'sort'        => 20,
            'url'         => '/bitrix/admin/tichiy_trim.php?lang=' . SITE_ID,
            'text'        => Loc::getMessage('TRIM_MENU_TEXT'),
            'title'       => Loc::getMessage('TRIM_MENU_TITLE'),
            'items_id'    => 'menu_tichiy_trim'
        ];
*/
    }

    public static function onPageStart()
    {
        $request = Context::getCurrent()->getRequest();

        if ($request->isAdminSection()) {
            Asset::getInstance()->addString('<link rel="stylesheet" type="text/css" href="' . '/local/modules/' . self::MODULE_ID . '/common/css/style.css' . '">');
        }
    }
}