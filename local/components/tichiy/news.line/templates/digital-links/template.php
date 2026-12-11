<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

if(!empty($arResult["ITEMS"])){
    foreach($arResult["ITEMS"] as $arItem):?>
        <?
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

        if($arItem['PROPERTY_FILE_VALUE'])
            $arItem['PROPERTY_LINK_VALUE'] = \CFile::GetPath($arItem['PROPERTY_FILE_VALUE']);

        ?><a class="btn btn-blue inno-digital-button" href="<?=$arItem['PROPERTY_LINK_VALUE']?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>" <?=$arItem['PROPERTY_DOWNLOAD_VALUE'] ? 'downdload="download"' : 'target="_blank"'?>><?=$arItem['PROPERTY_TITLE_VALUE']?></a><?php
        if($arItem['NAME'] == 'Протокол подготовительных мероприятий для планирования имплантации и изготовления хирургического шаблона'){
            echo '<br />';
        }
        ?>
    <?endforeach;
}?>