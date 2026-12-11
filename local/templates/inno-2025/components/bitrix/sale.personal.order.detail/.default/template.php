<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>


<? if (strlen($arResult["ERROR_MESSAGE"]) <= 0): ?>

    <?php

    if (isUserByDistributor()) {
        $basketItems = $arResult['BASKET']; // уже подготовили в result_modifier.php
    } else {
        $basketItems = DevInsightProduct::getBasketProductItems(['ORDERS' => [['BASKET_ITEMS' => $arResult['BASKET']]]]);
    }
    $orderProps = [];
    foreach ($arResult['ORDER_PROPS'] as $val) {
        $orderProps[$val['CODE']] = $val;
    }

    ?>

    <div class="orders-list">
        <div class="orders-list__order-item order-item">
            <div class="order-item__head">
                <div class="order-item__column mb-2">
                    <div class="order-item__text">Заказ №<?= $arResult['ID'] ?>
                        <? if ($arResult['PAYED'] == 'Y'): ?>
                            <img
                                class="order-item__status-icon" src="/inno-verstka-site/src/icons/order-done-icon.svg"
                                alt="">
                        <? endif; ?>
                    </div>

                    <div>
                        <span class="order-item__more-text">заказ создан:
                            <?= $arResult["DATE_INSERT"] ?>,
                            <? if ($arResult['PAYED'] == 'Y'): ?>
                                заказ оплачен
                            <? else: ?>
                                заказ не оплачен
                            <? endif; ?>
                        </span>
                    </div>
                </div>
                <div class="order-item__order-block-column">
                    <?
                    if ($arResult["CAN_REPAY"] == "Y") {
                        if ($arResult["PAY_SYSTEM"]["PSA_NEW_WINDOW"] == "Y") {
                            ?>
                            <a href="<?= $arResult["PAY_SYSTEM"]["PSA_ACTION_FILE"] ?>"
                               class="order-item__button order-item__button_active">Оплатить</a>
                            <?
                        }
                    }
                    ?>
                </div>
            </div>

            <div class="order-item__body">

                <div class="tracking__total">
                    <div class="tracking__total-row">
                        <div class="tracking__total-name">Текущий статус заказа</div>
                        <div class="tracking__total-divider"></div>
                        <div class="tracking__total-sum"><?= $arResult["STATUS"]["NAME"] ?></div>
                    </div>
                    <div class="tracking__total-row">
                        <div class="tracking__total-name">Дата статуса</div>
                        <div class="tracking__total-divider"></div>
                        <div class="tracking__total-sum"><?= $arResult["DATE_STATUS"] ?></div>
                    </div>
                    <div class="tracking__total-row">
                        <div class="tracking__total-name">Оплата</div>
                        <div class="tracking__total-divider"></div>
                        <div
                            class="tracking__total-sum tracking__total-sum-payment"><?= str_replace("Оплата картами", "", $arResult['PAY_SYSTEM']['NAME']) ?></div>
                    </div>
                    <div class="tracking__total-row">
                        <div class="tracking__total-name">Сумма заказа</div>
                        <div class="tracking__total-divider"></div>
                        <div
                            class="tracking__total-sum"><?= CCurrencyLang::CurrencyFormat(round($arResult['PRICE'], 2), 'RUB') ?></div>
                    </div>
                    <div class="tracking__total-row">
                        <div class="tracking__total-name">Доставка</div>
                        <div class="tracking__total-divider"></div>
                        <div class="tracking__total-sum"><?= $arResult['DELIVERY']['NAME'] . ' (' . $orderProps['DATE_DELIVERY']['VALUE'] . ')' ?></div>
                    </div>
                    <div class="tracking__total-row">
                        <div class="tracking__total-name">Стоимость доставки</div>
                        <div class="tracking__total-divider"></div>
                        <div
                            class="tracking__total-sum"><?= CCurrencyLang::CurrencyFormat(round($arResult['PRICE_DELIVERY'], 2), 'RUB') ?></div>
                    </div>
                    <div class="tracking__total-row">
                        <div class="tracking__total-name">НДС</div>
                        <div class="tracking__total-divider"></div>
                        <div
                            class="tracking__total-sum"><?= CCurrencyLang::CurrencyFormat(round($arResult['TAX_VALUE'], 2), 'RUB'); ?></div>
                    </div>
                </div>
                <div class="tracking__footer">
                    <!--Делаем отмену заказа не возможной, если заказ оплачен-->
                    <? if ($arResult['CAN_CANCEL'] && $arResult['PAYED'] == 'N'): ?>
                        <a href="<?= $arResult['URL_TO_CANCEL'] ?>"
                           class="order-item__confirm-btn tracking__footer-btn">Отменить заказ
                        </a>
                    <? endif; ?>
                    <div class="tracking__check-sum">
                        Итоговая сумма с НДС в рублях:
                        <div><?= CCurrencyLang::CurrencyFormat(round($arResult['PRICE'], 2), 'RUB') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="orders-list__order-item order-item">
            <div class="order-item__head">
                <div class="order-item__column">
                    <div class="order-item__text">Подробная информация о заказе №<?= $arResult['ID'] ?></div>
                </div>

            </div>

            <div class="order-item__body">
                <div class="d-none d-sm-none d-md-block p-5 pt-4 pb-1">
                    <div class="row ">
                        <div
                            class="col-sm-7 col-md-6 col-lg-5 offset-sm-0 offset-lg-2 order-item__head-title">
                            Наименование
                        </div>
                        <div class="col-md-2 offset-md-1 order-item__head-title text-center">Кол-во</div>
                        <div class="col-md-2 order-item__head-title">Стоимость</div>
                    </div>
                </div>

                <? foreach ($arResult['BASKET'] as $item):
                    $item['BASE_PRICE'] = $item['PRICE'] + $item['DISCOUNT_PRICE'];
                    if ($item['DISCOUNT_PRICE'] > 0 && $item['BASE_PRICE'] > 0) {
                        $discountPercent = round($item['DISCOUNT_PRICE'] / $item['BASE_PRICE'] * 100);
                        $discountString = "скидка " . $discountPercent . "%";
                    } else {
                        $discountString = '';
                    }
                    ?>
                    <div class="row order-item__item mt-3  p-3 p-md-5 pt-md-2 d-flex align-items-center">
                        <div class="col-md-2 col-4 d-sm-none d-md-none d-lg-block text-center">
                            <img src="<?= MakeImage($basketItems[$item['ID']]['PICTURE'], ['h' => 70]) ?>" alt="">
                        </div>
                        <div class="col-8 col-sm-7 col-lg-5 col-md-6 col-sm-12 order-item__name">
                            <a href="<?= $item['DETAIL_PAGE_URL'] ?>"><?= $item['NAME'] ?></a>
                            <span>Артикул: <?= $basketItems[$item['ID']]['ARTICLE'] ?></span>
                            <span><?= $discountString ?></span>
                        </div>
                        <div class="col-4 col-md-2 offset-md-1 col-sm-6 mt-3">
                            <div class="order-item__amount"><?= $item['QUANTITY'] ?>
                                <div
                                    class="d-inline d-md-none d-lg-inline">шт.
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-2 col-sm-6 mt-3">
                            <div class="order-item__price"><?= CCurrencyLang::CurrencyFormat(
                                    round($item['PRICE'] * $item['QUANTITY'], 2), $item['CURRENCY']) ?></div>
                        </div>
                    </div>
                    <div class="order-item__divider"></div>
                <? endforeach; ?>

                <? /*
                <div class="row">
                    <div
                            class="col-12 order-item__check-sum py-4 pe-5">
                        Итоговая
                        сумма
                        с НДС
                        в
                        рублях: <div><?=round($arResult['PRICE'],2)?>₽</div>
                    </div>
                </div>
                */ ?>

                <div class="requisites">
                    <div class="requisites__head">Получатель</div>
                    <div class="requisites__wrapper">
                        <? if (is_array($orderProps['FIO'])): ?>
                            <div class="row requisites__label">Ф.И.О</div>
                            <div class="row requisites__data-text"><?= $orderProps['FIO']['VALUE'] ?></div>
                        <? endif; ?>
                        <? if (is_array($orderProps['COMPANY'])): ?>
                            <div class="row requisites__label">Компания</div>
                            <div class="row requisites__data-text"><?= $orderProps['COMPANY']['VALUE'] ?></div>
                        <? endif; ?>
                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="requisites__label">Телефон</div>
                                <div class="requisites__data-text"><?= $orderProps['PHONE']['VALUE'] ?>
                                </div>

                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="requisites__label">E-Mail</div>
                                <div class="requisites__data-text"><?= $orderProps['EMAIL']['VALUE'] ?>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <? if (is_array($orderProps['INN'])): ?>
                                <div class="col-12 col-lg-6">
                                    <div class="requisites__label">ИНН</div>
                                    <div class="requisites__data-text"><?= $orderProps['INN']['VALUE'] ?>
                                    </div>
                                </div>
                            <? endif; ?>
                            <? if (is_array($orderProps['BIK'])): ?>
                                <div class="col-12 col-lg-6">
                                    <div class="requisites__label">БИК</div>
                                    <div class="requisites__data-text"><?= $orderProps['BIK']['VALUE'] ?>
                                    </div>
                                </div>
                            <? endif; ?>
                        </div>
                        <div class="row">
                            <? if (is_array($orderProps['RS'])): ?>
                                <div class="col-12 col-lg-6">
                                    <div class="requisites__label">Расчетный счет</div>
                                    <div class="requisites__data-text"><?= $orderProps['RS']['VALUE'] ?>
                                    </div>
                                </div>
                            <? endif; ?>
                            <? if (is_array($orderProps['KPP'])): ?>
                                <div class="col-12 col-lg-6">
                                    <div class="requisites__label">КПП</div>
                                    <div class="requisites__data-text"><?= $orderProps['KPP']['VALUE'] ?>
                                    </div>
                                </div>
                            <? endif; ?>
                        </div>
                    </div>
                    <div class="requisites__head">Данные для доставки</div>
                    <div class="requisites__wrapper">
                        <div class="row">
                            <div class="col-12 col-lg-9">
                                <div class="requisites__label">Адрес</div>
                                <? if (!empty($orderProps['STREET']['VALUE'])) : ?>
                                    <div class="requisites__data-text"><?= $orderProps['STREET']['VALUE'] ?></div>
                                <? else: ?>
                                    <div class="requisites__data-text"><?= $orderProps['ADDRESS']['VALUE'] ?></div>
                                <? endif; ?>
                            </div>
                            <div class="col-12 col-lg-3">
                                <div class="requisites__label">Офис / квартира</div>
                                <div class="requisites__data-text"><?= $orderProps['OFFICE']['VALUE'] ?>
                                </div>

                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="requisites__label">К какому числу доставить</div>
                                <div class="requisites__data-text"><?= $orderProps['DATE_DELIVERY']['VALUE'] ?>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="requisites__label">Временной интервал доставки</div>
                                <div class="requisites__data-text"><?= $orderProps['DELIVERY_INTERVAL']['VALUE'] ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="requisites__label">Комментарии к заказу</div>
                                <div
                                    class="requisites__data-text requisites__data-text_comment">
                                    <?= $arResult['USER_DESCRIPTION'] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="<?= $arResult['URL_TO_LIST'] ?>" class="col-md-6 order-item__confirm-btn requisites__return-btn">Вернуться
            к списку
            заказов</a>


    </div>

<? else: ?>
    <?= ShowError($arResult["ERROR_MESSAGE"]); ?>
<? endif; ?>
