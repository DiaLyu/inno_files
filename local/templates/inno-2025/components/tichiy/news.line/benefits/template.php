<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
if(!empty($arResult['ITEMS'])){
    ?><div class="advantages">
    <?
    foreach ($arResult['ITEMS'] as $k => $arItem){
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

        $icon = $arItem['PROPERTY_ICON_VALUE'];
        if($icon)
            $icon = \CFile::GetPath($icon);

        ?><div class="advantage" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
            <div class="advantage-icon"><?if($icon){
                echo \Rest\Image\Image::showIconSvg($icon);
            }?></div>
            <div>
                <div class="ad-header"><?=$arItem['NAME']?></div>
                <div class="ad-description"><?=$arItem['~DETAIL_TEXT']?></div>
            </div>
        </div>
        <?
    }
    ?>
    </div>
    <?
?>
<?php }?>