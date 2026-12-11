<?php
if(count($arResult) > 0 || 1 ):
?>
<div class="cards <?= ($arParams['mode'] == 'archive' ? "cards--white-bg" : ""); ?> <?= ($arParams['flagHideHeader'] ? "cards--noTopPadding" : ""); ?>">
    <div class="container cards__container">
        <?php if (!$arParams['flagHideHeader']): ?>
        <div class="cards__nav">
            <a href="/events/" class="cards__nav-item <?=($arParams['mode'] == 'archive'?"cards__nav-item__grey link-underline":"")?>">Мероприятия Инно Имплант РУ</a>
            <a href="/events/archive/" class="cards__nav-item <?= ($arParams['mode'] == 'archive' ? "cards__nav-item__grey link-underline" : ""); ?>">Архив мероприятий</a>
        </div>
        <?php endif; ?>
        <?php if(!empty($arParams['addHeaderLabel'])): ?>
            <h1 class="cards__addHeaderLabel"><?= $arParams['addHeaderLabel']; ?></h1>
        <?php endif;?>

        <?php foreach($arResult as $key =>$arEvent): ?>
        <div class="cards__item item">
            <div class="item__white-block">
                <div class="item__column">
                    <div class="item__image"><img src="<?= CFile::GetPath($arEvent['PROPERTY_DESKTOP_LIST_IMAGE_VALUE']); ?>" data-src="<?= MakeImage(CFile::GetPath($arEvent['PROPERTY_DESKTOP_LIST_IMAGE_VALUE']), ['w'=>550]); ?>" alt=""></div>
                    <div class="item__mentor">
                        <div class="item__mentor-name">
                            <?= $arEvent['PROPERTY_DESKTOP_LIST_DOCTOR_VALUE']; ?>
                        </div>
                        <div class="item__mentor-position"><?= $arEvent['PROPERTY_DESKTOP_LIST_DOCTOR_SPEC_VALUE']; ?></div>
                    </div>
                </div>
                <div class="item__column">
                    <div class="item__descr">
                        <div class="item__title"><?= $arEvent['PROPERTY_DESKTOP_LIST_NAME_VALUE']['TEXT']; ?></div>
                        <div class="item__date">
                            <div>Дата проведения</div> <?= $arEvent['PROPERTY_DESKTOP_LIST_DATE_VALUE']; ?>
                        </div>
                        <div class="item__geo">
                            <div>Город и место проведения</div> <?= $arEvent['PROPERTY_DESKTOP_LIST_PLACE_VALUE']; ?>
                        </div>
                        <div class="item__price">
                            <div>Стоимость участия</div> <?= $arEvent['PROPERTY_DESKTOP_LIST_PRICE_VALUE']; ?>
                        </div>
                        <?php if ($arEvent['PROPERTY_ARCHIVE_FLAG_NO_DETAIL_VALUE'] != 'Y'): ?>
                            <a href="/events/<?= $arParams['template']['url']; ?><?= $arEvent['CODE']; ?>/<?= $arEvent['ACTIVE']=='N' ? '?test' : ''; ?>" class="item__more">Узнать подробнее</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="item__column-city">
                <div class="item__city <?= ($arParams['mode'] == 'archive' ? "item__city__grey" : ""); ?>"><?= $arEvent['PROPERTY_DESKTOP_LIST_CITY_VALUE']; ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
<script>
    appCheckImageSrc();
</script>
