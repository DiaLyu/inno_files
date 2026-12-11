<?php
$res = CIBlockSection::GetList(array(), array("IBLOCK_ID" => $arResult["SECTION"]['IBLOCK_ID'], "ID" => $arResult["SECTION"]['ID']), false, array("UF_*"));
$arD = $res->Fetch();

// Создаем экземпляр класса для работы с наследуемыми свойствами элементов инфоблока
$seoFromElement = new \Bitrix\Iblock\InheritedProperty\SectionValues($arResult["SECTION"]['IBLOCK_ID'], $arResult["SECTION"]['ID']);

// Получаем значения наследуемых свойств элемента
$arResult['META_DATA'] = $seoFromElement->queryValues();

if($arD['UF_TITLE']){
    $APPLICATION->SetPageProperty('title', $arD['UF_TITLE']);
}else{
    $APPLICATION->SetPageProperty('title', $arResult['META_DATA']['SECTION_META_TITLE']['VALUE']);
}

if($arD['UF_DESCRIPTION']){
    $APPLICATION->SetPageProperty('description', $arD['UF_DESCRIPTION']);
}else{
    $APPLICATION->SetPageProperty('description', $arResult['META_DATA']['SECTION_META_DESCRIPTION']['VALUE']);
}
