<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $item
 * @var array $actualItem
 * @var array $minOffer
 * @var array $itemIds
 * @var array $price
 * @var array $measureRatio
 * @var bool $haveOffers
 * @var bool $showSubscribe
 * @var array $morePhoto
 * @var bool $showSlider
 * @var bool $itemHasDetailUrl
 * @var string $imgTitle
 * @var string $productTitle
 * @var string $buttonSizeClass
 * @var CatalogSectionComponent $component
 */

$morePhoto = [];

$image = $actualItem['DETAIL_PICTURE'] ?? $actualItem['PREVIEW_PICTURE'];

$pict['SRC'] = \Rest\Image\Image::resize($image, ['width' => 460, 'height' => 460]);

if(!$pict['SRC']) $pict['SRC'] = $GLOBALS['OPT']['BLANK'];

$pict = $pict['SRC'];

$morePhoto[] = $pict;

if(!empty($actualItem["IMAGES"]['460_460']))
    $morePhoto = array_merge($morePhoto, $actualItem["IMAGES"]['460_460']);

if(!$actualItem["IMAGES"]['460_460'] && $actualItem["PROPERTIES"]['MORE_PHOTO']['VALUE']){
    foreach ($actualItem["PROPERTIES"]['MORE_PHOTO']['VALUE'] as $photoID){
        $morePhoto[] = \Rest\Image\Image::resize($photoID, ['width' => 460, 'height' => 460]);
    }
}

$maxCnt = \Tichiy\Admin\Helpers\Option::getValue('cat--morephoto-cnt');
if($maxCnt && count($morePhoto) > $maxCnt){
    $morePhoto = array_slice($morePhoto, 0, $maxCnt);
}

?>
<div class="item--link">
    <a href="<?=$actualItem['DETAIL_PAGE_URL']?>" class="item--img"><?
        echo \Rest\Catalog\Item::getStickersHTML($actualItem);

        if(!empty($morePhoto) && count($morePhoto) > 1){

            /*$parts = count($morePhoto);
            ?>
            <div class="js--card-splide splide" data-options='<?=json_encode([
                'breakpoints' => [

                ],
                'arrows' => false,
                'perPage' => 1,
                'speed' => 0,
                'type' => false,
                'pagination' => true,
            ])?>'>
                <div class="splide__track">
                    <div class="splide__list">
                        <?foreach ($morePhoto as $IMAGE){?>
                            <div class="splide__slide"><img src="<?=$IMAGE;?>" alt="<?=$productTitle?>"></div>
                        <?}?>
                    </div>
                </div>
            </div>
            <div class="js--slider-blocks">
                <?
                for ($i = 0; $i <= $parts - 1; $i++) {
                    ?><span class="js--slide-eq" data-id="<?=$i?>" style="width: <?=100 / $parts?>%"></span><?
                }
                ?>
            </div>
        <?*/
            ?><img src="<?=$pict;?>" alt="<?=$productTitle?>" /><?
        } else {?>
            <img src="<?=$pict;?>" alt="<?=$productTitle?>" />
        <?}?>
        <?/*?>
        <div class="item--btns">
            <div class="item--fav js--data" data-type="fav"><svg width="22" height="20"><use xlink:href="#fav" x="0" y="0"></use></svg></div>
            <div class="item--fav js--data" data-type="compare"><svg width="18" height="22"><use xlink:href="#compare" x="0" y="0"></use></svg></div>
        </div>
        <?*/?>
    </a>
    <div class="item--info">
        <?/*$dynamicArea = new \Bitrix\Main\Composite\StaticArea("vote_" . $actualItem["ID"]);
        $dynamicArea->startDynamicArea();
        ?>
        <div class="item--reyt"><?$APPLICATION->IncludeComponent(
                "bitrix:iblock.vote",
                "stars",
                Array(
                    "CACHE_TIME" => "36000000",
                    "CACHE_TYPE" => "A",
                    "ELEMENT_CODE" => $actualItem["CODE"],
                    "ELEMENT_ID" => $actualItem["ID"],
                    "IBLOCK_ID" => "34",
                    "IBLOCK_TYPE" => "catalog",
                    "MAX_VOTE" => "5",
                    "MESSAGE_404" => "",
                    "SET_STATUS_404" => "N",
                    "VOTE_NAMES" => array("1", "2", "3", "4", "5", "")
                ),
                $component,
                ''
            );?></div>
        <?$dynamicArea->finishDynamicArea();*/?>
        <a href="<?=$actualItem['DETAIL_PAGE_URL']?>" class="item--title"><?=$productTitle?></a>
        <div class="item--props">
            <?
            $frame = new \Bitrix\Main\Page\FrameHelper("product-status-" . $actualItem['ID']);
            $frame->begin();
            echo \Rest\Catalog\Item::getQuantityHTML($actualItem, true);
            $frame->beginStub();
            //заглушка
            $frame->end();?>
        </div>
        <div class="item--price-box">
            <?
            //Цена
            $frame = new \Bitrix\Main\Page\FrameHelper("product-price-" . $actualItem['ID']);
            $frame->begin();
            echo \Rest\Catalog\Item::getPriceHTML($actualItem, true);
            $frame->beginStub();
            //заглушка
            $frame->end();
            ?>
        </div>
    </div>
    <div class="item--footer"><?
        //Кнопка покупки
        $frame = new \Bitrix\Main\Page\FrameHelper("product-price-" . $actualItem['ID']);
        $frame->begin();
            echo \Rest\Catalog\Item::getToBasketHTML($actualItem);
        $frame->beginStub();
        //заглушка
        $frame->end();
        ?>
    </div>
</div>