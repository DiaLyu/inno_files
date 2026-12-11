<?php
    $arEvent = $arResult[0];
?>
<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item breadcrumb-item__white"><a href="/" class="">Главная</a></li>
        <li class="breadcrumb-item breadcrumb-item__white"><a href="/events/" class="">Мероприятия</a></li>
        <li class="breadcrumb-item breadcrumb-item__white"><?=$arEvent['NAME']?></li>
    </ol>
</nav>
<section class="capabilities">
    <div class="capabilities__column">
        <div class="capabilities__text">
            <div class="capabilities__title"><?=$arEvent['~PROPERTY_DETAIL_TOP_NAME_VALUE']['TEXT']?></div>
            <div class="capabilities__descr"><?=$arEvent['~PROPERTY_DETAIL_TOP_NAME_DESCR_VALUE']['TEXT']?></div>
            <div class="capabilities__date-block">
                <div class="capabilities__date"><?=$arEvent['PROPERTY_DETAIL_TOP_DATE_VALUE']?></div>
                <div class="capabilities__time"><?=$arEvent['PROPERTY_DETAIL_TOP_TIME_VALUE']?></div>
            </div>
            <div class="capabilities__geo"><?=$arEvent['~PROPERTY_DETAIL_TOP_PLACE_VALUE']['TEXT']?></div>

            <div class="events-details__buttons" data-bs-toggle="modal" data-bs-target="#modalRegistrationEvent">
                <a href="#" class="capabilities__button js-modalRegistrationEvent__open-button">Зарегистрироваться<span>* Количество мест ограничено</span></a>
            </div>
        </div>

    </div>
    <div class="capabilities__column capabilities__img"><img src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_TOP_IMAGE_VALUE'])?>" data-src="<?=MakeImage(CFile::GetPath($arEvent['PROPERTY_DETAIL_TOP_IMAGE_VALUE']),['w'=>400]);?>" alt="">
    </div>
    <?require_once ($_SERVER['DOCUMENT_ROOT']."/local/templates/inno-2025/modals/modalRegistrationEvent.php");?>
</section>
<section class="specialist-block">
    <div class="specialist-block__head">
        <div class="specialist-block__whois">спикер</div>
        <div class="specialist-block__name-block">
        </div>
        <div>
            <div class="specialist-block__name"><?=$arEvent['PROPERTY_DETAIL_SPEAKER_NAME_VALUE']?></div>
            <div class="specialist-block__function"><?=$arEvent['PROPERTY_DETAIL_SPEAKER_SPEC_VALUE']?></div>
        </div>
    </div>
    <div class="specialist-block__aqua-block">
        <div class="specialist-block__img">
            <img
                src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_SPEAKER_IMAGE_VALUE'])?>"
                data-src="<?=MakeImage(CFile::GetPath($arEvent['PROPERTY_DETAIL_SPEAKER_IMAGE_VALUE']),['w'=>400]);?>"
            alt="">
        </div>
        <div class="specialist-block__white-block">
            <div class="specialist-block__title"><?=$arEvent['PROPERTY_DETAIL_SPEAKER_LABEL_VALUE']?></div>
            <?=$arEvent['~PROPERTY_DETAIL_SPEAKER_TEXT_VALUE']['TEXT']?>
        </div>
    </div>
</section>
<?

if(
    !empty($arEvent['~PROPERTY_DETAIL_SPEAKER_TEXT_LEFT_VALUE']['TEXT'])
    ||
    !empty($arEvent['~PROPERTY_DETAIL_SPEAKER_TEXT_RIGHT_VALUE']['TEXT'])
):
?>
<section class="descr-meet">
    <div class="descr-meet__body">
        <?if(!empty($arEvent['~PROPERTY_DETAIL_SPEAKER_TEXT_LEFT_VALUE']['TEXT'])):?>
        <div class="descr-meet__descr-column">
            <div class="descr-meet__white-block">
                <?=$arEvent['~PROPERTY_DETAIL_SPEAKER_TEXT_LEFT_VALUE']['TEXT']?>
            </div>
        </div>
        <?endif;?>
        <?if(!empty($arEvent['~PROPERTY_DETAIL_SPEAKER_TEXT_RIGHT_VALUE']['TEXT'])):?>
        <div class="descr-meet__descr-column">
            <div class="descr-meet__white-block">
                <?=$arEvent['~PROPERTY_DETAIL_SPEAKER_TEXT_RIGHT_VALUE']['TEXT']?>
            </div>
        </div>
        <?endif;?>
    </div>
</section>
<?
endif;
?>

<?
if(
    !empty($arEvent['PROPERTY_DETAIL_SPEAKER2_NAME_VALUE'])
):
    ?>
    <section class="specialist-block">
        <div class="specialist-block__head">
            <div class="specialist-block__whois">спикер</div>
            <div class="specialist-block__name-block">
            </div>
            <div>
                <div class="specialist-block__name"><?=$arEvent['PROPERTY_DETAIL_SPEAKER2_NAME_VALUE']?></div>
                <div class="specialist-block__function"><?=$arEvent['PROPERTY_DETAIL_SPEAKER2_SPEC_VALUE']?></div>
            </div>
        </div>
        <div class="specialist-block__aqua-block">
            <div class="specialist-block__img">
                <img
                    src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_SPEAKER2_IMAGE_VALUE'])?>"
                    data-src="<?=MakeImage(CFile::GetPath($arEvent['PROPERTY_DETAIL_SPEAKER2_IMAGE_VALUE']),['w'=>400]);?>"
                     alt=""></div>
            <div class="specialist-block__white-block">
                <div class="specialist-block__title"><?=$arEvent['PROPERTY_DETAIL_SPEAKER2_LABEL_VALUE']?></div>
                <?=$arEvent['~PROPERTY_DETAIL_SPEAKER2_TEXT_VALUE']['TEXT']?>
            </div>
        </div>
    </section>
<?endif;?>
<?
if(
    !empty($arEvent['~PROPERTY_DETAIL_SPEAKER2_TEXT_LEFT_VALUE']['TEXT'])
    ||
    !empty($arEvent['~PROPERTY_DETAIL_SPEAKER2_TEXT_RIGHT_VALUE']['TEXT'])
):
    ?>
    <section class="descr-meet">
        <div class="descr-meet__body">
            <?if(!empty($arEvent['~PROPERTY_DETAIL_SPEAKER2_TEXT_LEFT_VALUE']['TEXT'])):?>
                <div class="descr-meet__descr-column">
                    <div class="descr-meet__white-block">
                        <?=$arEvent['~PROPERTY_DETAIL_SPEAKER2_TEXT_LEFT_VALUE']['TEXT']?>
                    </div>
                </div>
            <?endif;?>
            <?if(!empty($arEvent['~PROPERTY_DETAIL_SPEAKER2_TEXT_RIGHT_VALUE']['TEXT'])):?>
                <div class="descr-meet__descr-column">
                    <div class="descr-meet__white-block">
                        <?=$arEvent['~PROPERTY_DETAIL_SPEAKER2_TEXT_RIGHT_VALUE']['TEXT']?>
                    </div>
                </div>
            <?endif;?>
        </div>
    </section>
<?
endif;
?>

<?
if(empty($arEvent['PROPERTY_FLAG_HIDE_DESCRIPTION_PROGRAM_VALUE'])):?>

<section class="descr-meet">
    <div class="descr-meet__body">
        <div class="descr-meet__descr-column">
            <div class="descr-meet__title">описание мероприятия</div>
            <div class="descr-meet__white-block">
                <?=$arEvent['~PROPERTY_DETAIL_DESCRIPTION_VALUE']['TEXT']?>
            </div>
            <div class="descr-meet__title descr-meet__title-bottom">Программа мероприятия</div>
            <div class="descr-meet__white-block descr-meet__white-block-bottom">
                <?=$arEvent['~PROPERTY_DETAIL_PROGRAM_VALUE']['TEXT']?>
            </div>

        </div>
        <div class="descr-meet__img-column">
            <img
                src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_DESCRIPTION_IMG_VALUE'])?>"
                data-src="<?=MakeImage(CFile::GetPath($arEvent['PROPERTY_DETAIL_DESCRIPTION_IMG_VALUE']),['w'=>400]);?>"
                alt="">
        </div>
    </div>
</section>
<?
endif;
?>

<?
for($i = 1;$i <= 10;$i++){
if(
    !empty($arEvent['~PROPERTY_DETAIL_BLOCK'.$i.'_TEXT_VALUE']['TEXT'])
):?>
<section class="descr-meet">
    <div class="descr-meet__body">
        <div class="descr-meet__descr-column">
            <div class="descr-meet__title"><?=$arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_TITLE_VALUE']['TEXT']?$arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_TITLE_VALUE']['TEXT']:"&nbsp;"?></div>
            <div class="descr-meet__white-block">
                <?=$arEvent['~PROPERTY_DETAIL_BLOCK'.$i.'_TEXT_VALUE']['TEXT']?>
            </div>
        </div>
        <div class="descr-meet__img-column">
            <?if(!empty($arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_IMAGE_VALUE'])):?>
                <img
                    src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_IMAGE_VALUE'])?>"
                    data-src="<?=MakeImage(CFile::GetPath($arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_IMAGE_VALUE']),['w'=>400]);?>"
                        alt="">
            <?endif;?>
        </div>
    </div>
</section>
<?endif;
}
?>

<section class="events-detail-sign-up">
    <div class="events-detail-sign-up__title">Телефон для записи</div>
    <div class="events-detail-sign-up__main-block">
        <div class="events-detail-sign-up__phones">
            <?

            if(isset($arEvent['MULTIPLE_PROPERTIES']['REGISTER_PHONES']) && !is_null($arEvent['MULTIPLE_PROPERTIES']['REGISTER_PHONES'])
		&& count($arEvent['MULTIPLE_PROPERTIES']['REGISTER_PHONES'])>0 && !empty($arEvent['MULTIPLE_PROPERTIES']['REGISTER_PHONES'][0]['VALUE'])):
                foreach($arEvent['MULTIPLE_PROPERTIES']['REGISTER_PHONES'] as $arPhone):
            ?>
                    <div class="events-detail-sign-up__phone-1"><a href="tel:<?=$arPhone['VALUE']?>" class="link-underline link-underline__inverse"><?=$arPhone['VALUE']?>
                            <?=$arPhone['DESCRIPTION']?></a></div>
            <?
                endforeach;
            else:
            ?>
            <div class="events-detail-sign-up__phone-1"><a href="tel:+79295011152" class="link-underline link-underline__inverse">+7 (929) 501 11 52
                    (Александр)</a></div>
            <div class="events-detail-sign-up__phone-2"><a href="tel:+79250035564" class="link-underline link-underline__inverse">+7 (925) 003 55 64
                    (Кристина)</a></div>
            <?endif;?>
        </div>
        <div class="events-detail-sign-up__descr">Участие только по предварительной записи!
            <div>Количество мест ограничено!</div>
            Видеосъёмка запрещена!
        </div>
    </div>
</section>

<script>
    appCheckImageSrc();
</script>
