<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
global $USER;

include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/props_format.php");?>
<div class="section">
<h4><?=GetMessage("SOA_TEMPL_PROP_INFO")?></h4>
	<?if(isUserByLaboratory()):?>
        <?if (CSite::InGroup(array(12))):?>
            <div class="section" class="row">
                <div class="col-12 col-sm-4 col-md-2">
                    Выберите пользователя:
                </div>
                <div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
                    <?if($users = getUserByLaboratory()):?>
                        <select name="LAB_USER" onchange="submitForm();">
                            <option value="<?=$USER->GetID()?>">Создать от себя</option>
                            <?foreach($users as $user):?>
                                <option value="<?=$user['ID']?>" <?=$user['ID'] == $_REQUEST['LAB_USER'] ? 'selected':''?>><?=$user['LOGIN']?></option>
                            <?endforeach?>
                        </select>
                    <?endif?>
                </div>
            </div>
	    <?endif;?>
	<?endif;?>
	<?
	$bHideProps = true;

	if (is_array($arResult["ORDER_PROP"]["USER_PROFILES"]) && !empty($arResult["ORDER_PROP"]["USER_PROFILES"])):
		if ($arParams["ALLOW_NEW_PROFILE"] == "Y"):
		?>
            <div class="row">
			<div class="col-12 col-sm-4 col-md-2">
				<?=GetMessage("SOA_TEMPL_PROP_CHOOSE")?>
			</div>
			<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
				<select name="PROFILE_ID" id="ID_PROFILE_ID" onChange="SetContact(this.value)">
					<option value="0"><?=GetMessage("SOA_TEMPL_PROP_NEW_PROFILE")?></option>
					<?
					foreach($arResult["ORDER_PROP"]["USER_PROFILES"] as $arUserProfiles)
					{
						?>
						<option value="<?= $arUserProfiles["ID"] ?>"<?if ($arUserProfiles["CHECKED"]=="Y") echo " selected";?>><?=$arUserProfiles["NAME"]?></option>
						<?
					}
					?>
				</select>
				<div style="clear: both;"></div>
			</div>
            </div>
		<?
		else:
		?>

            <div class="row">
			<div class="col-12 col-sm-4 col-md-2">
				<?=GetMessage("SOA_TEMPL_EXISTING_PROFILE")?>
			</div>
			<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
					<?
					if (count($arResult["ORDER_PROP"]["USER_PROFILES"]) == 1)
					{
						foreach($arResult["ORDER_PROP"]["USER_PROFILES"] as $arUserProfiles)
						{
							echo "<strong>".$arUserProfiles["NAME"]."</strong>";
							?>
							<input type="hidden" name="PROFILE_ID" id="ID_PROFILE_ID" value="<?=$arUserProfiles["ID"]?>" />
							<?
						}
					}
					else
					{
						?>
						<select name="PROFILE_ID" id="ID_PROFILE_ID" onChange="SetContact(this.value)">
							<?
							foreach($arResult["ORDER_PROP"]["USER_PROFILES"] as $arUserProfiles)
							{
								?>
								<option value="<?= $arUserProfiles["ID"] ?>"<?if ($arUserProfiles["CHECKED"]=="Y") echo " selected";?>><?=$arUserProfiles["NAME"]?></option>
								<?
							}
							?>
						</select>
						<?
					}
					?>
			</div>
            </div>
		<?
		endif;
	else:
		$bHideProps = false;
	endif;
	?>
</div>

<br/>
<div class="bx_section" class="row">
	<h4>
		<?=GetMessage("SOA_TEMPL_BUYER_INFO")?>
		<?
		if (array_key_exists('ERROR', $arResult) && is_array($arResult['ERROR']) && !empty($arResult['ERROR']))
		{
			$bHideProps = false;
		}
        ?>
		<input type="hidden" name="showProps" id="showProps" value="<?=($_POST["showProps"] == 'Y' ? 'Y' : 'N')?>" />
	</h4>
	<?/*?><div id="sale_order_props" <?=($bHideProps && $_POST["showProps"] != "Y")?"style='display:none;'":''?>>*/?>
		<?
		$rsUser = $USER->GetByID($USER->GetID());
        $arUser = $rsUser->Fetch();

        //инф-а из профиля bitrix
        $arUserProps = array();
        if(empty($_POST["ORDER_PROP_8"])) $arUserProps[8] = $arUser['UF_LEGAL_NAME'];//Юридическое название
    	if(empty($_POST["ORDER_PROP_10"])) $arUserProps[10] = $arUser['UF_INN']; //INN
    	if(empty($_POST["ORDER_PROP_11"])) $arUserProps[11] = $arUser['UF_KPP']; //КПП
    	if(empty($_POST["ORDER_PROP_34"])) $arUserProps[34] = $arUser['UF_BANK']; //Банк
        if(empty($_POST["ORDER_PROP_35"])) $arUserProps[35] = $arUser['UF_RS_NUM']; //Р/с номер
        if(empty($_POST["ORDER_PROP_36"])) $arUserProps[36] = $arUser['UF_OGRN'];  //ОГРН

        //подгрузка профиля покупателя
        $arProfiles = CSaleOrderUserProps::DoLoadProfiles($USER->GetID());

        $arResult["ORDER_PROP"]["USER_PROFILES"] = $arProfiles[$_POST["PERSON_TYPE"]];

        //берем значение полей только из последнего профиля
        foreach($arProfiles[$_POST["PERSON_TYPE"]] as $profile){
          foreach($profile["VALUES"] as $key => $val){
           $arUserProps[$key] = $val;
          }
          break;
        }

        //выставим значения в свойства
        foreach($arResult["ORDER_PROP"]["USER_PROPS_Y"] as $key => &$prop){
        	if(empty($prop["VALUE"]) && !empty($arUserProps[$key]))
        		$prop["VALUE"] = $arUserProps[$key];
        }

		PrintPropsForm($arResult["ORDER_PROP"]["USER_PROPS_Y"], $arParams["TEMPLATE_LOCATION"], $arResult);
        PrintPropsForm($arResult["ORDER_PROP"]["USER_PROPS_N"], $arParams["TEMPLATE_LOCATION"], $arResult);
		?>


		<div data-property-id-row="11" class="row">
			<div class="col-12 col-sm-4 col-md-2">Комментарии к заказу</div>

			<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
				<textarea name="ORDER_DESCRIPTION" id="ORDER_DESCRIPTION" style="min-height:60px"><?=$_POST['ORDER_DESCRIPTION']?></textarea>
			</div>

		</div>


	<?/*</div>*/?>
</div>

<script type="text/javascript">

    function fGetBuyerProps(el)
	{
		var show = '<?=GetMessageJS('SOA_TEMPL_BUYER_SHOW')?>';
		var hide = '<?=GetMessageJS('SOA_TEMPL_BUYER_HIDE')?>';
		var status = BX('sale_order_props').style.display;
		var startVal = 0;
		var startHeight = 0;
		var endVal = 0;
		var endHeight = 0;
		var pFormCont = BX('sale_order_props');
		pFormCont.style.display = "block";
		pFormCont.style.overflow = "hidden";
		pFormCont.style.height = 0;
		var display = "";

		if (status == 'none')
		{
			el.text = '<?=GetMessageJS('SOA_TEMPL_BUYER_HIDE');?>';

			startVal = 0;
			startHeight = 0;
			endVal = 100;
			endHeight = pFormCont.scrollHeight;
			display = 'block';
			BX('showProps').value = "Y";
			el.innerHTML = hide;
		}
		else
		{
			el.text = '<?=GetMessageJS('SOA_TEMPL_BUYER_SHOW');?>';

			startVal = 100;
			startHeight = pFormCont.scrollHeight;
			endVal = 0;
			endHeight = 0;
			display = 'none';
			BX('showProps').value = "N";
			pFormCont.style.height = startHeight+'px';
			el.innerHTML = show;
		}

		(new BX.easing({
			duration : 700,
			start : { opacity : startVal, height : startHeight},
			finish : { opacity: endVal, height : endHeight},
			transition : BX.easing.makeEaseOut(BX.easing.transitions.quart),
			step : function(state){
				pFormCont.style.height = state.height + "px";
				pFormCont.style.opacity = state.opacity / 100;
			},
			complete : function(){
					BX('sale_order_props').style.display = display;
					BX('sale_order_props').style.height = '';

					pFormCont.style.overflow = "visible";
			}
		})).animate();
	};

</script>

<?if(!CSaleLocation::isLocationProEnabled()):?>
	<div style="display:none;">

		<?$APPLICATION->IncludeComponent(
			"bitrix:sale.ajax.locations",
			$arParams["TEMPLATE_LOCATION"],
			array(
				"AJAX_CALL" => "N",
				"COUNTRY_INPUT_NAME" => "COUNTRY_tmp",
				"REGION_INPUT_NAME" => "REGION_tmp",
				"CITY_INPUT_NAME" => "tmp",
				"CITY_OUT_LOCATION" => "Y",
				"LOCATION_VALUE" => "",
				"ONCITYCHANGE" => "submitForm()",
			),
			null,
			array('HIDE_ICONS' => 'Y')
		);?>

	</div>
<?endif?>
