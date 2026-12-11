<?php
if(!$arParams['SECTION_ID']){
    //Верхний уровень
    // Устанавливаем мета-тег title
    $APPLICATION->SetPageProperty('title', "Каталог имплантатов Инно от официального представителя в России");
    // Устанавливаем мета-тег description
    $APPLICATION->SetPageProperty('description', "Каталог имплантатов от официального представителя в большом ассортименте. Заказывайте имплантаты оптом с выгодой. Взаимовыгодное сотрудничество для покупки имплантов.");
}else{
    // Создаем экземпляр класса для работы с наследуемыми свойствами элементов инфоблока
    $seoFromElement = new \Bitrix\Iblock\InheritedProperty\SectionValues($arResult["SECTION"]['IBLOCK_ID'], $arResult["SECTION"]['ID']);

    // Получаем значения наследуемых свойств элемента
    $arResult['META_DATA'] = $seoFromElement->queryValues();

    // Устанавливаем мета-тег title
    if($arResult['SECTION']['UF_TITLE']){
	$APPLICATION->SetPageProperty('title', $arResult['SECTION']['UF_TITLE']);
    }else{
        $APPLICATION->SetPageProperty('title', $arResult['META_DATA']['SECTION_META_TITLE']['VALUE']);
    }
    // Устанавливаем мета-тег keywords
    //$APPLICATION->SetPageProperty('keywords', $arResult['META_DATA']['SECTION_META_KEYWORDS']['VALUE']);

    // Устанавливаем мета-тег description
    if($arResult['SECTION']['UF_DESCRIPTION']){
        $APPLICATION->SetPageProperty('description', $arResult['SECTION']['UF_DESCRIPTION']);
    }else{
        $APPLICATION->SetPageProperty('description', $arResult['META_DATA']['SECTION_META_DESCRIPTION']['VALUE']);
    }
}
