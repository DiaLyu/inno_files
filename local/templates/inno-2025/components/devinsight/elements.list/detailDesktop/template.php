<?php
    $arEvent = $arResult[0];
?>
<div class="events-details">
    <div class="events-details__header-block">
        <div class="container">
            <div class="events-details__row">
                <div class="events-details__descr">
                    <div class="events-details__title"><?=$arEvent['~PROPERTY_DETAIL_TOP_NAME_VALUE']['TEXT']?></div>
                    <div class="events-details__text"><?=$arEvent['~PROPERTY_DETAIL_TOP_NAME_DESCR_VALUE']['TEXT']?></div>
                    <div class="events-details__date"><?=$arEvent['PROPERTY_DETAIL_TOP_DATE_VALUE']?></div>
                    <div class="events-details__time"><?=$arEvent['PROPERTY_DETAIL_TOP_TIME_VALUE']?></div>
                    <div class="events-details__geo"><?=$arEvent['~PROPERTY_DETAIL_TOP_PLACE_VALUE']['TEXT']?></div>
                    <?=$arEvent['~PROPERTY_DETAIL_REG_BUTTONS_VALUE']['TEXT']?>
                </div>
                <div class="events-details__image"><img src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_TOP_IMAGE_VALUE'])?>" alt=""></div>
                <!-- <a href="#" class="events-details__registration">Зарегистрироваться</a>
                <a href="#" class="events-details__catalog">Смотреть каталог</a> -->

            </div>
        </div>
    </div>
    <div class="lead-block">
        <div class="container">
            <div class="lead-block__row">
                <div class="lead-block__image"><img src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_SPEAKER_IMAGE_VALUE'])?>" alt=""></div>
                <div class="lead-block__descr-block">
                    <div class="lead-block__whois">спикер</div>
                    <div class="lead-block__name details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_SPEAKER_NAME_VALUE']?></div>
                    <div class="lead-block__text details-text"><?=$arEvent['PROPERTY_DETAIL_SPEAKER_SPEC_VALUE']?></div>
                    <div class="lead-block__education details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_SPEAKER_LABEL_VALUE']?></div>
                    <ul class="details-text__education-list education-list">
                        <?=$arEvent['~PROPERTY_DETAIL_SPEAKER_TEXT_VALUE']['TEXT']?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?
    if(
            !empty($arEvent['PROPERTY_DETAIL_SPEAKER2_NAME_VALUE'])
    ):
        ?>
    <div class="lead-block">
        <div class="container">
            <div class="lead-block__row">
                <div class="lead-block__image"><img src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_SPEAKER2_IMAGE_VALUE'])?>" alt=""></div>
                <div class="lead-block__descr-block">
                    <div class="lead-block__whois">спикер</div>
                    <div class="lead-block__name details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_SPEAKER2_NAME_VALUE']?></div>
                    <div class="lead-block__text details-text"><?=$arEvent['PROPERTY_DETAIL_SPEAKER2_SPEC_VALUE']?></div>
                    <div class="lead-block__education details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_SPEAKER2_LABEL_VALUE']?></div>
                    <ul class="details-text__education-list education-list">
                        <?=$arEvent['~PROPERTY_DETAIL_SPEAKER2_TEXT_VALUE']['TEXT']?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?endif;?>

    <div class="events-details__event-descr event-descr-block">
        <div class="container">
            <div class="event-descr-block__row">
                <div class="event-descr-block__column">
                    <div class="event-descr-block__title details-title details-title_white">Описание
                        мероприятия</div>
                    <div class="event-descr-block__text details__text_white">
                        <p><?=$arEvent['~PROPERTY_DETAIL_DESCRIPTION_VALUE']['TEXT']?></p>

                    </div>
                </div>
                <div class="event-descr-block__column">
                    <div class="event-descr-block__title details-title details-title_white">Программа
                        мероприятия</div>
                    <?=$arEvent['~PROPERTY_DETAIL_PROGRAM_VALUE']['TEXT']?>
                    </div>
            </div>
        </div>
    </div>

    <?if(
        !empty($arEvent['~PROPERTY_DETAIL_BLOCK1_TEXT_VALUE']['TEXT'])
    ):?>
    <div class="module-block">
        <div class="container">
            <div class="module-block__row">

                <div class="module-block__descr-block">
                    <div class="module-block__title details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_BLOCK1_TITLE_VALUE']['TEXT']?></div>
                    <div class="module-block__text details-text">
                        <?=$arEvent['~PROPERTY_DETAIL_BLOCK1_TEXT_VALUE']['TEXT']?>
                    </div>
                </div>
                <div class="module-block__image">
                    <?if(!empty($arEvent['PROPERTY_DETAIL_BLOCK1_IMAGE_VALUE'])):?>
                    <img src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_BLOCK1_IMAGE_VALUE'])?>" alt="">
                    <?endif;?>
                </div>
            </div>
        </div>
    </div>
    <?endif;?>
    <?if(
    !empty($arEvent['~PROPERTY_DETAIL_BLOCK2_TEXT_VALUE']['TEXT'])
    ):?>
    <div class="module-block <?=empty($arEvent['~PROPERTY_DETAIL_BLOCK2_TITLE_VALUE']['TEXT'])?"module-block__no-title":""?>">
        <div class="container">
            <div class="module-block__row_reverse">

                <div class="module-block__descr-block">

                    <div class="module-block__title details-title details-title_blue"><?=$arEvent['~PROPERTY_DETAIL_BLOCK2_TITLE_VALUE']['TEXT']?></div>

                    <ul class="module-block__text details-text">
                        <?=$arEvent['~PROPERTY_DETAIL_BLOCK2_TEXT_VALUE']['TEXT']?>
                        </ul>
                </div>
                <div class="module-block__image">
                    <?if(!empty($arEvent['PROPERTY_DETAIL_BLOCK2_IMAGE_VALUE'])):?>
                        <img src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_BLOCK2_IMAGE_VALUE'])?>" alt="">
                    <?endif;?>
                </div>
            </div>
        </div>
    </div>
    <?endif;?>
    <?if(
        !empty($arEvent['~PROPERTY_DETAIL_BLOCK3_TEXT_VALUE']['TEXT'])
    ):?>
        <div class="module-block <?=empty($arEvent['~PROPERTY_DETAIL_BLOCK3_TITLE_VALUE']['TEXT'])?"module-block__no-title":""?>">
            <div class="container">
                <div class="module-block__row">

                    <div class="module-block__descr-block">
                        <div class="module-block__title details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_BLOCK3_TITLE_VALUE']['TEXT']?></div>
                        <div class="module-block__text details-text">
                            <?=$arEvent['~PROPERTY_DETAIL_BLOCK3_TEXT_VALUE']['TEXT']?>
                        </div>
                    </div>
                    <div class="module-block__image">
                        <?if(!empty($arEvent['PROPERTY_DETAIL_BLOCK3_IMAGE_VALUE'])):?>
                            <img src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_BLOCK3_IMAGE_VALUE'])?>" alt="">
                        <?endif;?>
                    </div>
                </div>
            </div>
        </div>
    <?endif;?>

    <?
    if(
        !empty($arEvent['~PROPERTY_DETAIL_BLUE_TITLE_VALUE']['TEXT'])
        || !empty($arEvent['~PROPERTY_DETAIL_BLUE_TEXT_VALUE']['TEXT'])
    ):
    ?>
    <div class="module-block__course-for">
        <div class="container">
            <div class="module-block__course-for__title details-title details-title_white"><?=$arEvent['~PROPERTY_DETAIL_BLUE_TITLE_VALUE']['TEXT']?></div>
            <ul class="module-block__course-for__list white-list">
                <?=$arEvent['~PROPERTY_DETAIL_BLUE_TEXT_VALUE']['TEXT']?>
            </ul>

        </div>
    </div>
    <?endif;?>


    <div class="events-details-footer">
        <div class="container">
            <div class="events-details-footer__tell-text">
                Телефон для записи
            </div>
            <a href="tel:+79295011152" class="events-details-footer__link link-underline">+7 (929) 501 11 52
                (Александр)</a>
            <a href="tel:+79250035564" class="events-details-footer__link link-underline">+7 (925) 003 55 64
                (Кристина)</a>
            <div class="events-details-footer__small-text">
                Участие только по предварительной записи! Количество мест ограничено!
            </div>
            <div class="events-details-footer__small-text">
                Видеосъёмка запрещена!
            </div>
        </div>
    </div>

</div>
