<?php use Bitrix\Main\Type\DateTime;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @global CMain $APPLICATION
 * @var array $arResult
 */

$APPLICATION->AddChainItem($arResult['LECTOR']['NAME']);
?>

<div class="lector-banner">
    <div class="lector-photo"
         style="background-image: url('<?= $arResult['LECTOR']['PREVIEW_PICTURE']['SRC'] ?>');"></div>
    <div class="lector-info">
        <div>лектор</div>
        <h1 class="name"><?= $arResult['LECTOR']['NAME'] ?></h1>
        <div class="labels">
            <?= $arResult['LECTOR']['LECTOR_LABELS_VALUE']['TEXT'] ?>
        </div>
        <div class="key-value-outer">
            <?= $arResult['LECTOR']['LECTOR_ABOUT_VALUE']['TEXT'] ?>
        </div>
    </div>
</div>

<div class="lector-dates">
    <?php foreach ($arResult['CARDS']['VIEW'] as $card):?>
        <div class="date-row">
            <div class="date-and-labels">
                <div class="course-date">
                    <div class="course-day"><?= $card['DAY'] ?><?= !empty($card['DATE_END']) ? '-' . $card['DATE_END'] : '' ?></div>
                    <div class="course-month"><?= $card['MONTH'] ?> <span class="disc-symbol"></span><span
                                class="week-day"><?= $card['WEEK_DAY'] ?></span></div>
                </div>
                <div class="course-address desktop_hide">
                    <div><?= $card['CITY'] ?></div>
                    <div class="address"><?= $card['ADDRESS'] ?></div>
                    <div class="time"><?= $card['TIME_START']; ?> - <?= $card['TIME_END']; ?></div>
                </div>
                <div class="course-labels mobile_hide">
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
                        <span class="rounded-label green-label tooltip-container">&nbsp;i&nbsp;<span
                                    class="tooltip-item tooltip-gray">
                                <?php foreach ($card['NOTIFICATION_TEXT'] as $notification): ?>
                                    <?= $notification ?><br/>
                                <?php endforeach; ?></span></span>
                    <?php endif; ?>
                    <?php if (!empty($card['ACTIONS'])): ?>
                        <?php foreach ($card['ACTIONS'] as $action): ?>
                            <span class="rounded-label red-label tooltip-container"><?= $action ?></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="title-and-address">
                <div class="course-title"><a href="<?= $card['DETAIL_PAGE_URL'] ?>"><?= $card['NAME'] ?></a></div>
                <div class="course-address mobile_hide">
                    <div><?= $card['CITY'] ?></div>
                    <div class="address"><?= $card['ADDRESS'] ?></div>
                    <div class="time"><?= $card['TIME_START']; ?> - <?= $card['TIME_END']; ?></div>
                </div>
            </div>
            <div class="price-and-button">
                <div class="course-amount-block tooltip-container">
                    <?php if ($card['PRICE'] == 0) : ?>
                        <div class="course-price">по запросу</div>
                    <?php elseif ($card['ACTUAL_PRICE'] && $card['ACTUAL_PRICE'] !== 0): ?>
                        <div class="course-pricet course-pricet_with-actual"><?= $card['PRICE'] ?> ₽</div>
                        <div class="course-pricet_actual"><?= $card['ACTUAL_PRICE'] ?> ₽</div>
                        <?if ($card['ACTUAL_PRICE_DESCRIPTION']) { ?>
                            <span class="tooltip-item tooltip-blue">Скидка действует в срок до <?= $card['ACTUAL_PRICE_DESCRIPTION'] ?> на ограниченное количество мест. Подробности по телефону и у менеджера</span>
                        <? } ?>
                    <?php else: ?>
                        <div class="course-pricet"><?= $card['PRICE'] ?> ₽</div>
                    <?php endif; ?>
                </div>
                <div class="course-labels desktop_hide">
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
                        <span class="rounded-label green-label tooltip-container">&nbsp;i&nbsp;<span
                                    class="tooltip-item tooltip-gray">
                                <?php foreach ($card['NOTIFICATION_TEXT'] as $notification): ?>
                                    <?= $notification ?><br/>
                                <?php endforeach; ?></span></span>
                    <?php endif; ?>
                    <?php if (!empty($card['ACTIONS'])): ?>
                        <?php foreach ($card['ACTIONS'] as $action): ?>
                            <span class="rounded-label red-label tooltip-container"><?= $action ?></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <a class="rounded-button green-button course-buy-button"
                    course-id="<?= $card['ID'] ?>"
                    course-name="<?= $card['NAME'] ?>"
                    course-date-time="<?= $card['DATE'] ?>"
                    course-display-date-time="<?= $card['DATE'] ?> <?= $card['TIME_START']; ?> - <?= $card['TIME_END']; ?>">
                    <span>Добавить в корзину</span>
                </a>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!empty($arResult['CARDS']['HIDDEN'])): ?>
        <div class="hidden-rows">
            <?php foreach ($arResult['CARDS']['HIDDEN'] as $card): ?>
                <div class="date-row">
                    <div class="date-and-labels">
                        <div class="course-date">
                            <div class="course-day"><?= $card['DAY'] ?></div>
                            <div class="course-month"><?= $card['MONTH'] ?> <span class="disc-symbol"></span><span
                                        class="week-day"><?= $card['WEEK_DAY'] ?></span></div>
                        </div>
                        <div class="course-labels">
                            <?php if ($card['SPECIAL_COURSE']): ?>
                                <span class="rounded-label green-gradient-label tooltip-container innoeducation-label">INNOEDUCATION<span
                                            class="tooltip-item tooltip-blue">Возможность бесплатного участия для клиентов компании, индивидуальные скидки</span></span>
                            <?php endif; ?>
                            <?php if ($card['IS_NOTIFICATION']): ?>
                                <span class="rounded-label green-label tooltip-container">&nbsp;i&nbsp;<span
                                            class="tooltip-item tooltip-gray">
                                <?php foreach ($card['NOTIFICATION_TEXT'] as $notification): ?>
                                    <?= $notification ?><br/>
                                <?php endforeach; ?></span></span>
                            <?php endif; ?>
                            <?php if (!empty($card['ACTIONS'])): ?>
                                <?php foreach ($card['ACTIONS'] as $action): ?>
                                    <span class="rounded-label red-label tooltip-container"><?= $action ?></span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="title-and-address">
                        <div class="course-title"><?= $card['NAME'] ?></div>
                        <div class="course-address">
                            <div><?= $card['CITY'] ?></div>
                            <div class="address"><?= $card['ADDRESS'] ?></div>
                            <div class="time"><?= $card['TIME_START']; ?> - <?= $card['TIME_END']; ?></div>
                        </div>
                    </div>
                    <div class="price-and-button">
                        <div class="course-amount-block">
                            <?if ($card['ACTUAL_PRICE']) { ?>
                                <div class="course-price course-pricet_with-actual"><?= $card['PRICE'] ?> ₽</div>
                                <div class="course-pricet_actual"><?= $card['ACTUAL_PRICE'] ?> ₽</div>
                            <?} else { ?>
                                <div class="course-price"><?= $card['PRICE'] ?> ₽</div>
                            <? } ?>
                        </div>
                        <a
                                class="rounded-button green-button course-order-button"
                                course-id="<?= $card['ID'] ?>"
                                course-name="<?= $card['NAME'] ?>"
                                course-date-time="<?= $card['DATE'] ?>"
                                course-display-date-time="<?= $card['DATE'] ?> <?= $card['TIME_START']; ?> - <?= $card['TIME_END']; ?>">
                            <span>Записаться</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a class="low-rounded-button transparent-green-button show-more-button show-all-dates-button">Показать еще</a>
    <?php endif; ?>
    <script>
        $('.show-all-dates-button').click(function () {
            $('.lector-dates .hidden-rows').addClass("unhidden-rows");
            $(this).css("display", "none");
        });
    </script>

</div>

<div class="biografy-outer">
    <div class="biografy">
        <h3>Биография</h3>
        <?= $arResult['LECTOR']['LECTOR_BIO_VALUE']['TEXT'] ?>
    </div>
</div>

<?php $APPLICATION->IncludeComponent("inno:eventv3.requetst.form", "", array()); ?>

<div class="pre-footer-buttons">
    <a class="low-rounded-button transparent-green-button" href="/education/">Все курсы</a>
    <a class="low-rounded-button transparent-green-button" href="/lecturers/">Все лекторы</a>
</div>


<script>
    $(document).ready(function () {
        const courseOrderWindows = $('.course-order-button').courseOrderWindow();
    });
</script>
