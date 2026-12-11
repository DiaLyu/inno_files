<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");

// Массив данных для админа
$arFields = [
    'FIO' => $_REQUEST['lastName'] . ' ' . $_REQUEST['firstName'] . ' ' . $_REQUEST['middleName'],
    'PHONE' => $_REQUEST['phone'],
    'EMAIL' => $_REQUEST['email'],
    'CITY' => $_REQUEST['city'],
    'CLINIC' => $_REQUEST['clinic'],
];

CEvent::Send('CALLBACK_FORM','s1',$arFields,'N',132);
die(json_encode(['status' => 'ok']));