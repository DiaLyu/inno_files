<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
if(!empty($arResult['ITEMS'])){
?>
    <div class="represent__brands-row row">
    <?
    foreach ($arResult['ITEMS'] as $arItem){
        if(!$arItem['PROPERTY_LINK_VALUE'])
            continue;

        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

        $image = \CFile::GetByID($arItem['PROPERTY_DESKTOP_VALUE'])->Fetch();

        if(strrpos($image['CONTENT_TYPE'],'webp') === false){
            $imageSrc = \Rest\Image\Image::resize($arItem['PROPERTY_DESKTOP_VALUE'], ['width' => 900, 'height' => 900]);
            $imageSrc = $GLOBALS['WEBP'] ? \Rest\Image\Image::getWebP($imageSrc) : $imageSrc;
        }else{
            $imageSrc = \CFile::GetPath($arItem['PROPERTY_DESKTOP_VALUE']);
        }

        $class  = 'col-md-3 col-lg-3 col-sm-6 col-6 represent__brands-item hovering-item';
        $attr   = '';

        if($arItem['PROPERTY_WIDE_VALUE']) {
            $class = 'd-block col-md-6 col-lg-6 col-sm-6 col-12 represent__brands-item wide-block';
            $attr = 'data-slider="2"';
        }

        ?><a href="<?=$arItem['PROPERTY_LINK_VALUE']?>" class="<?=$class?>" <?=$attr?> id="<?=$this->GetEditAreaId($arItem['ID']);?>">
            <?
            if($arItem['PROPERTY_WIDE_VALUE']){
                ?><div class="represent__brands-wrap" style="overflow: hidden">
                    <img src="<?=$imageSrc?>" alt="<?=$arItem['NAME']?>" style="width: 100%;height: 100%;">
                </div><?
            }else{
                ?><div class="represent__brands-wrap">
                    <div class="represent__brands-box">
                        <img alt="brand-icon" src="<?=$imageSrc?>"/>
                        <p class="represent__brands-descr"><?=$arItem['NAME']?></p>
                    </div>
                </div><?
            }
            ?>
        </a><?
    }
    ?>
    </div>
<?php }?>