<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
if(!empty($arResult['ITEMS'])){
    $new = array_chunk($arResult['ITEMS'], 3);

    ?><div class="col-12 capsule-desktop"><div class="container"><?
    foreach ($new as $k => $arRow){
        if(!empty($arRow)){
            ?><div class="row capsule-container"><?
            $class = 'col-md-4 col-sm-12 capsule capsule-first';
            if($k > 0)
                $class = 'col-md-6 col-sm-12 capsule capsule-second';

            foreach ($arRow as $arItem){
                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

                ?><div class="<?=$class?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                    <h3><?=$arItem['NAME']?></h3>
                    <?=$arItem['~DETAIL_TEXT']?>
                </div><?
            }
            ?></div><?
        }
    }
    ?></div></div>
    <div class="col-12 capsule-mobile">
        <div class="container">
            <div class="capsule__details">
                <?foreach ($arResult['ITEMS'] as $arItem){
                    ?><details class="details">
                        <summary class="details__summary"><?=$arItem['NAME']?></summary>
                        <div class="details__content">
                            <?=$arItem['~DETAIL_TEXT']?>
                        </div>
                    </details><?
                }?>
            </div>
        </div>
    </div>
    <?
?>
<?php }?>