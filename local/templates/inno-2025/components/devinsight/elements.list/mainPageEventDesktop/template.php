<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/mainPageEventDesktop.css');
?>
<div class="swiper-events1">
	<div class="main-page-header">Ближайшие курсы</div>
	<div class="swiper swiper-outer">
		<div class="swiper-wrapper">
			<?foreach($arResult as $arEvent):?>
			<div class="swiper-slide">
				<div class="events__inner">
					<div class="events__image" style="background-image: url('<?=CFile::GetPath($arEvent['PROPERTY_MAIN_BANNER_IMAGE_VALUE']) ?? CFile::GetPath($arEvent['PROPERTY_DETAIL_SPEAKER_IMAGE_VALUE']) ?>')"></div>
					<div>
						<div class="events__description">
							<div class="events__name"><?=$arEvent['PROPERTY_DESKTOP_MAIN_DOCTOR_VALUE']?></div>
							<div class="events__who"><span><?=$arEvent['~PROPERTY_DESKTOP_MAIN_DOCTOR_SPEC_VALUE']?></span></div>
							<div class="events__wrapper-white"><div><span><?=$arEvent['~PROPERTY_DESKTOP_MAIN_NAME_VALUE']['TEXT']?></span></div></div>
							<div class="events__where">
								<div><span class="event-date"></span><?=explode(",", $arEvent['PROPERTY_DESKTOP_MAIN_DATE_VALUE'], 2)[0]?></div>
								<div><span class="event-location"></span><?=explode(",", $arEvent['PROPERTY_DESKTOP_MAIN_DATE_VALUE'], 2)[1]?></div>
							</div>
						</div>
						<a href="/events/<?=$arEvent['CODE']?>/" class="events__btn transition-gradient-hover-button mobile-gradient-button"><span>Узнать подробнее</span></a>
					</div>
				</div>
 
			</div>
			<?endforeach;?>

		</div>
	</div>
	<div class="swiper-pagination swiper-pagination-events1"></div>
</div>
<?php
$asset->addJs(SITE_TEMPLATE_PATH . '/js/mainPageEventDesktop.js');
?>
