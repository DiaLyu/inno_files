<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/mainPageSpecial.css');
?>
<div class="special">
    <div class="container">
        <div class="special__row swiper-quadro-row">
            <div class="swiper swiper-special1 swiper-special-quadro">
                <div class="swiper-wrapper">
                    <?
                    foreach($arResult as $item):
                    $sticker = $item['PROPERTY_STICKERS_VALUE'] ? mb_strtolower($item['PROPERTY_STICKERS_VALUE']) : "акция"?>
                        <div class="swiper-slide special-any-slide">
                            <div class="special__column-swiper">
                                <div class="column-swiper-inner">
                                    <a href="<?=$item['DETAIL_PAGE_URL']?>" class="special__item">
                                        <div class="action-label">
                                            <span><?= $sticker ?></span>
                                        </div>
                                        <div class="special__item-img"><img src="<?=CFile::GetPath($item['PREVIEW_PICTURE']);?>" alt=""></div>
                                        <div class="special__item-descr"><?=$item['NAME']?></div>
                                            <div class="special-price-block">
                                            <div class="current-price">от <span><?=intval($item['CATALOG_PRICE_7'])?></span> ₽</div>
                                                <?

                                                $price = $item['OFFERS'][0]['PROPERTY_STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY_VALUE'];
                                                if((int)$item['OFFERS'][0]['PRICE_VALUE'] > 0)
                                                    $price = (int)$item['OFFERS'][0]['PRICE_VALUE'];

                                                if($price > 0 ):?>
                                                    <div class="old-price"><?=$price?> ₽</div>
                                                <?endif;?>
                                            </div>
                                    </a>
                                    <a href="<?=$item['DETAIL_PAGE_URL']?>" class="transition-gradient-hover-button"><span>Узнать подробнее</span></a>
                                </div>
                            </div>
                        </div>
                    <?endforeach;?>
                </div>
            </div>
            <div class="swiper-pagination swiper-pagination-special1 swiper-pagination-special-quadro"></div>
            <!-- If we need navigation buttons -->
            <div class="swiper-button-prev" id="special-prev"></div>
            <div class="swiper-button-next" id="special-next"></div>
        </div>
<?/*?>
        <div class="special__row swiper-tetra-row">
            <div class="swiper swiper-special1 swiper-special-tetra">
                <div class="swiper-wrapper">
                    <?
                    foreach($arResult as $item):?>
                        <div class="swiper-slide special-any-slide">
                            <div class="special__column-swiper">
                                <div class="column-swiper-inner">
                                    <a href="<?=$item['DETAIL_PAGE_URL']?>" class="special__item">
                                        <div class="action-label"></div>
                                        <div class="special__item-img"><img src="<?=CFile::GetPath($item['PREVIEW_PICTURE']);?>" alt=""></div>
                                        <div class="special__item-descr"><?=$item['NAME']?></div>
                                        <div class="special-price-block">
                                            <div class="current-price">от <span><?=intval($item['CATALOG_PRICE_7'])?></span> ₽</div>
                                            <?
                                            $price = $item['OFFERS'][0]['PROPERTY_STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY_VALUE'];
                                            if((int)$item['OFFERS'][0]['PRICE_VALUE'] > 0)
                                                $price = (int)$item['OFFERS'][0]['PRICE_VALUE'];

                                            if($price > 0 ):?>
                                            <div class="old-price"><?=$price?> ₽</div>
                                            <?endif;?>
                                        </div>
                                    </a>
                                    <a href="<?=$item['DETAIL_PAGE_URL']?>" class="transition-gradient-hover-button"><span>Узнать подробнее</span></a>
                                </div>
                            </div>
                        </div>
                    <?endforeach;?>
                </div>
            </div>
            <div class="swiper-pagination swiper-pagination-special1 swiper-pagination-special-tetra"></div>
        </div>
        <?*/?>
    </div>
</div>

<?php
$asset->addJs(SITE_TEMPLATE_PATH . '/js/mainPageSpecial.js');
?>
