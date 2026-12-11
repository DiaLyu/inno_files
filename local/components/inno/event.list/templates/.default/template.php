<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
global $USER;
$arGroups = CUser::GetUserGroup($USER->GetID());
$group_access_to_shop = 12;
$access_to_shop = in_array($group_access_to_shop, $arGroups) ? 1 : 0;
?>
<div class="events">
	<?if(!empty($arResult['ITEMS'])):?>
		<?foreach($arResult['ITEMS'] as $item):?>
            <?php
            if(!empty($item['PROP']['CUSTOM_LINK']['VALUE'])){
                $item['DETAIL_PAGE_URL'] = $item['PROP']['CUSTOM_LINK']['VALUE'];
            }
            ?>
			<?if($item['ELEMENT']):?>
            <?
            $ticketCostWoItemInCatalog = $item['PROP']['TICKET_COST_WO_ITEM_IN_CATALOG']['VALUE'];
            $needMakePdf = $item['PROP']['MADE_PDF_TICKET']['VALUE'];
            $name_button_register = 'РЕГИСТРАЦИЯ';
            $arTickets = array();
            $lowest_price = '';
            $count_sku = 0;
            foreach ($item['PROP']['DATE']['VALUE'] as $date_event_id) {
                $db_props = CIBlockElement::GetProperty(41, $date_event_id, array(), array('CODE' => 'TICKET_FROM_SHOP')); //
                if ($res = $db_props->Fetch()) {
                    if (!empty($res['VALUE'])) {
                        $name_button_register = 'РЕГИСТРАЦИЯ И ОПЛАТА';

                        $arTickets[$date_event_id] = $res['VALUE'];
                    }
                }
            }
            $count_sku = count($arTickets) > 1 ? 1 : 0;
            foreach ($arTickets as $ticket) {
                if ($count_sku < 1) {
                    $ar_SKU = CCatalogSKU::getOffersList($ticket, 4);
                    foreach ($ar_SKU as $SKU) {
                        if ($count_sku < 1)
                            $count_sku = count($SKU) > 1 ? 1 : 0;
                    }
                }
                $ar_res = CPrice::GetBasePrice($ticket);

                //если цена установлена не как "базовый тип цены", а через другой тип цены
                if(empty($ar_res)) {
	            	$db_res = CPrice::GetList(
					        array(),
					        array(
					                "PRODUCT_ID" => $ticket,
					            )
					    );
					$ar_res = $db_res->Fetch();
                }

                if (empty($lowest_price)) {
                    $lowest_price = $ar_res['PRICE'];
                } else {
                    $lowest_price = $lowest_price > $ar_res['PRICE'] ? $ar_res['PRICE'] : $lowest_price;
                }
            }
            $cost_string = $count_sku > 0 ? 'Стоимость участия от: ' : 'Стоимость участия: ';
            $lowest_price = round($lowest_price) <= 0 ? $ticketCostWoItemInCatalog : round($lowest_price).' Руб.';
            ?>
				<div class="item <?=$item['PROP']['TYPE']['VALUE_ENUM_ID'] == 345 ? 'right':''?>">
					<div class="event-content" style=" background-image: url(<?=MakeImage($item['PREVIEW_PICTURE'])?>);">
						<div class="date">
							<div class="day"><?=$item["PROP"]['DATE_LIST1']['VALUE']?></div>
							<?if($item['PROP']['TYPE']['VALUE_ENUM_ID'] == 345 ):?>
								<?if(count($item['ELEMENT']) > 1):?><span><a href="<?=$item['DETAIL_PAGE_URL']?>">Расписание в других городах</a></span><?endif?>
							<?endif?>
							<?=$item["PROP"]['DATE_LIST2']['VALUE']?>
							<?if($item['PROP']['TYPE']['VALUE_ENUM_ID'] != 345 ):?>
								<?if(count($item['ELEMENT']) > 1):?><span><a href="#">Расписание в других городах</a></span><?endif?>
							<?endif?>
						</div>
						<div class="adress">
							<?=$item['ELEMENT'][0]['NAME']?>
						</div>
						<div class="name">
							<a href="<?=$item['DETAIL_PAGE_URL']?>"><?=$item['~NAME']?></a>
						</div>
						<div class="desc">
							<?=$item['PREVIEW_TEXT']?>
						</div>

						<a href="<?=$item['DETAIL_PAGE_URL']?>" class="btn btn-blue find-out-more">узнать подробнее</a>
                        <?if($arParams['ARCHIVE'] != 'Y' && !empty($item["PROP"]["HTML_FORM"]["VALUE"]["TEXT"]) ):?>
                            <?=str_replace(["<br>","<br/>","</br>"],"",$item["PROP"]["HTML_FORM"]["~VALUE"]["TEXT"])?>
                        <?endif;?>

                        <div class="cost"><br/><?=$cost_string?><span style="whitespace:nowrap;"><?=$lowest_price?></span></div>
					</div>
                    <?php
                        if(count($item['ELEMENT']) > 1): // Если несколько дат мероприятий
                    ?>
					<div class="element">
						<div class="element-left">
							<?if($item['PROP']['TYPE']['VALUE_ENUM_ID'] != 345):?>
								<table>
									<?foreach($item['ELEMENT'] as $key => $el):?>
										<tr <?=$key+1 >2 ? 'class="hide"':''?>>
											<td>
												<div class="event-info<?if($arParams['ARCHIVE'] == 'Y'||!empty($item["PROP"]["EXTERNAL_EVENT"]["VALUE"]["TEXT"])):?>-archive<?endif;?>"
                                                    <?php
                                                    if(empty($item["PROP"]["EXTERNAL_EVENT"]["VALUE"]["TEXT"])):
                                                    ?>

														data-id="<?=$item['ID']?>"
														data-el="<?=$el['ID']?>"
														data-title="<?=date('d',strtotime($el['ACTIVE_TO']))?> <?=strftime_rus('%B2', strtotime($el['ACTIVE_TO']))?> <?=date('Y',strtotime($el['ACTIVE_TO']))?> г. <?=$el['PROP']['CITY']['VALUE']?>" data-access-shop="<?=$access_to_shop?>"
														data-ticket-id="<?=$el['PROP']['TICKET_FROM_SHOP']['VALUE']?>"
														data-cost="<?=$lowest_price?>"
														data-date-id="<?=$el['ID']?>" <?=$el['PROP']['GROUP_FULL']['VALUE'] == 'Y' ? 'disabled':''?>
														data-pdf="<?=$needMakePdf?>"
                                                     <?endif;?>
												>
                                                    <?=$el['PROP']['TIME']['VALUE']?>
													г. <?=$el['PROP']['CITY']['VALUE']?>
												</div>
											</td>
											<td><?=$el['NAME']?></td>

										</tr>
									<?endforeach?>
								</table>
							<?else:?>
								<div class="element-info-box">
									<div>
                    <?if(
                            $arParams['ARCHIVE'] != 'Y'
                            && empty($item["PROP"]["HTML_FORM"]["VALUE"]["TEXT"])
                            && empty($item["PROP"]["EXTERNAL_EVENT"]["VALUE"]["TEXT"])
                    ):?>
                                        <a href="#" class="btn btn-blue"
										data-id="<?=$item['ID']?>"
										data-el="<?=$el['ID']?>"
										data-ticket-id="<?=$el['PROP']['TICKET_FROM_SHOP']['VALUE']?>"
										data-date-id="<?=$el['ID']?>"
										data-cost="<?=$lowest_price?>"
										data-title="<?=date('d',strtotime($item['ELEMENT'][0]['ACTIVE_TO']))?>  <?=strftime_rus('%B2', strtotime($item['ELEMENT'][0]['ACTIVE_TO']))?>   <?=date('Y',strtotime($item['ELEMENT'][0]['ACTIVE_TO']))?> г. <?=$item['ELEMENT'][0]['PROP']['CITY']['VALUE']?>"
										data-pdf="<?=$needMakePdf?>"
										><?=$name_button_register?></a>
                    <?endif;?>
									</div>
									<?if(count($item['ELEMENT']) > 2):?><div class="element-date-show"><a href="#">Раскрыть все даты</a></div><?endif?>
								</div>
							<?endif?>
						</div>
						<div class="element-right">
							<?if(
							        $arParams['ARCHIVE'] != 'Y' && $item['PROP']['TYPE']['VALUE_ENUM_ID'] == 345):?>
								<table>
									<?foreach($item['ELEMENT'] as $el):?>
										<tr>
											<td><?=$el['PROP']['TIME']['VALUE']?></td>
											<td><?=$el['NAME']?> <?if($el['PROP']['MEST']['VALUE']):?>(Всего мест: <?=$el['PROP']['MEST']['VALUE']?>)<?endif?></td>
											<td>
												<div class="event-info"
                                                     <?php
                                                     if(empty($item["PROP"]["EXTERNAL_EVENT"]["VALUE"]["TEXT"])):
                                                     ?>
													data-id="<?=$item['ID']?>"
													data-el="<?=$el['ID']?>"
													data-title="<?=date('d',strtotime($el['ACTIVE_TO']))?> <?=strftime_rus('%B2', strtotime($el['ACTIVE_TO']))?> <?=date('Y',strtotime($el['ACTIVE_TO']))?> г. <?=$el['PROP']['CITY']['VALUE']?>"
													data-access-shop="<?=$access_to_shop?>"
													data-ticket-id="<?=$el['PROP']['TICKET_FROM_SHOP']['VALUE']?>"
													data-cost="<?=$lowest_price?>"
													data-pdf="<?=$needMakePdf?>"
													data-date-id="<?=$el['ID']?>" <?=$el['PROP']['GROUP_FULL']['VALUE'] == 'Y' ? 'disabled':''?>>
                                                    <?endif;?>
													<?=date('d',strtotime($el['ACTIVE_TO']))?>
													<?=strftime_rus('%B2', strtotime($el['ACTIVE_TO']));?>
													<?//=GetMonths(strftime_rus('%B2', strtotime($el['ACTIVE_TO'])))?>
													<?=date('Y',strtotime($el['ACTIVE_TO']))?>
													г. <?=$el['PROP']['CITY']['VALUE']?>
												</div>
											</td>
										</tr>
									<?endforeach?>
								</table>
							<?else:?>
								<div class="element-info-box">
									<div>
                                        <?if(
                                            $arParams['ARCHIVE'] != 'Y'
                                            && empty($item["PROP"]["HTML_FORM"]["VALUE"]["TEXT"])
                                            && empty($item["PROP"]["EXTERNAL_EVENT"]["VALUE"]["TEXT"])
                                        ):?>
                                        <a href="#" class="btn btn-blue"
                        <?php
                        if(empty($item["PROP"]["EXTERNAL_EVENT"]["VALUE"]["TEXT"])):
                            ?>

												data-id="<?=$item['ID']?>"
												data-el="<?=$el['ID']?>"
												data-pdf="<?=$needMakePdf?>"
												data-cost="<?=$lowest_price?>"
												data-date-id="<?=$el['ID']?>"
												data-ticket-id="<?=$el['PROP']['TICKET_FROM_SHOP']['VALUE']?>"
												data-title="<?=date('d',strtotime($el['ACTIVE_TO']))?> <?=strftime_rus('%B2', strtotime($el['ACTIVE_TO']))?> <?=date('Y',strtotime($el['ACTIVE_TO']))?> г. <?=$el['PROP']['CITY']['VALUE']?>"
                        <?endif;?>
                                        ><?=$name_button_register?></a>
                        <?endif;?>
                        </div>
									<?if(count($item['ELEMENT']) > 2):?><div class="element-date-show"><a href="#">Раскрыть все даты</a></div><?endif?>
								</div>
							<?endif?>
						</div>
					</div>
                    <?php
                        else:
                    ?>
                        <div style="height:5rem;">

                        </div>
                    <?php
                        endif;
                    ?>
                    <div class="clearfix"></div>
				</div>
			<?endif?>
		<?endforeach?>
	<?else:?>
		<div class="container no-result">
			<?//<img src="/upload/tooth.png" alt="Зуб">?>
			<?//<img src="/upload/implants.svg" alt="Зуб">?>
			<img src="/upload/event.png" alt="Зуб">
			<div>На данный момент запланированных мероприятий нет. Следите за информацией на этой странице, скоро она обязательно появится!</div>
		</div>
	<?endif;?>
</div>
