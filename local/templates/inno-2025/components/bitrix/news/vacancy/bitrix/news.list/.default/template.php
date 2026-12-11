<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
if (empty($arResult["ITEMS"])) return;
?>
<div class="vakancy--list">
    <?foreach($arResult["ITEMS"] as $arItem):?>
    <?
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('NEWS_ELEMENT_DELETE_CONFIRM')));

    ?>
        <div class="vakancy--item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
            <div class="vakancy--item-left">
                <div class="vakancy--item-title"><?=$arItem['NAME']?></div>
                <div class="vakancy--item-row">
                    <?if($arItem['PROPERTIES']['METRO']['VALUE']){?>
                        <div class="vakancy--list-item">
                            <?if($arItem['PROPERTIES']['METRO_COLOR']['VALUE_XML_ID']){
                                ?><span class="metro--color" style="background-color: <?=$arItem['PROPERTIES']['METRO_COLOR']['VALUE_XML_ID']?>"></span><?
                            }?>
                            <?=$arItem['PROPERTIES']['METRO']['VALUE']?>
                        </div>
                    <?}?>
                    <?if($arItem['PROPERTIES']['EXP']['VALUE']){?>
                        <div class="vakancy--exp">
                            <span class="name">Опыт работы:</span>
                            <span class="value"><?=$arItem['PROPERTIES']['EXP']['VALUE']?></span>
                        </div>
                    <?}?>
                    <?if($arItem['PROPERTIES']['FORMAT']['VALUE']){?>
                        <div class="vakancy--format">
                            <?=$arItem['PROPERTIES']['FORMAT']['VALUE']?>
                        </div>
                    <?}?>
                </div>
            </div>
            <div class="vakancy--item-right">
                <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="btn--light">Подробнее</a>
            </div>
        </div>
    <?endforeach;?>
</div>

<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?>
<?endif;?>