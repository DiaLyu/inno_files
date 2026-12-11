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

if($arResult['HAS_ELEMENTS']){
    ?>
    <section class="section-faq">
        <div class="faq__wrapper">
            <?php
            foreach($arResult["ITEMS"] as $arItem):
                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

                ?><details id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                    <summary><?=$arItem['NAME']?></summary>
                    <p>
                        <?=$arItem['~PREVIEW_TEXT']?>
                    </p>
                </details>
            <?endforeach;

            if(!empty($arResult['SECTIONS'])){
                foreach ($arResult['SECTIONS'] as $SECTION){
                    if(!empty($SECTION['ITEMS'])){
                        ?><div class="faq--group">
                            <div class="faq--group-title"><?=$SECTION['NAME']?></div>
                            <?foreach ($SECTION['ITEMS'] as $arItem){
                                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

                                ?><details id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                                    <summary><?=$arItem['NAME']?></summary>
                                    <p>
                                        <?=$arItem['~PREVIEW_TEXT']?>
                                    </p>
                                </details><?
                            }?>
                        </div><?
                    }
                }
            }
            ?>
        </div>
    </section><?
}?>