
<div class="events-tablet">
    <h2 class="events-tablet__title title">Ближайшее мероприятие</h2>

    <div class="swiper swiper-events2">
        <div class="swiper-wrapper">
            <?foreach($arResult as $arEvent):?>


            <div class="swiper-slide">

                <div class="events-tablet__inner">
                    <div class="events-tablet__row">
                        <div class="events-tablet__column">
                            <div class="events-tablet__wrapper-white"><?=$arEvent['~PROPERTY_DESKTOP_MAIN_NAME_VALUE']['TEXT']?>
                            </div>
                            <div class="events-tablet__name"><?=$arEvent['PROPERTY_DESKTOP_MAIN_DOCTOR_VALUE']?></div>
                            <div class="events-tablet__who"><?=$arEvent['~PROPERTY_DESKTOP_MAIN_DOCTOR_SPEC_VALUE']?></div>
                            <div class="events-tablet__where"><?=$arEvent['PROPERTY_DESKTOP_MAIN_DATE_VALUE']?></div>
                            <a href="/events/<?=$arEvent['CODE']?>/" class="events-tablet__btn">Узнать подробнее</a>
                        </div>
                    </div>
                    <div class="events-tablet__image _ibg">
                        <img src="<?=CFile::GetPath($arEvent['PREVIEW_PICTURE'])?>" alt="cover">
                    </div>
                </div>

            </div>
            <?endforeach;?>
        </div>
        <div class="swiper-pagination swiper-pagination-events2"></div>

    </div>


</div>
