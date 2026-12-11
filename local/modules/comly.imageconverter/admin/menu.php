<?php

use Bitrix\Main\Localization\Loc;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/** @global CMain $APPLICATION */

Loc::loadMessages(__FILE__);

if ($APPLICATION->GetGroupRight('comly.imageconverter') < 'R') {
    return false;
}

// Раздел «Сервисы»: требования Маркетплейса не разрешают модулям добавлять пункты в «Настройки».
// Страница настроек модуля остаётся и в стандартном списке «Настройки модулей».
return [
    'parent_menu' => 'global_menu_services',
    'section' => 'comly_imageconverter',
    'sort' => 1800,
    'icon' => 'fileman_menu_icon',
    'text' => Loc::getMessage('COMLY_IMAGECONVERTER_MENU_TEXT'),
    'title' => Loc::getMessage('COMLY_IMAGECONVERTER_MENU_TITLE'),
    'items_id' => 'menu_comly_imageconverter',
    'items' => [
        [
            'text' => Loc::getMessage('COMLY_IMAGECONVERTER_MENU_QUEUE'),
            'url' => 'comly_imageconverter_queue.php?lang=' . LANGUAGE_ID,
            'more_url' => ['comly_imageconverter_queue.php'],
        ],
        [
            'text' => Loc::getMessage('COMLY_IMAGECONVERTER_MENU_SETTINGS'),
            'url' => 'settings.php?lang=' . LANGUAGE_ID . '&mid=comly.imageconverter&mid_menu=1',
        ],
    ],
];
