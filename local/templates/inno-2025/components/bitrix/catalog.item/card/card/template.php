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
?>
<!-- Карусель картинок товара -->
    <div class="cards__slider">
        <div class="cards__swiper">
        <? foreach ($morePhoto as $key => $photo) { ?>
            <div class="cards__slide">
                <div class="cards__slide-image">
                    <picture><source data-srcset="<?= $photo['SRC'] ?>" type="image/webp">
                    <img data-src="<?= $photo['SRC'] ?>" alt="">
                    </picture>
                </div>
            </div>
        <? } ?>
        </div>
        <div class="cards__pagg"></div>
    </div>


    <div class="cards__inner">

        <div class="cards__info">

            <div class="cards__name">
                
                <div class="cards__name-title">
                    <? if ($itemHasDetailUrl) : ?>
                    <a href="<?= $item['DETAIL_PAGE_URL'] ?>" title="<?= $productTitle ?>">
                    <? endif; ?>
                    <?= $productTitle ?>
                    <? if ($itemHasDetailUrl) : ?>
                    </a>
                    <? endif; ?>
                </div>

                <div class="cards__rating rating rating_set">
                    <div class="rating__body">
                        <div class="rating__active rating_noActive"></div>
                        <div class="rating__items rating_noActive">
                            <input type="radio" class="rating__item" value="1" name="rating">
                            <input type="radio" class="rating__item" value="2" name="rating">
                            <input type="radio" class="rating__item" value="3" name="rating">
                            <input type="radio" class="rating__item" value="4" name="rating">
                            <input type="radio" class="rating__item" value="5" name="rating">
                        </div>
                    </div>
                    <div class="rating__value">4</div>
                </div>
            </div>
            <div class="cards__btns">
                <button class="cards__btn">
                    <span><svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 4.86114C18 2.18087 15.887 0 13.2904 0C11.3847 0 9.74074 1.17424 8.99985 2.85758C8.25925 1.17424 6.61504 0 4.71022 0C2.11239 0 0 2.18087 0 4.86114C0 5.42652 0.0939378 5.96877 0.267268 6.47411C0.464235 7.04951 0.762714 7.57487 1.14119 8.02799C1.30271 8.22187 1.47785 8.40199 1.66724 8.56742L8.85137 15.9318C8.89561 15.9775 8.95318 16.0003 9.01136 16.0003C9.07015 16.0003 9.12803 15.9775 9.17257 15.9318L16.6234 8.29254L16.6227 8.2916C17.1058 7.7922 17.4843 7.18585 17.7215 6.50945C17.9015 5.99441 18 5.43934 18 4.86114Z" />
                        </svg>
                    </span>
                    Добавить в избранное
                </button>
                <button class="cards__btn">
                    <span><svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.07129 1C4.07129 0.447715 4.519 0 5.07129 0H13.9284C14.4807 0 14.9284 0.447716 14.9284 1V3.07143C14.9284 3.62371 14.4807 4.07143 13.9284 4.07143H5.07129C4.519 4.07143 4.07129 3.62371 4.07129 3.07143V1ZM0 7.78571C0 7.23343 0.447714 6.78571 0.999999 6.78571H11.2143C11.7666 6.78571 12.2143 7.23343 12.2143 7.78571V18C12.2143 18.5523 11.7666 19 11.2143 19H1C0.447715 19 0 18.5523 0 18V7.78571ZM18 14.9286C18.5523 14.9286 19 14.4809 19 13.9286V1C19 0.447715 18.5523 0 18 0H15.9286C15.3763 0 14.9286 0.447716 14.9286 1V13.9286C14.9286 14.4809 15.3763 14.9286 15.9286 14.9286H18Z" />
                        </svg>
                    </span>
                    Добавить к сравнению
                </button>
            </div>
        </div>

        <div class="cards__bottom">
            <div class="cards__bottom-body">
                <div class="cards__bottom-prices">
                    
                    <div class="cards__bottom-oldprice" id="<?= $itemIds['PRICE_OLD'] ?>" <?= ($price['RATIO_PRICE'] >= $price['RATIO_BASE_PRICE'] ? 'style="display: none;"' : '') ?>><?= $price['PRINT_RATIO_BASE_PRICE'] ?></div>
                    
                    <div class="cards__bottom-price" id="<?= $itemIds['PRICE'] ?>">
                        <?
                        if (!empty($price)) {
                            if ($arParams['PRODUCT_DISPLAY_MODE'] === 'N' && $haveOffers) {
                                echo Loc::getMessage(
                                    'CT_BCI_TPL_MESS_PRICE_SIMPLE_MODE',
                                    array(
                                        '#PRICE#' => $price['PRINT_RATIO_PRICE'],
                                        '#VALUE#' => $measureRatio,
                                        '#UNIT#' => $minOffer['ITEM_MEASURE']['TITLE']
                                    )
                                );
                            } else {
                                echo $price['PRINT_RATIO_PRICE'];
                            }
                        }
                        ?>
                    </div>
                    
                    <div class="cards__bottom-discount" id="<?= $itemIds['DSC_PERC'] ?>" <?= ($price['PERCENT'] > 0 ? '' : 'style="display: none;"') ?>><?= -$price['PERCENT'] ?>%</div>

                </div>
                
                    <? if($actualItem['CAN_BUY']): ?>
                        <div class="cards__bottom-info">В наличии</div>
                    <? else: ?>
                        <div class="cards__bottom-info notred">Нет в наличии</div>
                    <? endif; ?>
                
                <a href="#card" data-fancybox class="cards__bottom-add">Добавить в корзину</a>
            </div>
        </div>
        
        <!-- Сердечко - добавить в понравилось -->
        <button class="cards__column-favorite js--data" data-type="fav">
            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 4.86114C18 2.18087 15.887 0 13.2904 0C11.3847 0 9.74074 1.17424 8.99985 2.85758C8.25925 1.17424 6.61504 0 4.71022 0C2.11239 0 0 2.18087 0 4.86114C0 5.42652 0.0939378 5.96877 0.267268 6.47411C0.464235 7.04951 0.762714 7.57487 1.14119 8.02799C1.30271 8.22187 1.47785 8.40199 1.66724 8.56742L8.85137 15.9318C8.89561 15.9775 8.95318 16.0003 9.01136 16.0003C9.07015 16.0003 9.12803 15.9775 9.17257 15.9318L16.6234 8.29254L16.6227 8.2916C17.1058 7.7922 17.4843 7.18585 17.7215 6.50945C17.9015 5.99441 18 5.43934 18 4.86114Z" />
            </svg>
        </button>
        
        <!-- метки типа: Хит, Новинка и т.п. -->
        <? if ($item['LABEL']) { ?>
        <div class="cards__banners" id="<?= $itemIds['STICKER_ID']?>">
        <?
        if (!empty($item['LABEL_ARRAY_VALUE'])) {
            foreach ($item['LABEL_ARRAY_VALUE'] as $code => $value) {
                ?>
                <div class="cards__column-banner">
                    <span title="<?= $value ?>"><?= $value ?></span>
                </div>
            <?
            }
        }
        ?>
        </div>
        <? } ?>

        <div class="cards__bottom-btns">
        <div class="product-item-info-container product-item-hidden" data-entity="buttons-block">
                <?
                if (!$haveOffers)
                {
                    if ($actualItem['CAN_BUY'])
                    {
                        /*?>
                        <div class="product-item-button-container" id="<?=$itemIds['BASKET_ACTIONS']?>">
                            <button class="cards__bottom-btn _btn-blue" id="<?=$itemIds['BUY_LINK']?>"
                                    href="javascript:void(0)" rel="nofollow">Добавить в корзину</button>
                        </div>
                        <?*/
                        ?>
                        <div class="cards__bottom-btn _btn-blue js--data" data-type="basket">
                            <span class="basket--add">Добавить в корзину</span>
                            <span class="basket--in">В корзине</span>
                        </div>
                        <?
                    }
                    else
                    {
                        ?>
                        <div class="product-item-button-container">
                            <!-- <button class="cards__bottom-btn _btn-blue" disabled="disabled" style="background: gray"
                                    id="<?=$itemIds['NOT_AVAILABLE_MESS']?>" href="javascript:void(0)" rel="nofollow">
                                <?=$arParams['MESS_NOT_AVAILABLE']?>
                            </button> -->
                        </div>
                        <?
                    }
                }
                else
                {
                    if ($arParams['PRODUCT_DISPLAY_MODE'] === 'Y')
                    {
                        ?>
                        <div class="product-item-button-container">
                            <?
                            if ($showSubscribe)
                            {
                                $APPLICATION->IncludeComponent(
                                    'bitrix:catalog.product.subscribe',
                                    '',
                                    array(
                                        'PRODUCT_ID' => $item['ID'],
                                        'BUTTON_ID' => $itemIds['SUBSCRIBE_LINK'],
                                        'BUTTON_CLASS' => 'btn btn-primary '.$buttonSizeClass,
                                        'DEFAULT_DISPLAY' => !$actualItem['CAN_BUY'],
                                        'MESS_BTN_SUBSCRIBE' => $arParams['~MESS_BTN_SUBSCRIBE'],
                                    ),
                                    $component,
                                    array('HIDE_ICONS' => 'Y')
                                );
                            }
                            ?>
                            <button class="btn btn-link <?=$buttonSizeClass?>"
                                    id="<?=$itemIds['NOT_AVAILABLE_MESS']?>" href="javascript:void(0)" rel="nofollow"
                                <?=($actualItem['CAN_BUY'] ? 'style="display: none;"' : '')?>>
                                <?=$arParams['MESS_NOT_AVAILABLE']?>
                            </button>
                            <div id="<?=$itemIds['BASKET_ACTIONS']?>" <?=($actualItem['CAN_BUY'] ? '' : 'style="display: none;"')?>>
                                <button class="btn btn-primary <?=$buttonSizeClass?>" id="<?=$itemIds['BUY_LINK']?>"
                                        href="javascript:void(0)" rel="nofollow">
                                    <?=($arParams['ADD_TO_BASKET_ACTION'] === 'BUY' ? $arParams['MESS_BTN_BUY'] : $arParams['MESS_BTN_ADD_TO_BASKET'])?>
                                </button>
                            </div>
                        </div>
                        <?
                    }else{
                        ?>
                        <div class="product-item-button-container">
                            <a class="btn btn-primary <?=$buttonSizeClass?>" href="<?=$item['DETAIL_PAGE_URL']?>">
                                <?=$arParams['MESS_BTN_DETAIL']?>
                            </a>
                        </div>
                        <?
                    }
                }
                ?>
            </div>

            <button class="cards__bottom-comparison js--data" data-type="compare">
                <span><svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.07143 1C4.07143 0.447715 4.51914 0 5.07143 0H14.9286H18C18.5523 0 19 0.447715 19 1V13.9286C19 14.4809 18.5523 14.9286 18 14.9286H15.9286C15.3763 14.9286 14.9286 14.4809 14.9286 13.9286V5.07143C14.9286 4.51914 14.4809 4.07143 13.9286 4.07143H5.07143C4.51914 4.07143 4.07143 3.62371 4.07143 3.07143V1ZM0 7.78571C0 7.23343 0.447714 6.78571 0.999999 6.78571H11.2143C11.7666 6.78571 12.2143 7.23343 12.2143 7.78571V18C12.2143 18.5523 11.7666 19 11.2143 19H1C0.447715 19 0 18.5523 0 18V7.78571Z" />
                    </svg>
                </span>Добавить к сравнению</button>
                <!-- <label id="<?= $itemIds['COMPARE_LINK'] ?>">
                    <input type="checkbox" data-entity="compare-checkbox">
                    <span data-entity="compare-title"><?= $arParams['MESS_BTN_COMPARE'] ?></span>
                </label> -->
        </div>
    </div>