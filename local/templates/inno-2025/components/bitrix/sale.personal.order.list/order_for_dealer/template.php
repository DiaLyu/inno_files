<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
$arFilter = Array("USER_ID" => $USER->GetID());
$db_sales = CSaleOrder::GetList(array(), $arFilter);
?>
<?if($ar_sales = $db_sales->Fetch()):?>

	<?if(count($arResult["ORDERS"])){?>

        <?php
        $basketItems = DevInsightProduct::getBasketProductItems($arResult);

        ?>

        <div class="orders-list">

		<?foreach($arResult["ORDERS"] as $val){
            $orderProps = DevInsightOrder::getProperties($val['ORDER']['ID']);

            ?>
            <div class="orders-list__order-item order-item">


                <div class="order-item__head">
                    <div class="order-item__column">
                        <div class="order-item__text">Заказ №<?=$val["ORDER"]["ACCOUNT_NUMBER"]?> от <?=$val["ORDER"]["DATE_INSERT_FORMATED"]?>
                            <?if ($val["ORDER"]["PAYED"] == "Y"):?>
                                <img
                                        class="order-item__status-icon" src="/inno-verstka-site/src/icons/order-done-icon.svg"
                                        alt="Заказ оплачен" title="Заказ оплачен">
                            <?endif;?>
                        </div>

                        <div>
                            <a href="<?=$val["ORDER"]["URL_TO_DETAIL"]?>" class="order-item__more-text link-underline">подробнее</a>
                            <a href="<?=$val["ORDER"]["URL_TO_COPY"]?>"
                               class="order-item__repeat-order-text link-underline">повторить</a>
                            <span class="order-item__status-text">Статус: <?=$arResult["INFO"]["STATUS"][$val["ORDER"]["STATUS_ID"]]["NAME"]?></span>
                        </div>
                    </div>
                    <div class="order-item__order-block-column">
                        <span class="order-item__button">
                            <?if($val['ORDER']['PAYED'] == 'Y'):?>
                                Заказ оплачен
                            <?else:?>
                                Заказ не оплачен
                            <?endif;?>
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

                    <div class="order-item__items-list order-item__items-list__more">
                    <?
                    $i = 0;
                    foreach($val['BASKET_ITEMS'] as $item):
                        $i++;
                        if($i == 6):?>
                            <a class="order-item__show-more-button js-order-item__show-more-button" href="#">Показать все позиции</a>
                        <?endif; ?>
                        <div class="row order-item__item mt-3  p-3 p-md-5 pt-md-2 d-flex align-items-center">
                            <div class="col-md-2 col-4 d-sm-none d-md-none d-lg-block text-center">
                                <img src="<?=MakeImage($basketItems[$item['ID']]['PICTURE'],['h'=>120,'w'=>120])?>" alt="">
                            </div>
                            <div class="col-8 col-sm-7 col-lg-5 col-md-6 col-sm-12 order-item__name">
                                <a href="<?=$item['DETAIL_PAGE_URL']?>"><?=$item['NAME']?></a>
                                <span><?=$basketItems[$item['ID']]['ARTICLE']?></span>
                            </div>
                            <div class="col-4 col-md-2 offset-md-1 col-sm-6 mt-3">
                                <div class="order-item__amount"><?=$item['QUANTITY']?> <div
                                            class="d-inline d-md-none d-lg-inline">шт.
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-2 col-sm-6 mt-3">
                                <div class="order-item__price"><?=CCurrencyLang::CurrencyFormat(
                                        round($item['PRICE']*$item['QUANTITY'],2),$item['CURRENCY'])?></div>
                            </div>
                        </div>
                        <div class="order-item__divider"></div>
                    <?endforeach;?>

                    <div class="row">
                        <div class="col-5 order-item__pay">
                            <?if ($val["ORDER"]["PAYED"] != "Y" && $val["ORDER"]["PAY_SYSTEM_ID"] == "21"):?>
                                <a class="order-item__pay-btn btn-hover" href="<?=$val["ORDER"]["URL_TO_DETAIL"]?>#pay">Оплатить</a>
                            <?endif;?>
                        </div>
                        <div class="col-7 order-item__check-sum py-4 pe-5">
                            Итоговая
                            сумма
                            с НДС
                            в
                            рублях: <div><?=CCurrencyLang::CurrencyFormat(round($val['ORDER']['PRICE'],2),'RUB')?></div>
                        </div>
                    </div>

                </div>


                <div class="order-item__divider"></div>
                <div class="order-item__recipient">
                    <div class="row d-md-flex align-items-center p-5">
                        <div class="col-1 col-md-2 order-item__image order-item__personal-icon text-center">
                            <img src="/inno-verstka-site/src/icons/personal-icon.svg" alt="">
                        </div>
                        <div
                                class="col-9 offset-1 col-md-5 offset-md-0 order-item__name order-item__recipient-name">
                            <div>Получатель:</div>
                            <div><?=$orderProps['STREET']?>, <?=$orderProps['OFFICE']?></div>
                            <div><?=$orderProps['FIO'] ?? ($orderProps['CONTACT_PERSON'] ?? '')?></div>
                            <div>Тел: <a href="tel:<?=$orderProps['PHONE']?>"><?=$orderProps['PHONE']?></a></div>

                            <div><a href="tel:<?=$orderProps['PHONE']?>"><?=$orderProps['PHONE']?></a></div>
                        </div>

                        <div class="col-12 col-md-4 mt-3 offset-md-1 ">
                            <?if($val["ORDER"]["CANCELED"] != "Y" && ($val["ORDER"]["PAYED"] != "Y")):?>
                            <a data-id='<?=$val["ORDER"]["ID"]?>'
                               data-do="<?if($arResult["INFO"]["STATUS"][$val["ORDER"]["STATUS_ID"]]["ID"] == "M"):?>pay<?else:?>accept<?endif;?>" href="#" class="mb-3 order-item__confirm-btn btn-hover click js-success"><?if($arResult["INFO"]["STATUS"][$val["ORDER"]["STATUS_ID"]]["ID"] == "M"):?>Заказ выполнен<?else:?>Подтвердить<?endif;?></a>
                            <?endif;?>
                            <?if($val["ORDER"]["CANCELED"] != "Y"):?>
                            <a href="#" class="order-item__cancel-btn btn-hover click js-cancel" data-id='<?=$val["ORDER"]["ID"]?>'>Отменить</a>
                            <?endif;?>

                        </div>

                    </div>
            </div>
            </div>
            </div>
                <?}?>
            </div>

	  <?if(strlen($arResult["NAV_STRING"]) > 0){?>
		<p><?=$arResult["NAV_STRING"]?></p>
	  <?}?>
	<?}else{?>
	<div><?=GetMessage("SPOL_T_NOTFOUND")?></div>
	<?}?>
	<div class="clearfix"></div>

<?else:?>
	<p class="not_order">На данный момент, у Вас нет оформленных заказов. Вы можете перейти в <a href="/catalog/">каталог</a> и начать покупки.</p>
<?endif?>
