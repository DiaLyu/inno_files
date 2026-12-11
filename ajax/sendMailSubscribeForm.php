<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
require_once '../local/modules/inno.main/lib/Entity/SubscribeFormTable.php';

use Inno\Main\Entity\SubscribeFormTable;

// Массив данных для админа
$arFields = [
    'mail' => $_REQUEST['mail'],
];

SubscribeFormTable::add($arFields);

CEvent::Send('SUBSCRIBE_FORM','s1',$arFields,'N',134);
die(json_encode(['status' => 'ok']));