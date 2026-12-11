<?php

require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
CModule::IncludeModule('sale');
$arBasketItems = array();

$dbBasketItems = CSaleBasket::GetList(
    [],
    array(
        "FUSER_ID" => CSaleBasket::GetBasketUserID(),
        "LID" => SITE_ID,
        "ORDER_ID" => "NULL"
    ),
    false,
    false,
    ['ID','QUANTITY']
);
$counter = 0;
while ($arItem = $dbBasketItems->Fetch())
{
    $counter += $arItem['QUANTITY'];
}

print(json_encode(['count' => $counter]));
