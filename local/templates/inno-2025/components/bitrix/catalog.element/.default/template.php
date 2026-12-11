<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<? if($arResult['NAME'] != 'Имплантат Submerged с имплантоводом') {
    //pref($arResult); die('absdashdbhasbdh');
}?>
<?
$isComplect = $arResult["PROPERTIES"]['IS_COMPLECT']['VALUE'] && $arResult["PROPERTIES"]['IS_COMPLECT']['VALUE'] == 'YES';
$isSpecialOffer = false;
foreach($arResult['OFFERS'] as $arOffer) {
    if(!empty($arOffer['PROPERTIES']['STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY']['VALUE']) && $arOffer['PROPERTIES']['TOVAR_YAVLYAETSYA_SPETSPREDLOZHENIEM']['VALUE']=='Да') {
        $isSpecialOffer = true;
    }
}
?>

<a href="<?=$arParams['DETAIL_PAGE_URL'] ?: $arResult['DETAIL_PAGE_URL']?>" class="catalog-list__item" <?=(!empty($arResult['PROPERTIES']['COLOR_HEADER']['VALUE'])) ? 'style="border-bottom: 4px solid #'.$arResult['PROPERTIES']['COLOR_HEADER']['VALUE'].';"' : ''?>>
    <div class="catalog-list__item-img">
        <img src="<?=(!empty($arResult['PREVIEW_PICTURE']['SRC'])) ? makeImage($arResult['PREVIEW_PICTURE']['SRC'],['h'=>200,'w'=>160]) : SITE_TEMPLATE_PATH.'/images/nophoto_135x120.jpg'?>" alt="<?=$arResult['NAME']?>">
    </div>
    <div class="catalog-list__item-descr"><?=$arResult['NAME']?>
        <?if(!empty($arResult['PROPERTIES']['LIST_TITLE2']['VALUE'])):?>
            <div class="catalog-list__item-descr-title2"><?=$arResult['PROPERTIES']['LIST_TITLE2']['VALUE']?></div>
        <?endif;?>
    </div>
    <?if($isSpecialOffer): ?>
    <div class="catalog-list__item-special">Содержит спецпредложения!</div>
    <?endif;?>
    <div class="catalog-list__item-price">
        <?if($USER->IsAuthorized()):?>
            <?if(!empty($arResult["MIN_PRICE"]["VALUE"]) && empty($arResult["PROPERTIES"]["HIDE_PRICE"]["VALUE"])){?>
                <?if ($isComplect) { ?>
                    <span>от </span><?=$arResult["MIN_PRICE"]["PRINT_DISCOUNT_VALUE_NOVAT"]?>
                    <? if ($arResult["MIN_PRICE"]["DISCOUNT_VALUE_NOVAT"] !== $arResult["MIN_PRICE"]["VALUE_NOVAT"]) { ?>
                        <span class="search-price-old"><?=$arResult["MIN_PRICE"]["PRINT_VALUE_NOVAT"]?></span>
                    <? } ?>
                <? } else { ?>
                    <span>от </span><?=$arResult["MIN_PRICE"]["PRINT_DISCOUNT_VALUE_VAT"]?>
                    <? if ($arResult["MIN_PRICE"]["DISCOUNT_VALUE_VAT"] !== $arResult["MIN_PRICE"]["VALUE_VAT"]) { ?>
                        <span class="search-price-old"><?=$arResult["MIN_PRICE"]["PRINT_VALUE_VAT"]?></span>
                    <? } ?>
                <? } ?>
            <?}?>
        <?endif;?>
        </div>
</a>
