<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

//находим все торговые предложения у которых заполнена спеццена
CModule::IncludeModule("catalog");

$res = CIBlockElement::GetList([],[
    'IBLOCK_ID' => [$arParams['IBLOCK_ID_PRODUCTS'],$arParams['IBLOCK_ID_SKU']],
    'ACTIVE' => 'Y',
    'PROPERTY_TOVAR_YAVLYAETSYA_SPETSPREDLOZHENIEM' => 'Да'
],false,false,[
    'ID',
    'IBLOCK_ID',
    'NAME',
    'PROPERTY_CML2_LINK'
]);
$specIDS = [];
while($item = $res->Fetch()){
    if($item['IBLOCK_ID'] == 4){
        $specIDS[] = $item['ID'];
    }else{
        $specIDS[] = $item['PROPERTY_CML2_LINK_VALUE'];
    }
}

$arSelect = [
    "ID",
    "IBLOCK_ID",
    "NAME",
    "PROPERTY_CML2_LINK",
    "PROPERTY_STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY"
    ];

$arFilter = Array(
    "IBLOCK_TYPE"=> $arParams['IBLOCK_TYPE'],
    //"!SECTION_ID"=>1416,
    'ID' => $specIDS,
    "SECTION_GLOBAL_ACTIVE" => 'Y',
    "ACTIVE"=>"Y",
    ">{$arParams['SPECIAL_PRICE_ID']}" => "0",
);
$res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
$elements_id = array();
$arPrices = array();
while ($ob = $res->Fetch()) {
    //собираем массив id товаров, к которым привязаны эти тор. предложения со спецценой
    if($ob['IBLOCK_ID'] == Settings::IBLOCK_ID_OFFERS) {
        $elements_id[] = $ob['PROPERTY_CML2_LINK_VALUE'];
    }else{
        $elements_id[] = $ob['ID'];
    }
}

if(count($elements_id) > 0) {
    //собираем arResult этих товаров
    $arResult = array();
    $arUserGroups = $USER->GetUserGroupArray();


    $arFilter = Array("IBLOCK_ID" => $arParams['IBLOCK_ID_PRODUCTS'], "ACTIVE" => "Y", "ID" => $elements_id);
    $res = CIBlockElement::GetList(Array(), $arFilter, false, false, array());
    while ($ob = $res->GetNextElement()) {
        $minPrice = '999999999999999';
        $arFields = $ob->GetFields();
        $arPrices = GetCatalogProductPriceList($arFields['ID']);
        if (!$arPrices) {
            $minPrice = "";
        }
        foreach ($arPrices as $key => $price) {
            //конвертируем всё в рубли
            if ($price['CURRENCY'] == 'USD') {
                $price['PRICE'] = CCurrencyRates::ConvertCurrency($price['PRICE'], "USD", "RUB");
                $price['CURRENCY'] = 'RUB';
            }
            //проверяем наличие скидок
            $arDiscounts = CCatalogDiscount::GetDiscountByPrice(
                $price["ID"],
                $USER->GetUserGroupArray(),
                "N"
            );
            $discountPrice = CCatalogProduct::CountPriceWithDiscount(
                $price["PRICE"],
                $price["CURRENCY"],
                $arDiscounts
            );
            if ($discountPrice) $price['PRICE'] = $discountPrice;
            $minPrice = $price['PRICE'] < $minPrice ? $price['PRICE'] : $minPrice;
        }
        $minPrice = round($minPrice,2);

        $arResult['CATALOG'][$arFields['ID']] = $arFields;
        $arResult['CATALOG'][$arFields['ID']]['PROPERTIES'] = $ob->GetProperties();
        $arResult['CATALOG'][$arFields['ID']]['MIN_PRICE'] = $minPrice;
    }

}
    $this->IncludeComponentTemplate();
