<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
if (!function_exists("showFilePropertyField"))
{
	function showFilePropertyField($name, $property_fields, $values, $max_file_size_show=50000)
	{
		$res = "";

		if (!is_array($values) || empty($values))
			$values = array(
				"n0" => 0,
			);

		if ($property_fields["MULTIPLE"] == "N")
		{
			$res = "<label for=\"\"><input type=\"file\" size=\"".$max_file_size_show."\" value=\"".$property_fields["VALUE"]."\" name=\"".$name."[0]\" id=\"".$name."[0]\"></label>";
		}
		else
		{
			$res = '
			<script type="text/javascript">
				function addControl(item)
				{
					var current_name = item.id.split("[")[0],
						current_id = item.id.split("[")[1].replace("[", "").replace("]", ""),
						next_id = parseInt(current_id) + 1;

					var newInput = document.createElement("input");
					newInput.type = "file";
					newInput.name = current_name + "[" + next_id + "]";
					newInput.id = current_name + "[" + next_id + "]";
					newInput.onchange = function() { addControl(this); };

					var br = document.createElement("br");
					var br2 = document.createElement("br");

					BX(item.id).parentNode.appendChild(br);
					BX(item.id).parentNode.appendChild(br2);
					BX(item.id).parentNode.appendChild(newInput);
				}
			</script>
			';

			$res .= "<label for=\"\"><input type=\"file\" size=\"".$max_file_size_show."\" value=\"".$property_fields["VALUE"]."\" name=\"".$name."[0]\" id=\"".$name."[0]\"></label>";
			$res .= "<br/><br/>";
			$res .= "<label for=\"\"><input type=\"file\" size=\"".$max_file_size_show."\" value=\"".$property_fields["VALUE"]."\" name=\"".$name."[1]\" id=\"".$name."[1]\" onChange=\"javascript:addControl(this);\"></label>";
		}

		return $res;
	}
}

if (!function_exists("PrintPropsForm"))
{
	function PrintPropsForm($arSource = array(), $locationTemplate = ".default", $arResult = [])
	{

		if (!empty($arSource))
		{
			?>
				<div>
					<?
					foreach ($arSource as $arProperties)
					{
					    //автозаполняем поля, которые поль-ль заполнил при регистрации на мероприятие
					    if($_SESSION['EVENTS']) {
                            switch ($arProperties['ID']) {
                                case '1':
                                    $arProperties['VALUE'] = $_SESSION['EVENTS']['FIO'];
                                    break;

                                case '2':
                                    $arProperties['VALUE'] = $_SESSION['EVENTS']['EMAIL'];
                                    break;

                                case '3':
                                    $arProperties['VALUE'] = $_SESSION['EVENTS']['PHONE'];
                                    break;
                            }
                        }
						?>
						<div class="row" data-property-id-row="<?=intval(intval($arProperties["ID"]))?>">

						<?
						if ($arProperties["TYPE"] == "CHECKBOX")
						{
							?>
							<input type="hidden" name="<?=$arProperties["FIELD_NAME"]?>" value="">

							<div class="col-12 col-sm-4 col-md-2">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</div>

							<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
								<input type="checkbox" name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>" value="Y"<?if ($arProperties["CHECKED"]=="Y") echo " checked";?>>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</div>

							<div style="clear: both;"></div>
							<?
						}
						elseif ($arProperties["TYPE"] == "TEXT")
						{
                            if($arProperties['CODE'] == 'DATE_DELIVERY'):
                                ?>
                                <div class="col-12 col-sm-4 col-md-2">
                                    Желаемая дата доставки
                                </div>
                                <div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
                                    <select class="js-date-delivery" name="js-date-delivery">
                                        <?if(date('H') < 17):?><option value="today" <?=($_REQUEST['js-date-delivery'] == 'today')?"selected":""?>>Сегодня</option><?endif;?>
<?if(
    date('N') == '4'
):?>
    <option value="tomorrow" data-set-date="<?=date("Y-m-d",strtotime("+1 day"))?>" <?=($_REQUEST['js-date-delivery'] == 'tomorrow')?"selected":""?>>Завтра</option>
    <option value="day-after-tomorrow" data-set-date="<?=date("Y-m-d",strtotime("next monday"))?>" <?=($_REQUEST['js-date-delivery'] == 'day-after-tomorrow')?"selected":""?>>В понедельник</option>
<?elseif(
    date('N') >= '5'
):?>
    <option value="tomorrow"  data-set-date="<?=date("Y-m-d",strtotime("next monday"))?>" <?=($_REQUEST['js-date-delivery'] == 'tomorrow')?"selected":""?>>В понедельник</option>
    <option value="day-after-tomorrow" data-set-date="<?=date("Y-m-d",strtotime("next tuesday"))?>" <?=($_REQUEST['js-date-delivery'] == 'day-after-tomorrow')?"selected":""?>>Во вторник</option>
<?else:?>
    <option value="tomorrow" data-set-date="<?=date("Y-m-d",strtotime("+1 day"))?>" <?=($_REQUEST['js-date-delivery'] == 'tomorrow')?"selected":""?>>Завтра</option>
    <option data-set-date="<?=date("Y-m-d",strtotime("+2 day"))?>" value="day-after-tomorrow" <?=($_REQUEST['js-date-delivery'] == 'day-after-tomorrow')?"selected":""?>>Послезавтра</option>
<?endif;?>
                                        <option value="choose-date" <?=($_REQUEST['js-date-delivery'] == 'choose-date')?"selected":""?>>Указать дату</option>
                                    </select>
                                </div>

                                <div class="col-12 col-sm-4 col-md-2 js-choose-date css-choose-date">
                                    <?=$arProperties["NAME"]?>
                                    <?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
                                        <span class="bx_sof_req">*</span>
                                    <?endif;?>
                                </div>

                                <div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv js-choose-date css-choose-date">
                                    <input
                                            type="date"
                                            class="input-date"
                                            value="<?
if ($_REQUEST['js-date-delivery'] == 'today') {
    print(date("Y-m-d"));
} else if ($_REQUEST['js-date-delivery'] == 'tomorrow') {
    if(
        date('N') == '4'
    ) {
        print(date("Y-m-d", strtotime("+1 day")));
    }
    elseif(date('N') >= '5'){
        print(date("Y-m-d", strtotime("next monday")));
    }
    else{
        print(date("Y-m-d", strtotime("+1 day")));
    }
} elseif ($_REQUEST['js-date-delivery'] == 'day-after-tomorrow') {
    if(
        date('N') == '4'
    ) {
        print(date("Y-m-d", strtotime("next monday")));
    }
    elseif(date('N') >= '5'){
        print(date("Y-m-d", strtotime("next tuesday")));
    }
    else{
        print(date("Y-m-d", strtotime("+2 day")));
    }
}
else{
    if($_REQUEST[$arProperties["FIELD_NAME"]]){
        print($_REQUEST[$arProperties["FIELD_NAME"]]);
    }else {
        print(date('Y-m-d'));
    }
}
                                            ?>"
                                            name="<?=$arProperties["FIELD_NAME"]?>"
                                            id="<?=$arProperties["FIELD_NAME"]?>" min="<?=date('Y-m-d')?>"
                                    />
                                    <?
                                    if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
                                        ?>
                                        <div class="bx_description">
                                            <?=$arProperties["DESCRIPTION"]?>
                                        </div>
                                    <?
                                    endif;
                                    ?>
                                </div>
                            <?
                            else:
							?>
							<div class="col-12 col-sm-4 col-md-2">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</div>

							<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
								<input type="text" maxlength="250" size="<?=$arProperties["SIZE1"]?>" value="<?=$arProperties["VALUE"]?>" name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>" />

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</div>
                            <?
                            endif;
                            ?>
                            <div style="clear: both;"></div>
                            <?
						}
						elseif ($arProperties["TYPE"] == "SELECT")
						{
                            if($arProperties['CODE'] == 'DELIVERY_INTERVAL' && is_array($arResult['DELIVERY']['50'])):
							?>
							<br/>
							<div class="col-12 col-sm-4 col-md-2">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</div>

							<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
								<select name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>" size="<?=$arProperties["SIZE1"]?>">
									<?
									foreach($arProperties["VARIANTS"] as $arVariants):
									?>
										<option value="<?=$arVariants["VALUE"]?>"<?if ($arVariants["SELECTED"] == "Y") echo " selected";?>><?=$arVariants["NAME"]?></option>
									<?
									endforeach;
									?>
								</select>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</div>
							<div style="clear: both;"></div>
                            <?
                            endif;

						}
						elseif ($arProperties["TYPE"] == "MULTISELECT")
						{
							?>
							<br/>
							<div class="col-12 col-sm-4 col-md-2">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</div>

							<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
								<select multiple name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>" size="<?=$arProperties["SIZE1"]?>">
									<?
									foreach($arProperties["VARIANTS"] as $arVariants):
									?>
										<option value="<?=$arVariants["VALUE"]?>"<?if ($arVariants["SELECTED"] == "Y") echo " selected";?>><?=$arVariants["NAME"]?></option>
									<?
									endforeach;
									?>
								</select>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</div>
							<div style="clear: both;"></div>
							<?
						}
						elseif ($arProperties["TYPE"] == "TEXTAREA")
						{
							$rows = ($arProperties["SIZE2"] > 10) ? 4 : $arProperties["SIZE2"];
							?>
							<br/>
							<div class="col-12 col-sm-4 col-md-2">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</div>

							<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv" style="margin-bottom: 10px;">
								<textarea rows="<?=$rows?>" cols="<?=$arProperties["SIZE1"]?>" name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>"><?=$arProperties["VALUE"]?></textarea>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</div>
							<div style="clear: both;"></div>
							<?
						}
						elseif ($arProperties["TYPE"] == "LOCATION")
						{
							?>
							<div class="col-12 col-sm-4 col-md-2">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</div>

							<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv" style="margin-bottom: 10px;">

								<?
								$value = 0;
								if (is_array($arProperties["VARIANTS"]) && count($arProperties["VARIANTS"]) > 0)
								{
									foreach ($arProperties["VARIANTS"] as $arVariant)
									{
										if ($arVariant["SELECTED"] == "Y")
										{
											$value = $arVariant["ID"];
											break;
										}
									}
								}

								// here we can get '' or 'popup'
								// map them, if needed
								if(CSaleLocation::isLocationProMigrated())
								{
									$locationTemplateP = $locationTemplate == 'popup' ? 'search' : 'steps';
									$locationTemplateP = $_REQUEST['PERMANENT_MODE_STEPS'] == 1 ? 'steps' : $locationTemplateP; // force to "steps"
								}
								?>
								<?if($locationTemplateP == 'steps'):?>
									<input type="hidden" id="LOCATION_ALT_PROP_DISPLAY_MANUAL[<?=intval($arProperties["ID"])?>]" name="LOCATION_ALT_PROP_DISPLAY_MANUAL[<?=intval($arProperties["ID"])?>]" value="<?=($_REQUEST['LOCATION_ALT_PROP_DISPLAY_MANUAL'][intval($arProperties["ID"])] ? '1' : '0')?>" />
								<?endif?>
								<?CSaleLocation::proxySaleAjaxLocationsComponent(array(
									"AJAX_CALL" => "N",
									"COUNTRY_INPUT_NAME" => "COUNTRY",
									"REGION_INPUT_NAME" => "REGION",
									"CITY_INPUT_NAME" => $arProperties["FIELD_NAME"],
									"CITY_OUT_LOCATION" => "Y",
									"LOCATION_VALUE" => $value,
									"ORDER_PROPS_ID" => $arProperties["ID"],
									"ONCITYCHANGE" => ($arProperties["IS_LOCATION"] == "Y" || $arProperties["IS_LOCATION4TAX"] == "Y") ? "submitForm()" : "",
									"SIZE1" => $arProperties["SIZE1"],
								),
								array(
									"ID" => $value,
									"CODE" => "",
									"SHOW_DEFAULT_LOCATIONS" => "Y",

									// function called on each location change caused by user or by program
									// it may be replaced with global component dispatch mechanism coming soon
									"JS_CALLBACK" => "innosubmitFormProxy",

									// function window.BX.locationsDeferred['X'] will be created and lately called on each form re-draw.
									// it may be removed when sale.order.ajax will use real ajax form posting with BX.ProcessHTML() and other stuff instead of just simple iframe transfer
									"JS_CONTROL_DEFERRED_INIT" => intval($arProperties["ID"]),

									// an instance of this control will be placed to window.BX.locationSelectors['X'] and lately will be available from everywhere
									// it may be replaced with global component dispatch mechanism coming soon
									"JS_CONTROL_GLOBAL_ID" => intval($arProperties["ID"]),

									"DISABLE_KEYBOARD_INPUT" => "N",
									"PRECACHE_LAST_LEVEL" => "N",
									"PRESELECT_TREE_TRUNK" => "N",
									"SUPPRESS_ERRORS" => "N",

                                    "CACHE_TYPE" => "A",
                                    "CACHE_TIME" => "36000000",
                                    "FILTER_SITE_ID" => "s1",

								),
								$locationTemplateP,
								true,
								'location-block-wrapper'
								)?>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>

							</div>
							<div style="clear: both;"></div>
							<?
						}
						elseif ($arProperties["TYPE"] == "RADIO")
						{
							?>
							<div class="col-12 col-sm-4 col-md-2">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</div>

							<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
								<?
								if (is_array($arProperties["VARIANTS"]))
								{
									foreach($arProperties["VARIANTS"] as $arVariants):
									?>
										<input
											type="radio"
											name="<?=$arProperties["FIELD_NAME"]?>"
											id="<?=$arProperties["FIELD_NAME"]?>_<?=$arVariants["VALUE"]?>"
											value="<?=$arVariants["VALUE"]?>" <?if($arVariants["CHECKED"] == "Y") echo " checked";?> />

										<label for="<?=$arProperties["FIELD_NAME"]?>_<?=$arVariants["VALUE"]?>"><?=$arVariants["NAME"]?></label></br>
									<?
									endforeach;
								}
								?>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</div>
							<div style="clear: both;"></div>
							<?
						}
						elseif ($arProperties["TYPE"] == "FILE")
						{
							?>
							<br/>
							<div class="col-12 col-sm-4 col-md-2">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</div>

							<div class="col-12 col-sm-8 col-md-10 legacyOrder__inputDiv">
								<?=showFilePropertyField("ORDER_PROP_".$arProperties["ID"], $arProperties, $arProperties["VALUE"], $arProperties["SIZE1"])?>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</div>

							<div style="clear: both;"></div><br/>
							<?
						}
						?>
						</div>

						<?if(CSaleLocation::isLocationProEnabled()):?>

							<?
							$propertyAttributes = array(
								'type' => $arProperties["TYPE"],
								'valueSource' => $arProperties['SOURCE'] == 'DEFAULT' ? 'default' : 'form' // value taken from property DEFAULT_VALUE or it`s a user-typed value?
							);

							if(intval($arProperties['IS_ALTERNATE_LOCATION_FOR']))
								$propertyAttributes['isAltLocationFor'] = intval($arProperties['IS_ALTERNATE_LOCATION_FOR']);

							if(intval($arProperties['CAN_HAVE_ALTERNATE_LOCATION']))
								$propertyAttributes['altLocationPropId'] = intval($arProperties['CAN_HAVE_ALTERNATE_LOCATION']);

							if($arProperties['IS_ZIP'] == 'Y')
								$propertyAttributes['isZip'] = true;
							?>

							<script>

								<?// add property info to have client-side control on it?>
								(window.top.BX || BX).saleOrderAjax.addPropertyDesc(<?=CUtil::PhpToJSObject(array(
									'id' => intval($arProperties["ID"]),
									'attributes' => $propertyAttributes
								))?>);

							</script>
						<?endif?>

						<?
					}
					?>
				</div>
			<?
		}
	}
}
?>
