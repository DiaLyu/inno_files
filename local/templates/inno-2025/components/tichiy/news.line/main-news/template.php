<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
if(!empty($arResult['ITEMS'])){
    ?>
    <div class="news">
        <div class="container">
            <?$counter = 0;?>
            <div class="news-grid">
                <?foreach($arResult['ITEMS'] as $k => $arItem){
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="news-block <? echo(($counter % 4 == 0 || $counter % 4 == 3) ? 'even' : 'odd') ?> <? echo($counter > 1 ? 'hidden' : '') ?> <? echo($counter > 1 ? 'mobile-hidden' : '') ?>"  id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                        <div class="news-block-inner">
                            <div class="news-text-column">
                                <div class="n-title"><?=$arItem['NAME']?></div>
                                <div class="n-description"><?=$arItem['~PROPERTY_LIST_TEXT_DESKTOP_VALUE']['TEXT']?></div>
                                <div class="date-and-link">
                                    <div class="date"><?=$arItem['PROPERTY_SUBLABEL_VALUE']?></div>
                                    <?if($arItem['PROPERTY_DESKTOP_FLAG_HIDE_DETAIL_VALUE'] != 'Да'):?>
                                        <div class="link"><span></span></div>
                                    <?endif;?>
                                </div>
                            </div>
                            <div class="news-image-column" style="background-image: url('<?=$arItem['PREVIEW_PICTURE']['SRC']?>')"></div>
                        </div>
                    </a>

                    <?$counter++;?>
                <?}?>
            </div>
            <?if(count($arResult['ITEMS']) > 4):?>
                <a href="/news/" class="news-show-more">Все новости</a>
            <?endif;?>
        </div>
    </div>
    <?
?>
<?php }?>