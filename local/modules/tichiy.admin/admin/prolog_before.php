<?
define('ADMIN_MODULE_NAME', 'tichiy.admin');

global $APPLICATION;

$moduleAccess = $APPLICATION->GetGroupRight(ADMIN_MODULE_NAME);

$errorMsgs = [];

if ($moduleAccess < 'R')
    $APPLICATION->AuthForm('Доступ запрещен');

if (!\Bitrix\Main\Loader::includeModule(ADMIN_MODULE_NAME)) {
    throw new \Exception('В доступе к отказано');
}
