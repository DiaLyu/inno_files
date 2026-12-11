<?
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/local/modules/tichiy.admin/admin/prolog_before.php');

$APPLICATION->IncludeComponent('tichiy.admin:preferences', '', []);
