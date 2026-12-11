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
    ?><div class="weoffers--box"><?php
        if($arParams["TITLE"]){
            ?><h2><?=$arParams["TITLE"]?></h2><?php
        }
        ?><div class="weoffers"><?php
        foreach($arResult["ITEMS"] as $arItem):
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

            ?><div class="weoffer" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                <?if($arItem['PROPERTY_ICON_VALUE']){?>
                    <div class="left"><img src="<?=\CFile::GetPath($arItem['PROPERTY_ICON_VALUE'])?>" alt="<?=$arItem['NAME']?>" /></div>
                <?}?>
                <div class="right">
                    <div class="weoffer--title"><?=$arItem['~PROPERTY_TITLE_VALUE']['TEXT']?></div>
                    <div class="weoffer--desc"><?=$arItem['~PROPERTY_DESC_VALUE']['TEXT']?></div>
                </div>
            </div>
        <?endforeach;
    ?></div></div><?
}?>