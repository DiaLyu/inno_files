<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @var array $arResult
 * @global CMain $APPLICATION
 */

$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss('/local/templates/inno-2025/css/courses_main.css');
$asset->addCss('/local/templates/inno-2025/css/courses.css');

$hasHidden = $hideCards = false;

if (!empty($arResult['COURSE']['CARDS']['VIEW'])) {
    $i = 0;
    foreach ($arResult['COURSE']['CARDS']['VIEW'] as $card){
        if(strtotime($card['END']) < time() || !$card['END'])
            $i++;
    }

    if(count($arResult['COURSE']['CARDS']['VIEW']) == $i)
        $hasHidden = true;
}else{
    $hasHidden = true;
}

if($hasHidden){
    $asset = \Bitrix\Main\Page\Asset::getInstance();
    $asset->addCss(SITE_TEMPLATE_PATH . '/css/course-notfound.css');
    $asset->addJs(SITE_TEMPLATE_PATH . '/js/course-notfound.js');

    $hideCards = true;
}

$APPLICATION->AddChainItem($arResult['COURSE']['NAME']);
?>
<?if (isset($arResult['COURSE']['PHOTOGALLERY']) && !empty($arResult['COURSE']['PHOTOGALLERY'])) {?>
    <div class="swiper course-main-slider mobile-title-image">
        <div class="swiper-wrapper">
            <? foreach ($arResult['COURSE']['PHOTOGALLERY'] as $img) {
                $image = \CFile::GetPath($img); ?>
                <div class="swiper-slide">
                    <img src="<?=$image?>" alt="gallery item">
                </div>
            <? } ?>
        </div>
        <!-- If we need pagination -->
        <div class="swiper-pagination swiper-pagination-course-slider"></div>
    </div>
<?} else if ($arResult['COURSE']['PICTURE']){?>
    <div class="mobile-title-image" style="background-image: url('<?= $arResult['COURSE']['PICTURE'] ?>');"></div>
<?php }?>
<div class="course-info-outer separate-block">
    <!--<div class="course-info event-near">-->
    <div class="course-info ">
        <div class="display-622 course-label-outer"><span class="white-label">Курс:</span></div>
        <h1><?= $arResult['COURSE']['NAME']; ?></h1>
        <?if($arResult['COURSE']['IS_PLACE'] == 'Y'){
            ?><div class="course--place">Необходимо уточнить наличие мест</div><?
        }?>
        <?if(!empty($arResult['COURSE']['ABOUT'])){?>
        <div class="key-value">
            <?foreach ($arResult['COURSE']['ABOUT'] as $value){
                ?><div>
                    <div><?=$value['TITLE']?>:</div>
                    <div><?=$value['TXT']?></div>
                </div><?
            }?>
        </div>
        <?}?>
        <div class="buttons-block">
            <?if(!empty($arResult['COURSE']['MTS_LINK'])) {
                ?><a class="rounded-button white-button" href="<?=$arResult['COURSE']['MTS_LINK']?>" target="_blank">Ссылка на МТС-линк</a><?
            }else{?>
                <?/*?><a class="rounded-button white-button course-order-button" course-id="<?= $arResult['COURSE']['ID']; ?>"
                   course-name="<?= $arResult['COURSE']['NAME']; ?>">Записаться</a><?*/?>
                <?if((float)$arResult['COURSE']['BASE_PRICE'] > 0 && $arResult['COURSE']['AVAILABLE']){?>
                    <a class="rounded-button white-button course-buy-button" course-id="<?= $arResult['COURSE']['ID']; ?>">Добавить в корзину</a>
                <?}?>
            <?}?>
            <a class="rounded-button transparent-button blinked-down-arrow-button smooth-button">Узнать больше о
                программе</a>
            <script>$(document).on('click', '.smooth-button', function (event) {
                    event.preventDefault();
                    $('html, body').animate({scrollTop: $(".smooth-anchor").offset().top - 20}, 0);
                });</script>
        </div>
    </div>
    <?php if ($arResult['COURSE']['LECTORS'][0]['LECTOR_IS_HIDE_VALUE'] == 'Y') : ?>
    <div class="course-contacts-outer archive">
        <?php else : ?>
        <div class="course-contacts-outer">
            <?php endif; ?>
            <?if (isset($arResult['COURSE']['PHOTOGALLERY']) && !empty($arResult['COURSE']['PHOTOGALLERY'])) {?>
                <div class="swiper course-main-slider">
                    <div class="swiper-wrapper">
                        <? foreach ($arResult['COURSE']['PHOTOGALLERY'] as $img) {
                            $image = \CFile::GetPath($img); ?>
                            <div class="swiper-slide">
                                <img src="<?=$image?>" alt="gallery item">
                            </div>
                        <? } ?>
                    </div>
                    <!-- If we need pagination -->
                    <div class="swiper-pagination swiper-pagination-course-slider"></div>
                </div>
            <?} else if ($arResult['COURSE']['PICTURE']){?>
                <div class="course-image" style="background-image: url('<?= $arResult['COURSE']['PICTURE'] ?>');"></div>
            <?}?>
            <div class="course-contacts">
                <?= $arResult['COURSE']['CONTACTS']; ?>
            </div>
        </div>
        <?php
        if ($hideCards): ?>
            <div class="no-data-form">
                <div>
                    <h3>Все даты для записи заняты</h3>
                    <div>Вы можете оставить свой номер телефона, и мы свяжемся с вами, когда откроется регистрация</div>
                </div>
                <div class="form form--1">
                    <div class="white-wide-input-header">Имя</div>
                    <input placeholder="Имя" class="white-wide-input name"/>
                    <div class="white-wide-input-header">Телефон</div>
                    <input placeholder="+7" class="white-wide-input phone js--phone"/>
                    <button class="transition-gradient-hover-button send-button"><span>Записаться в лист ожидания</span>
                    </button>
                    <div class="white-wide-input-notice">Нажимая на кнопку «Записаться в лист ожидания», вы
                        подтверждаете
                        свое
                        согласие на обработку персональных данных
                    </div>
                </div>
                <div class="success">
                    <div></div>
                    <div>
                        <div class="green-ok"></div>
                        <div class="title">Вы записаны в лист ожидания</div>
                        <div>Спасибо, что проявили интерес! Мы уведомим вас, как только появится возможность
                            зарегистрироваться
                            на курс
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="course-details-outer">
                <?php foreach ($arResult['COURSE']['CARDS']['VIEW'] as $card):
                    if(!$card['DATE'])
                        continue;
                    ?>
                    <div class="course-details">
                        <div class="course-date">
                            <div class="course-day"><?= $card['DAY'] ?><?= !empty($card['DATE_END']) ? '-' . $card['DATE_END'] : '' ?></div>
                            <div class="course-month">
                                <?= $card['MONTH']; ?>
                                <span class="disc-symbol"></span>
                                <span class="week-day"><?= $card['WEEK_DAY']; ?></span>
                            </div>
                        </div>
                        <div class="course-location-and-time">
                            <div class="course-location">
                                <div class="course-city"><?= $card['CITY']; ?></div>
                                <div class="course-address"><?= $card['ADDRESS']; ?>
                                </div>
                            </div>
                            <div class="course-time"><?= $card['TIME_START']; ?> - <?= $card['TIME_END']; ?></div>
                        </div>
                        <div class="course-labels">
                            <?php if ($card['SPECIAL_COURSE'] || $card['COURSE_INNOBASIC'] || $card['COURSE_INNOPRO'] || $card['COURSE_INNOONLINE'] || $card['COURSE_FOR_ALL_LEVELS']): ?>
                                <span class="rounded-label green-gradient-label tooltip-container innoeducation-label">
                                    <?
                                    if($card['SPECIAL_COURSE']){
                                        ?>INNOEDUCATION<div>обучение</div><span class="tooltip-item tooltip-blue">Возможность бесплатного участия для клиентов компании, индивидуальные скидки</span><?
                                    }else if($card['COURSE_INNOBASIC']){
                                        ?>INNOBASIC<div>базовый уровень</div><span class="tooltip-item tooltip-blue">Возможность бесплатного участия для клиентов компании, индивидуальные скидки</span><?
                                    }else if($card['COURSE_INNOPRO']){
                                        ?>INNOPRO<div>для продвинутых</div><span class="tooltip-item tooltip-blue">Возможность бесплатного участия для клиентов компании, индивидуальные скидки</span><?
                                    }else if($card['COURSE_INNOONLINE']){
                                        ?>INNO ONLINE<div>онлайн формат</div><span class="tooltip-item tooltip-blue">Возможность бесплатного участия для клиентов компании, индивидуальные скидки</span><?
                                    }else if($card['COURSE_FOR_ALL_LEVELS']){
                                        ?>FOR ALL LEVELS<div>для всех уровней</div><span class="tooltip-item tooltip-blue">Возможность бесплатного участия для клиентов компании, индивидуальные скидки</span><?
                                    }
                                    ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($card['IS_NOTIFICATION']): ?>
                                <span class="rounded-label green-label tooltip-container">&nbsp;i&nbsp;
                                    <span class="tooltip-item tooltip-gray">
                                        <?php foreach ($card['NOTIFICATION_TEXT'] as $notification): ?>
                                            <?= $notification ?><br/>
                                        <?php endforeach; ?>
                                    </span>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($card['ACTIONS'])): ?>
                                <?php foreach ($card['ACTIONS'] as $action): ?>
                                    <span class="rounded-label red-label tooltip-container"><?= $action ?></span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="course-amount-and-button">
                            <div class="course-amount-block tooltip-container">
                                <?php if ($card['PRICE'] == 0) : ?>
                                    <div class="course-amount">бесплатно</div>
                                <?php elseif ($card['ACTUAL_PRICE']): ?>
                                    <div class="course-amount course-pricet_with-actual"><?= \CurrencyFormat($card['PRICE'], 'RUB') ?></div>
                                    <div class="course-pricet_actual"><?= \CurrencyFormat($card['ACTUAL_PRICE'], 'RUB') ?></div>
                                    <?if ($card['ACTUAL_PRICE_DESCRIPTION']) { ?>
                                        <span class="tooltip-item tooltip-blue">Скидка действует в срок до <?= $card['ACTUAL_PRICE_DESCRIPTION'] ?> на ограниченное количество мест. Подробности по телефону и у менеджера</span>
                                    <? } ?>
                                <?php else: ?>
                                    <div class="course-amount"><?= \CurrencyFormat($card['PRICE'], 'RUB') ?></div>
                                <?php endif; ?>
                            </div>
                
                            <?if(!empty($arResult['COURSE']['MTS_LINK'])) {
                                ?><a
                                    class="rounded-button green-button"
                                    href="<?=$arResult['COURSE']['MTS_LINK']?>"
                                    course-id="<?= $card['ID'] ?>"
                                    course-name="<?= $arResult['COURSE']['NAME'] ?>"
                                    course-date-time="<?= $card['DATE'] ?>"
                                    course-display-date-time="<?= $card['DATE_VIEW'] ?> <?= $card['TIME_START']; ?> - <?= $card['TIME_END']; ?>">
                                    <span>Ссылка на мтс-линк</span>
                                </a><?
                            }else{?>
                                <?/*?><a
                                        class="rounded-button green-button course-order-button"
                                        course-id="<?= $card['ID'] ?>"
                                        course-name="<?= $arResult['COURSE']['NAME'] ?>"
                                        course-date-time="<?= $card['DATE'] ?>"
                                        course-display-date-time="<?= $card['DATE_VIEW'] ?> <?= $card['TIME_START']; ?> - <?= $card['TIME_END']; ?>">
                                    <span>Записаться</span>
                                </a><?*/?>
                                <?if((float)$arResult['COURSE']['BASE_PRICE'] > 0 && $arResult['COURSE']['AVAILABLE']){?>
                                    <a class="rounded-button green-button course-buy-button" course-id="<?= $arResult['COURSE']['ID']; ?>">
                                        <span>Добавить в корзину</span>
                                    </a>
                                <?}?>
                            <?}?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (!empty($arResult['COURSE']['CARDS']['HIDDEN'])): ?>
                    <div class="hidden-rows">
                        <?php foreach ($arResult['COURSE']['CARDS']['HIDDEN'] as $card): ?>
                            <div class="course-details">
                                <div class="course-date">
                                    <div class="course-day"><?= $card['DAY'] ?><?= !empty($card['DATE_END']) ? '-' . $card['DATE_END'] : '' ?></div>
                                    <div class="course-month">
                                        <?= $card['MONTH']; ?>
                                        <span class="disc-symbol"></span>
                                        <span class="week-day"><?= $card['WEEK_DAY']; ?></span>
                                    </div>
                                </div>
                                <div class="course-location-and-time">
                                    <div class="course-location">
                                        <div class="course-city"><?= $card['CITY']; ?></div>
                                        <div class="course-address"><?= $card['ADDRESS']; ?>
                                        </div>
                                    </div>
                                    <div class="course-time"><?= $card['TIME_START']; ?>
                                        - <?= $card['TIME_END']; ?></div>
                                </div>
                                <div class="course-labels">
                                    <?php if ($card['SPECIAL_COURSE']): ?>
                                        <span class="rounded-label green-gradient-label tooltip-container innoeducation-label">
                            INNOEDUCATION<span class="tooltip-item tooltip-blue">Возможность бесплатного участия для клиентов компании, индивидуальные скидки</span>
                        </span>
                                    <?php endif; ?>
                                    <?php if ($card['IS_NOTIFICATION']): ?>
                                        <span class="rounded-label green-label tooltip-container">&nbsp;i&nbsp;
                            <span class="tooltip-item tooltip-gray">
                                <?php foreach ($card['NOTIFICATION_TEXT'] as $notification): ?>
                                    <?= $notification ?><br/>
                                <?php endforeach; ?>
                            </span>
                        </span>
                                    <?php endif; ?>
                                    <?php if (!empty($card['ACTIONS'])): ?>
                                        <?php foreach ($card['ACTIONS'] as $action): ?>
                                            <span class="rounded-label red-label tooltip-container"><?= $action ?></span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="course-amount-and-button">
                                    <div class="course-amount"><?= $card['PRICE'] ?> ₽</div>
                                    <a
                                            class="rounded-button green-button course-order-button"
                                            course-id="<?= $card['ID'] ?>"
                                            course-name="<?= $arResult['COURSE']['NAME'] ?>"
                                            course-date-time="<?= $card['DATE'] ?>"
                                            course-display-date-time="<?= $card['DATE_VIEW'] ?> <?= $card['TIME_START']; ?> - <?= $card['TIME_END']; ?>">
                                        <span>Записаться</span>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a class="low-rounded-button transparent-green-button show-more-button show-all-dates-button">Показать
                        еще</a>
                <?php endif; ?>
                <script>
                    $('.show-all-dates-button').click(function () {
                        $('.course-details-outer .hidden-rows').addClass("unhidden-rows");
                        $(this).remove();
                    });
                </script>
            </div>
        <?php endif; ?>
    </div>

    <?if(!empty($arResult['COURSE']['LECTORS'])){?>
        <div class="course-author-outer separate-block">
            <h2 class="course-header">Учись у лучших</h2>
            <?php foreach ($arResult['COURSE']['LECTORS'] as $lector): ?>
                <div>
                    <?= $lector['LECTOR_LABELS_IN_COURSE_ON_TITLE_VALUE']['TEXT'] ?>
                </div>

                <div class="course-author-info">
                    <div class="course-author-description-outer">
                        <div class="lector-label">лектор</div>
                        <h3><?= $lector['NAME'] ?></h3>
                        <div class="course-author-labels">
                            <?= $lector['LECTOR_LABELS_IN_COURSE_ON_CARD_VALUE']['TEXT'] ?>
                        </div>
                        <div class="course-author-description">
                            <?= $lector['PREVIEW_TEXT'] ?>
                        </div>
                        <?php if ($lector['LECTOR_IS_HIDE_VALUE'] != 'Y'): ?>
                            <a class="rounded-button green-button book-button"
                               href="<?= $lector['DETAIL_PAGE_URL'] ?>"><span>Подробнее</span></a>
                        <?php endif; ?>
                    </div>
                    <div class="course-author-photo"
                         style="background-image: url('<?= $lector['PREVIEW_PICTURE']['SRC'] ?>');">
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    <?}?>

    <div class="separate-block course-description-block">
        <h2 class="smooth-anchor course-header"><?= $arResult['COURSE']['PROGRAM_TITLE'] ?></h2>
        <div class="course-description-labels separate-sub-block">
            <?= $arResult['COURSE']['PROGRAM_SUBTITLE'] ?>
        </div>
        <?php if (!empty($arResult['COURSE']['PROGRAM_BLOCK_CONTENT_1'])): ?>
            <div class="course-description-outer separate-sub-block">
                <?= $arResult['COURSE']['PROGRAM_BLOCK_CONTENT_1'] ?>
                <?if(!empty($arResult['COURSE']['PR_CONTENT'])){?>
                    <div class="detailer-slider theory-slider">
                        <div class="content-back"></div>
                        <?
                        $i = 1;
                        foreach ($arResult['COURSE']['PR_CONTENT'] as $value){
                            ?><div class="detailer-slide <?=$i == 7 ? 'active' : ''?>">
                                <div class="detailer-slide-title">
                                    <div class="part-num">часть <?=$i?></div>
                                    <div class="part-title"><?=$value['TITLE']?></div>
                                    <div class="collapse-icon"></div>
                                </div>
                                <div class="detailer-slide-content"><?=$value['TXT']?></div>
                            </div><?
                            $i++;
                        }?>
                    </div>
                <?}?>
                <script>
                    $(document).ready(function () {
                        const theorySlider = new DetailerSlider('.theory-slider');
                    });
                </script>

            </div>
        <?php endif; ?>

        <?php if (!empty($arResult['COURSE']['HTML_BANNER'])): ?>
            <div class="courses-banner-outer separate-sub-block">
                <?= $arResult['COURSE']['HTML_BANNER'] ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($arResult['COURSE']['PROGRAM_BLOCK_CONTENT_2'])): ?>
            <div class="course-practical-outer separate-sub-block">
                <?= $arResult['COURSE']['PROGRAM_BLOCK_CONTENT_2'] ?>
                <?if(!empty($arResult['COURSE']['PR_CONTENT_2'])){?>
                    <div class="detailer-slider practical-slider">
                        <div class="content-back"></div>
                        <?
                        $i = 1;
                        foreach ($arResult['COURSE']['PR_CONTENT_2'] as $value){
                            ?><div class="detailer-slide <?=$i == 7 ? 'active' : ''?>">
                                <div class="detailer-slide-title">
                                    <div class="part-num">часть <?=$i?></div>
                                    <div class="part-title"><?=$value['TITLE']?></div>
                                    <div class="collapse-icon"></div>
                                </div>
                                <div class="detailer-slide-content tooth-slide tooth-slide-<?=$i?>"><?=$value['TXT']?></div>
                            </div><?
                            $i++;
                        }?>
                    </div>
                    <script>
                        $( document ).ready(function() {
                            const theorySlider = new DetailerSlider('.practical-slider');
                        });
                    </script>
                <?}?>
            </div>
        <?php endif; ?>

        <?php if (!empty($arResult['COURSE']['PROGRAM_BLOCK_CONTENT_3'])): ?>
            <div class="courses-device-outer">
                <?= $arResult['COURSE']['PROGRAM_BLOCK_CONTENT_3'] ?>
            </div>
        <?php endif; ?>

    </div>

    <?if(!empty($arResult['COURSE']['CERTIFICATE_DESCRIPTION'])){?>
        <div class="separate-block">
            <div class="certificate-block">
                <div class="certificate-image">
                    <?php foreach ($arResult['COURSE']['CERTIFICATE_FILES'] as $certificateFile): ?>
                            <img src="<?= \CFile::GetPath($certificateFile); ?>"/>
                    <?php endforeach; ?>
                </div>
                <div class="certificate-description">
                    <?= $arResult['COURSE']['CERTIFICATE_DESCRIPTION']; ?>
                    <div class="certificate-button">
                        <a class="half-rounded-button white-button certificate-button course-order-button"
                           course-id="<?= $arResult['COURSE']['ID']; ?>" course-name="<?= $arResult['COURSE']['NAME']; ?>">Пройти
                            курс и получить
                            сертификат</a>
                    </div>
                </div>
            </div>
        </div>
    <?}?>
    <?if (isset($arResult['OTHER_COURSES']) && !empty($arResult['OTHER_COURSES'])) { ?>
        <div class="courses-results detail swiper separate-block" style='display:block;'>
            <h2 class="course-header">Другие курсы</h2>
            <div class="results swiper-wrapper" style="flex-wrap: unset; width: 100%; gap:unset">
                <?foreach($arResult['OTHER_COURSES'] as $course) { 
                    $lector = $course['LECTORS'][0]?>
                    <div class="course-item swiper-slide">
                        <div class="image">
                            <img src="<?= \CFile::GetPath($course['COURSE_IMAGE']);?>">
                            <div>
                                <div class="labels">
                                    <?if($course['SPECIAL_COURSE']){
                                        ?>
                                        <div class="label ">INNOEDUCATION<div>обучение</div></div><?
                                    }else if($course['COURSE_INNOBASIC']){
                                        ?>
                                        <div class="label ">INNOBASIC<div>базовый уровень</div></div><?
                                    }else if($course['COURSE_INNOPRO']){
                                        ?>
                                        <div class="label ">INNOPRO<div>для продвинутых</div></div><?
                                    }else if($course['COURSE_INNOONLINE']){
                                        ?>
                                        <div class="label ">INNO ONLINE<div>онлайн формат</div></div><?
                                    }else if($course['COURSE_FOR_ALL_LEVELS']){
                                        ?>
                                        <div class="label ">FOR ALL LEVELS<div>для всех уровней</div></div><?
                                    }?>
                                    
                                </div>
                                <a class="title" href="<?= $course['DETAIL_PAGE_URL'] ?>"><?= $course['NAME'] ?></a>
                            </div>
                        </div>
                        <div class="description">
                            <a class="title-description" href="<?= $course['DETAIL_PAGE_URL'] ?>"><?= $course['NAME'] ?></a>
                            <div class="lector-image" style="background-image: url('<?= $lector['PREVIEW_PICTURE']['SRC'] ?>');"></div>
                            <a class="lector-info" href="<?= $lector['DETAIL_PAGE_URL'] ?>">
                                <div class="lector-title">лектор</div>
                                <div class="lector-name"><?= $lector['NAME'] ?></div>
                                <div class="lector-position"><?= $lector['LECTOR_POSITION_VALUE'] ?></div>
                            </a>
                            <div class="course-info">
                                <div class="date">
                                    <div>дата</div>
                                    <div><?= $course['DAY'] . " " . $course['MONTH'] ?></div>
                                </div>
                                <div class="time">
                                    <div>время</div>
                                    <div>с <?= $course['TIME_START'] ?> до <?= $course['TIME_END'] ?></div>
                                </div>
                                <div class="city">
                                    <div>город</div>
                                    <div><?= $course['CITY'] ?></div>
                                </div>
                                <div class="price">
                                    <div>цена</div>
                                    <div><?= CurrencyFormat($course['PRICE'], "RUB") ?></div>
                                </div>
                            </div>
                            <div class="buttons">
                                <?if((float)$course['BASE_PRICE'] > 0 && $course['AVAILABLE']){?>
                                    <a class="rounded-button green-button course-buy-button" course-id="<?= $arResult['COURSE']['ID']; ?>">
                                        <span>Добавить в корзину</span>
                                    </a>
                                <?}?>
                                <a class="rounded-button transparent-bordered-button cancel-button" href="<?= $course['DETAIL_PAGE_URL'] ?>">о курсе</a>
                            </div>
                        </div>
                    </div>
                <? } ?>
            </div>
        </div>
    <? } ?>
    <?/*php if (!empty($arResult['COURSE']['PHOTOGALLERY'])): ?>
        <div class="separate-block">
            <div class="gallery-header photo-gallery-header">
                <h2 class="course-header"></h2>
                <span class="paging-buttons"></span>
            </div>
            <div class="photo-gallery">
                <?php foreach ($arResult['COURSE']['PHOTOGALLERY'] as $photogalleryItem):
                    $img = \CFile::GetPath($photogalleryItem);
                    ?>
                    <div class="gallery-item"
                         style="background-image: url('<?= $img ?>');">
                        <a href="<?= $img ?>" rel="lightbox"></a></div>
                <?php endforeach; ?>
            </div>
            <script>
                $(document).ready(function () {
                    const photoGallery = new ContinuousGallery('.photo-gallery', '.photo-gallery-header .paging-buttons');
                });
            </script>
        </div>
    <?php endif;*/?>

    <div class="separate-block">
        <?php $APPLICATION->IncludeComponent("inno:eventv3.reviews-main", "", ['COURSE_ID' => $arResult['COURSE']['ID']]); ?>
    </div>

    <?php $APPLICATION->IncludeComponent("inno:eventv3.requetst.form", "", []); ?>

    <div class="pre-footer-buttons">
        <a class="low-rounded-button transparent-green-button" href="/education/">Все курсы</a>
        <a class="low-rounded-button transparent-green-button" href="/lecturers/">Все лекторы</a>
    </div>

    <?php if (!empty($arResult['COURSE']['SEO_TEXT'])): ?>
        <div class="seo-text">
            <?php echo $arResult['COURSE']['SEO_TEXT']; ?>
        </div>
    <?php endif; ?>


    <script>
        $(document).ready(function () {
            const courseOrderWindows = $('.course-order-button').courseOrderWindow();
        });
    </script>
</div>