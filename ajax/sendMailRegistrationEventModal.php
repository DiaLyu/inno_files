<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");

// Массив данных для админа
$arFields = [
    'DATE' => $_REQUEST['date'],
    'ADDRESS' => $_REQUEST['address'],
    'FIO' => $_REQUEST['lastName'] . ' ' . $_REQUEST['firstName'] . ' ' . $_REQUEST['middleName'],
    'PHONE' => $_REQUEST['phone'],
    'EMAIL' => $_REQUEST['email'],
    'CITY' => $_REQUEST['city'],
    'CLINIC' => $_REQUEST['clinic'],
    'LINK' => $_REQUEST['link'],
    'EVENT_NAME' => $_REQUEST['event'],
];

// Массив данных для письма клиенту

$arClientFields = [
    'DATE' => $_REQUEST['date_list'],
    'ADDRESS' => $_REQUEST['address'],
    'EMAIL' => $_REQUEST['email'],
    'LINK' => $_REQUEST['link'],
    'EVENT_NAME' => $_REQUEST['event'],
    'DESCRIPTION' => $_REQUEST['description'],
    'SPEAKERS' => $_REQUEST['speakers'],
];

CEvent::Send('EVENTS','s1',$arFields,'N',129);
CEvent::Send('EVENTS','s1',$arClientFields,'N',130);
die(json_encode(['status' => 'ok']));