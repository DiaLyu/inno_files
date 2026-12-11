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

if(!empty($arResult["ITEMS"]) || !empty($arResult['SECTIONS'])){
    ?>
    <section class="section-docs">
        <div class="container">
            <div id="lightgallery" class="docs__items">
                <?php
                foreach($arResult["ITEMS"] as $arItem):
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

                    $file = false;
                    if($arItem['PROPERTY_FILE_VALUE']){
                        $file = \CFile::GetPath($arItem['PROPERTY_FILE_VALUE']);
                    }

                    $preview = $arItem['PROPERTY_FILE_VALUE'];
                    ?><div class="docs__item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                        <div class="docs--img">
                            <a
                                    href="<?=$arItem['PREVIEW_PICTURE']['SRC']?>"
                                    class="docs__item-image"
                                    data-lg-size="1600-2400"
                            >
                                <img src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" alt="<?=$arItem['NAME']?>" />
                            </a>
                        </div>
                        <h3 class="docs__item-title"><?=$arItem['NAME']?></h3>
                        <a href="<?=$file?>" target="_blank" class="docs__item-button btn--light" download
                        >Скачать<img
                                    src="<?=SITE_TEMPLATE_PATH?>/images/svg/icon-link.svg"
                                    alt="link"
                                    width="24"
                                    height="24"
                            /></a>
                    </div>
                <?endforeach;

                if(!empty($arResult['SECTIONS'])){
                    foreach ($arResult['SECTIONS'] as $SECTION){
                        if(!empty($SECTION['ITEMS'])){
                            ?><div class="faq--group">
                                <div class="faq--group-title"><?=$SECTION['NAME']?></div>
                                <?if($SECTION['DESCRIPTION']){
                                    ?><div class="faq--group-desc"><?=$SECTION['DESCRIPTION']?></div><?
                                }?>
                            </div>
                            <?foreach ($SECTION['ITEMS'] as $arItem){
                                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

                                $file = false;
                                if($arItem['PROPERTY_FILE_VALUE']){
                                    $file = \CFile::GetPath($arItem['PROPERTY_FILE_VALUE']);
                                }

                                $preview = $arItem['PROPERTY_FILE_VALUE'];
                                ?><div class="docs__item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                                <div class="docs--img">
                                    <a
                                            href="<?=$arItem['PREVIEW_PICTURE']['SRC']?>"
                                            class="docs__item-image"
                                            data-lg-size="1600-2400"
                                            data-external-thumb-image="<?=$arItem["PREVIEW_PICTURE"]['SRC']?>"
                                    >
                                        <img src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" alt="<?=$arItem['NAME']?>" />
                                    </a>
                                </div>
                                <h3 class="docs__item-title"><?=$arItem['NAME']?></h3>
                                <a href="<?=$file?>" target="_blank" class="docs__item-button btn--light" download=""
                                >Скачать<img
                                            src="<?=SITE_TEMPLATE_PATH?>/images/svg/icon-link.svg"
                                            alt="link"
                                            width="24"
                                            height="24"
                                    /></a>
                                </div><?
                            }?>
                            <?
                        }
                    }
                }
                ?>
            </div>
        </div>
    </section><?
}?>
