


<form>
	<input type="hidden" name="EVENTS[ID]" value="<?=$arResult['ITEMS'][$_POST['event_id']]['ID']?>">
	<?if($_POST['date_id']):?>
        <input class="test" type="hidden" name="EVENTS[TICKET]" value="<?=$_POST['ticket_id']?>">
        <input type="hidden" name="EVENTS[COST]" value="<?=$_POST['ticket_cost']?>">
		<input type="hidden" name="EVENTS[CITY]" value="<?=$_POST['date_id']?>">
		<input type="hidden" name="EVENTS[MAKE_PDF]" value="<?=$_POST['make_pdf']?>">
	<?else:?>
		<div class="form-group">
			<label for="city">Дата мероприятия</label>
			<select name="EVENTS[CITY]" class="form-control">
				<?foreach($arResult['date'] as $date):?>
					<option value="<?=$date['id']?>" <?=$date['id'] == $_POST['el_id']?'selected':''?> data-group="<?=$date['group_full']?>"><?=$date['name']?></option>
				<?endforeach?>
			</select>
		</div>
	<?endif?>
	<div class="group_open">
		<div class="form-group">
			<label for="fio">ФИО *</label>
			<input type="text" class="form-control fio" name="EVENTS[FIO]"   placeholder="ФИО" required>
		</div>
		<div class="form-group">
			<label for="PHONE">Телефон *</label>
			<input type="text" class="form-control phone" name="EVENTS[PHONE]"  placeholder="Телефон" required>
		</div>
		<div class="form-group">
			<label for="EMAIL">E-mail *</label>
			<input type="email" class="form-control email" name="EVENTS[EMAIL]"  placeholder="E-mail" required>
		</div>
	</div>
    <?if(($_POST['ticket_cost'] != 'Бесплатно') && (!empty($_POST['ticket_id']))):?>
        <label for="choose-ticket" style="display: block;">Выберите билет:</label>
        <?
        $ticket_property = array();
        $ar_SKU = CCatalogSKU::getOffersList($_POST['ticket_id'], 4, array("ACTIVE" => "Y"), array('NAME'));
        foreach ($ar_SKU as $SKU) {
            foreach ($SKU as $SKU_props) {
                $ar_res = CPrice::GetBasePrice($SKU_props['ID']);

                //если цена установлена не как "базовый тип цены", а через другой тип цены
			    if(empty($ar_res)) {
			        $db_res = CPrice::GetList(
			                array(),
			                array(
			                        "PRODUCT_ID" => $SKU_props['ID'],
			                    )
			            );
			        $ar_res = $db_res->Fetch();
			    }

                $ticket_property[$SKU_props['ID']]['NAME'] = $SKU_props['NAME'];
                $ticket_property[$SKU_props['ID']]['PRICE'] = round($ar_res['PRICE']).' '.$ar_res['CURRENCY'];
            }
        }
        ?>


        <select name="ticket_type" id="choose-ticket">
            <?foreach($ticket_property as $key => $ticket) {?>
                <option value="<?=$key?>"><?=$ticket['NAME']?>. Цена: <?=$ticket['PRICE']?></option>
            <?}?>
        </select>
    <?endif;?>
	<div class="group_full hide">
		Уважаемые партнеры, к сожалению на данную дату нет мест для регистрации. Пожалуйста выберите другую дату
	</div>

</form>
<script>
	$('[name = EVENTS\\[CITY\\]]').trigger('change');
</script>
