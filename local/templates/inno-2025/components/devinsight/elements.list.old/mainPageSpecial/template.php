<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/mainPageSpecial.css');

?>
<div class="special">
    <div class="container">
        <div class="special__row swiper-quadro-row">

            <div class="swiper swiper-special1 swiper-special-quadro">
                <div class="swiper-wrapper">

                    <?$counter = 0;
                    foreach($arResult as $item):?>
					<? if($counter == 0) {
                        echo('<div class="swiper-slide special-any-slide">');
                    }?>
                    <div class="special__column-swiper">
						<div class="column-swiper-inner">
							<a href="<?=$item['DETAIL_PAGE_URL']?>" class="special__item">
								<div class="action-label"></div>
								<div class="special__item-img"><img src="<?=CFile::GetPath($item['PREVIEW_PICTURE']);?>" alt=""></div>
								<div class="special__item-descr"><?=$item['NAME']?></div>
                                <?$price = intval($item['CATALOG_PRICE_3']);?>
                                <?if($price){?>
                                    <div class="special-price-block">
                                        <div class="current-price">от <span><?=CCurrencyRates::ConvertCurrency($price, "USD", "RUB")?></span> ₽</div>
                                        <?if($item['OFFERS'][0]['PROPERTY_STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY_VALUE'] > 0 ):?>
                                            <div class="old-price"><?=$item['OFFERS'][0]['PROPERTY_STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY_VALUE']?> ₽</div>
                                        <?endif;?>
                                    </div>
								<?}?>
							</a>
							<a href="<?=$item['DETAIL_PAGE_URL']?>" class="transition-gradient-hover-button"><span>Узнать подробнее</span></a>
						</div>
                    </div>
					<? $counter++;
                    if($counter == 4) {
                        echo('</div>');
                        $counter = 0;
                    }?>
                    <?endforeach;?>
					<? if($counter != 0) {
                        echo('</div>');
                    }?>
                </div>
                </div>
            <div class="swiper-pagination swiper-pagination-special1 swiper-pagination-special-quadro"></div>
            <!-- If we need navigation buttons -->
            <div class="swiper-button-prev" id="special-prev"></div>
            <div class="swiper-button-next" id="special-next"></div>
        </div>

        <div class="special__row swiper-tetra-row">
            <div class="swiper swiper-special1 swiper-special-tetra">
                <div class="swiper-wrapper">

                    <?$counter = 0;
                    foreach($arResult as $item):?>
					<? if($counter == 0) { echo('<div class="swiper-slide special-any-slide">'); }?>
                    <div class="special__column-swiper">
						<div class="column-swiper-inner">
							<a href="<?=$item['DETAIL_PAGE_URL']?>" class="special__item">
								<div class="action-label"></div>
								<div class="special__item-img"><img src="<?=CFile::GetPath($item['PREVIEW_PICTURE']);?>" alt=""></div>
								<div class="special__item-descr"><?=$item['NAME']?></div>
								<div class="special-price-block">
									<div class="current-price">от <span><?=intval($item['CATALOG_PRICE_7'])?></span> ₽</div>
									<?if($item['OFFERS'][0]['PROPERTY_STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY_VALUE'] > 0 ):?>
									<div class="old-price"><?=$item['OFFERS'][0]['PROPERTY_STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY_VALUE']?> ₽</div>
									<?endif;?>
								</div>
							</a>
							<a href="<?=$item['DETAIL_PAGE_URL']?>" class="transition-gradient-hover-button"><span>Узнать подробнее</span></a>
						</div>
                    </div>
					<? $counter++; if($counter == 3) { echo('</div>'); $counter = 0; }?>
                    <?endforeach;?>
					<? if($counter != 0) { echo('</div>'); }?>

                </div>
                </div>
                <div class="swiper-pagination swiper-pagination-special1 swiper-pagination-special-tetra"></div>

        </div>
    </div>
</div>

<?php
$asset->addJs(SITE_TEMPLATE_PATH . '/js/mainPageSpecial.js');
?>
