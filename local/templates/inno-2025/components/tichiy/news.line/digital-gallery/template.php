<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
if(!empty($arResult['ITEMS'])){
?>
    <div class="container swiper-digital">
        <!-- Slider main wrapper -->
        <div class="swiper-container-wrapper">
            <!-- Slider main container -->
            <div class="swiper-container gallery-top">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    <?
                    $images = [];
                    foreach ($arResult['ITEMS'] as $arItem){
                        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

                        $image = \CFile::GetPath($arItem['PROPERTY_GALLERY_VALUE']);

                        if($image){
                            $images[] = $image;

                            ?><div class="swiper-slide" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                                <picture> <source srcset="<?=$image?>"> <img alt="image" src="<?=$image?>"> </picture>
                            </div><?
                        }
                    }
                    ?>

                </div>
                <!-- Add Arrows -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
            <?if(!empty($images)){?>
                <!-- Slider thumbnail container -->
                <div class="swiper-container gallery-thumbs">
                    <!-- Additional required wrapper -->
                    <div class="swiper-wrapper">
                        <!-- Slides -->
                        <?foreach ($images as $image){?>
                            <div class="swiper-slide">
                                <picture> <source srcset="<?=$image?>"> <img alt="image" src="<?=$image?>"> </picture>
                            </div>
                        <?}?>
                    </div>
                </div>
            <?}?>
        </div>
    </div>
<?php }?>