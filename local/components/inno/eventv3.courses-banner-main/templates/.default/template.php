<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @global CMain $APPLICATION
 * @var array $arResult
 */

$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/mainPageEventDesktop.css');
$asset->addJs(SITE_TEMPLATE_PATH . '/js/mainPageEventDesktop.js');
?>

<div class="swiper-events1">
    <div class="main-page-header">Ближайшие курсы</div>
    <div class="swiper swiper-outer">
        <div class="swiper-wrapper">
            <?php
            if(empty($arResult['CARDS'])){
                ?><div class="swiper-slide">
                    <div class="events__inner">
                        <div class="events__image2"
                             style="background-image: url('/upload/no-courses.png')">
                        </div>
                    </div>
                </div><?
            }
            foreach ($arResult['CARDS'] as $arEvent): ?>
                <div class="swiper-slide">
                    <div class="events__inner">
                        <div class="events__image"
                             style="background-image: url('<?= CFile::GetPath($arEvent['courseImage']); ?>')">
                        </div>
                        <div>
                            <div class="events__description">
                                <div class="events__name"><?= $arEvent['lector'] ?></div>
                                <div class="events__who">
                                    <span><?= $arEvent['lectorPosition'] ?></span></div>
                                <div class="events__wrapper-white">
                                    <div><span><?= $arEvent['title'] ?></span></div>
                                </div>
                                <div class="events__where">
                                    <div>
                                        <span class="event-date"></span><?= $arEvent['dateTimeForSending'] ?>
                                    </div>
                                    <div>
                                        <span class="event-location"></span><?= $arEvent['city'] ?>
                                    </div>
                                </div>
                            </div>
                            <a href="<?= $arEvent['href'] ?>"
                               class="events__btn transition-gradient-hover-button mobile-gradient-button"><span>Узнать подробнее</span></a>
                        </div>
                    </div>

                </div>
            <?php endforeach;
            ?>

        </div>
    </div>
    <div class="swiper-pagination swiper-pagination-events1"></div>
</div>
