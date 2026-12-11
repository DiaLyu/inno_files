<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
if(!empty($arResult['ITEMS'])){
?>
<div class="represent__slider test">
    <!-- ! Slider main container -->
    <div class="swiper swiper-main-slider">
        <div class="swiper-wrapper">
            <?
            foreach ($arResult['ITEMS'] as $arItem){
                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

                $image = \CFile::GetByID($arItem['PROPERTY_DESKTOP_VALUE'])->Fetch();

                if(strrpos($image['CONTENT_TYPE'],'webp') === false){
                    $imageSrc = \Rest\Image\Image::resize($arItem['PROPERTY_DESKTOP_VALUE'], ['width' => 900, 'height' => 900]);
                    $imageSrc = $GLOBALS['WEBP'] ? \Rest\Image\Image::getWebP($imageSrc) : $imageSrc;
                }else{
                    $imageSrc = \CFile::GetPath($arItem['PROPERTY_DESKTOP_VALUE']);
                }

                ?><div class="swiper-slide" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                    <img src="<?=$imageSrc?>" alt="<?=$arItem['NAME']?>">
                    <?if($arItem['PROPERTY_LINK_VALUE']){?>
                        <a href="<?=$arItem['PROPERTY_LINK_VALUE']?>" class="main-page-slider-button"><span><?=$arItem['PROPERTY_BTN_NAME_VALUE'] ?: 'Подробнее'?></span></a>
                    <?}?>
                </div><?
            }
            ?>
        </div>
        <!-- If we need pagination -->
        <div class="swiper-pagination swiper-pagination-main-slider"></div>

    </div>
</div>
<div class="represent__slider-mobile">
    <!-- ! Slider main container -->
    <div class="swiper swiper-main-slider">
        <div class="swiper-wrapper">
            <?
            foreach ($arResult['ITEMS'] as $arItem){

                $image = \CFile::GetByID($arItem['PROPERTY_MOBILE_VALUE'])->Fetch();
                $imageSrc = '';

                if(strrpos($image['CONTENT_TYPE'],'webp') === false){
                    $imageSrc = \Rest\Image\Image::resize($arItem['PROPERTY_MOBILE_VALUE'], ['width' => 900, 'height' => 900]);
                    $imageSrc = $GLOBALS['WEBP'] ? \Rest\Image\Image::getWebP($imageSrc) : $imageSrc;
                }else{
                    $imageSrc = \CFile::GetPath($arItem['PROPERTY_MOBILE_VALUE']);
                }

                ?>
                <div class="swiper-slide">
                    <img src="<?=$imageSrc?>" alt="<?=$arItem['NAME']?>">
                    <?if($arItem['PROPERTY_LINK_VALUE']){?>
                        <a href="<?=$arItem['PROPERTY_LINK_VALUE']?>" class="transition-gradient-hover-button"><span><?=$arItem['PROPERTY_BTN_NAME_VALUE'] ?: 'Подробнее'?></span></a>
                    <?}?>
                </div><?
            }
            ?>
        </div>
        <!-- If we need pagination -->
        <div class="swiper-pagination swiper-pagination-main-slider-mobile"></div>

    </div>
</div>
<?php }?>