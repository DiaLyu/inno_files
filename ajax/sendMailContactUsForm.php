<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
require_once '../local/modules/inno.main/lib/Entity/ContactUsFormTable.php';

use Inno\Main\Entity\ContactUsFormTable;

// Массив данных для админа
$arFields = [
    'name' => $_REQUEST['name'],
    'phone' => $_REQUEST['phone'],
    'comment' => $_REQUEST['comment'],
];

ContactUsFormTable::add($arFields);

CEvent::Send('CONTACT_US_FORM','s1',$arFields,'N',133);
die(json_encode(['status' => 'ok']));