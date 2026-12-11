<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<?

use Bitrix\Main\Page\Asset;

global $APPLICATION, $USER;
$head_manager_group_id = 11;
$manager_group_id = 9;
$l_user_groups = $USER->GetUserGroupArray();
$l_is_manager = false;
if (in_array($manager_group_id, $l_user_groups) || in_array($head_manager_group_id, $l_user_groups)) {
    $l_is_manager = true;
}

Asset::getInstance()->addString('<link href="https://cdn.jsdelivr.net/npm/suggestions-jquery@22.6.0/dist/css/suggestions.min.css" rel="stylesheet" />');
Asset::getInstance()->addString('<script src="https://cdn.jsdelivr.net/npm/suggestions-jquery@22.6.0/dist/js/jquery.suggestions.min.js"></script>');
Asset::getInstance()->addJs('/local/templates/inno-2025/js/main.js');
Asset::getInstance()->addCss('/local/templates/inno-2025/css/main.css');
Asset::getInstance()->addJs('/local/templates/inno-2025/js/order.js');
Asset::getInstance()->addJs('/local/templates/inno-2025/components/bitrix/main.profile/.default/address.js');
Asset::getInstance()->addCss('/local/templates/inno-2025/css/order.css');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/js/phone-mask.js');
?>

<div class="bx-auth-profile">


    <script type="text/javascript">
        var cookie_prefix = '<?=$arResult["COOKIE_PREFIX"]?>';
    </script>


    <fieldset>
        <div><h2 class="text-center">Мои данные</h2></div>

        <? ShowError($arResult["strProfileError"]); ?>
        <div class="text-center">
            <? if ($arResult['DATA_SAVED'] == 'Y' && MOBILE_APPLICATION) {
                LocalRedirect("/personal/?flag_data_saved=Y");
            } ?>
            <? if ($arResult['DATA_SAVED'] == 'Y') ShowNote(GetMessage('PROFILE_DATA_SAVED')); ?>
        </div>
        <? if (!$arParams['DONT_SHOW_PERSONAL']): ?>
            <div class="user-box-info">
                <form method="post" name="reg_update" action="<?= $arResult["FORM_TARGET"] ?>"
                      enctype="multipart/form-data">
                    <?= $arResult["BX_SESSION_CHECK"] ?>
                    <input type="hidden" name="lang" value="<?= LANG ?>"/>
                    <input type="hidden" name="ID" value=<?= $arResult["ID"] ?>/>
                    <? if (strlen($arResult["arUser"]["PERSONAL_PHOTO"]) > 0) { ?>
                        <div class="form-row clearfix"><?= $arResult["arUser"]["PERSONAL_PHOTO_HTML"] ?></div>
                    <? } ?>

                    <div class="mb-3">
                        <label class="form-label"><?= GetMessage('LAST_NAME') ?></label>
                        <input type="text" name="LAST_NAME" id="LAST_NAME" maxlength="50" class="form-control"
                               value="<?= $arResult["arUser"]["LAST_NAME"] ?>"/>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= GetMessage('NAME') ?></label>
                        <input type="text" name="NAME" id="NAME" maxlength="50" class="form-control"
                               value="<?= $arResult["arUser"]["NAME"] ?>"/>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= GetMessage('SECOND_NAME') ?></label>
                        <input type="text" name="SECOND_NAME" id="SECOND_NAME" maxlength="50" class="form-control"
                               value="<?= $arResult["arUser"]["SECOND_NAME"] ?>"/>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= GetMessage('EMAIL') ?></label>
                        <input type="text" name="EMAIL" id="EMAIL" maxlength="50" class="form-control"
                               value="<?= $arResult["arUser"]["EMAIL"] ?>"/>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= GetMessage("PERSONAL_PHONE") ?></label>
                        <input type="text" name="PERSONAL_PHONE" id="PERSONAL_PHONE" maxlength="50" class="form-control"
                               value="<?= $arResult["arUser"]["PERSONAL_PHONE"] ?>"/>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= GetMessage("LOGIN") ?></label>
                        <input type="text" name="LOGIN" id="LOGIN" maxlength="50" class="form-control"
                               value="<?= $arResult["arUser"]["LOGIN"] ?>"/>
                    </div>
                    <div id="addressEdit" style="position: relative;">
                        <label class="form-label">Мои профили</label>
                        <div class="delivery-block" style="margin-top: 0px;">
                            <div id="specify-notation-address-text" class="centered-label py-4">
                                <h6>Укажите адрес доставки</h6>
                            </div>
                            <div id="add-first-address-button" class="centered-label address-invariant">
                                <a class="btn btn-primary btn-primary-rectangle">Добавить адрес</a>
                            </div>
                            <div id="general-address-block" class="delivery-details address-invariant">
                                <div id="sea-right-arrow"></div>
                                <p class="delivery-title">Название</p>
                                <p id="name-p">-</p>
                                <p class="delivery-title">Адрес</p>
                                <p id="address-p">-</p>
                                <p class="delivery-title">Получатель</p>
                                <p id="recipient-p">-</p>
                            </div>
                        </div>
                    </div>
                    <div class="form-row clearfix">
                        <? $APPLICATION->IncludeFile("/includes/personal_validation.php") ?>
                    </div>
                    <div class="text-center">
                        <button type="submit" name="save" class="btn btn-blue"
                                value="1"><?= (($arResult["ID"] > 0) ? GetMessage("MAIN_SAVE") : GetMessage("MAIN_ADD")) ?></button>
                    </div>
                </form>
            </div>
        <? endif; ?>
        <? if (!$arParams['DONT_SHOW_PASSWORD']): ?>
        <form method="post" name="reg_update" action="<?= $arResult["FORM_TARGET"] ?>" enctype="multipart/form-data">
            <?= $arResult["BX_SESSION_CHECK"] ?>
            <input type="hidden" name="lang" value="<?= LANG ?>"/>
            <input type="hidden" name="ID" value=<?= $arResult["ID"] ?>/>

            <div class="user-box-password">
                <form method="post" name="reg_update" action="<?= $arResult["FORM_TARGET"] ?>"
                      enctype="multipart/form-data">
                    <?= $arResult["BX_SESSION_CHECK"] ?>
                    <input type="hidden" name="lang" value="<?= LANG ?>"/>
                    <input type="hidden" name="ID" value=<?= $arResult["ID"] ?>/>
                    <input type="hidden" name="EMAIL" value="<?= $arResult["arUser"]["EMAIL"] ?>"/>
                    <input type="hidden" name="LOGIN" value="<?= $arResult["arUser"]["LOGIN"] ?>"/>
                    <? if ($arResult["arUser"]["EXTERNAL_AUTH_ID"] == '') { ?>
                        <div class="mb-3">
                            <label class="form-label"><?= GetMessage("NEW_PASSWORD_REQ") ?> <b>*</b></label>
                            <input size="30" type="password" name="NEW_PASSWORD" class="form-control" id="NEW_PASSWORD"
                                   autocomplete="off"/>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?= GetMessage("NEW_PASSWORD_CONFIRM") ?> <b>*</b></label>
                            <input size="30" type="password" name="NEW_PASSWORD_CONFIRM" id="NEW_PASSWORD_CONFIRM"
                                   class="form-control" autocomplete="off"/>
                        </div>
                    <? } ?>
                    <div class="form-row clearfix"><p><? echo $arResult["GROUP_POLICY"]["PASSWORD_REQUIREMENTS"]; ?></p>
                    </div>
                    <div class="form-row clearfix text-center">
                        <button type="submit" class="btn btn-blue" name="save"
                                value="1"><?= (($arResult["ID"] > 0) ? GetMessage("MAIN_SAVE") : GetMessage("MAIN_ADD")) ?></button>
                    </div>
                </form>
            </div>
            <? endif; ?>

            <? if (!$arParams['DONT_SHOW_PERSONAL']): ?>
            <div class="user-box-password">
                <div class="form-row text-center mb-3 mt-2">
                    <button style="background-color: #dc3545" type="button" class="btn btn-danger" name="deleteProfile" value="<?= $arResult["ID"]; ?>">
                        Удалить аккаунт
                    </button>
                </div>
            </div>
            <? endif; ?>

            <div class="clearfix"></div>
            <? /*?>
            <?if(!$l_is_manager){?>
              <?if($arResult["arUser"]["UF_JUR_TYPE"]){?>
            <div class="form-row clearfix">
                <label><?=GetMessage("WORK_PHONE")?> <b>*</b></label>
                <input size="30" type="text" name="WORK_PHONE" id="WORK_PHONE" class="input-field" value="<?=$arResult["arUser"]["WORK_PHONE"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("WORK_COMPANY")?> <b>*</b></label>
                <input size="30" type="text" name="WORK_COMPANY" id="WORK_COMPANY" class="input-field" value="<?=$arResult["arUser"]["WORK_COMPANY"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("UF_LEGAL_NAME")?><b>*</b></label>
                <input size="30" type="text" name="UF_LEGAL_NAME" id="UF_LEGAL_NAME" class="input-field" value="<?=$arResult["arUser"]["UF_LEGAL_NAME"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("UF_INN")?> <b>*</b></label>
                <input size="30" type="text" name="UF_INN" id="UF_INN" class="input-field" value="<?=$arResult["arUser"]["UF_INN"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("UF_KPP")?> <b>*</b></label>
                <input size="30" type="text" name="UF_KPP" id="UF_KPP" class="input-field" value="<?=$arResult["arUser"]["UF_KPP"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("UF_BIK")?> <b>*</b></label>
                <input size="30" type="text" name="UF_BIK" id="UF_BIK" class="input-field" value="<?=$arResult["arUser"]["UF_BIK"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("UF_RS_NUM")?> <b>*</b></label>
                <input size="30" type="text" name="UF_RS_NUM" id="UF_RS_NUM" class="input-field" value="<?=$arResult["arUser"]["UF_RS_NUM"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("UF_BANK")?> <b>*</b></label>
                <input size="30" type="text" name="UF_BANK" id="UF_BANK" class="input-field" value="<?=$arResult["arUser"]["UF_BANK"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("UF_OGRN")?> <b>*</b></label>
                <input size="30" type="text" name="UF_OGRN" id="UF_OGRN" class="input-field" value="<?=$arResult["arUser"]["UF_OGRN"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("WORK_PROFILE")?> <b>*</b></label>
                <textarea name="WORK_PROFILE" id="WORK_PROFILE" class="input-field"><?=$arResult["arUser"]["WORK_PROFILE"]?></textarea>
            </div>
            <p>Юридический адрес</p>

            <div class="form-row clearfix">
                <label><?=GetMessage("WORK_STREET")?> <b>*</b></label>
                <input size="30" type="text" name="WORK_STREET" id="WORK_STREET" class="input-field" value="<?=$arResult["arUser"]["WORK_STREET"]?>" />
            </div>
            <p>Фактический адрес</p>

            <div class="form-row clearfix">
                <label><?=GetMessage("PERSONAL_STREET")?> <b>*</b></label>
                <input size="30" type="text" name="PERSONAL_STREET" id="PERSONAL_STREET" class="input-field" value="<?=$arResult["arUser"]["PERSONAL_STREET"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("WORK_LOGO")?></label>
                <?=$arResult["arUser"]["WORK_LOGO_INPUT"]?>
            </div>
            <?if(strlen($arResult["arUser"]["WORK_LOGO"])>0){?>
            <div class="form-row clearfix"><?=$arResult["arUser"]["WORK_LOGO_HTML"]?></div>
            <?}?>
            <div class="form-row clearfix">
              <label><?=GetMessage("UF_FILES")?></label>
              <?$APPLICATION->IncludeComponent(
                  "bitrix:system.field.edit",
                  $arResult["USER_PROPERTIES"]["DATA"]["UF_FILES"]["USER_TYPE"]["USER_TYPE_ID"],
                  array(
                    "arUserField" => $arResult["USER_PROPERTIES"]["DATA"]["UF_FILES"],
                    "form_name" => "reg_update"
                  ),
                  null,
                  array("HIDE_ICONS"=>"Y")
              );?>
            </div>
              <?}else{?>
            <div class="form-row clearfix">
                <label><?=GetMessage("PERSONAL_PHONE")?> <b>*</b></label>
                <input size="30" type="text" name="PERSONAL_PHONE" id="PERSONAL_PHONE" class="input-field" value="<?=$arResult["arUser"]["PERSONAL_PHONE"]?>" />
            </div>

            <div class="form-row clearfix">
                <label><?=GetMessage("UF_SPECIALIZATION")?> <b>*</b></label>
                <select name="UF_SPECIALIZATION" id="UF_SPECIALIZATION" class="input-field">
                  <?foreach($arResult["USER_PROPERTIES"]["DATA"]["UF_SPECIALIZATION"]["VALUES"] as $arItem){?>
                  <option value=<?=$arItem["ID"]?><?=($arResult["arUser"]["UF_SPECIALIZATION"] == $arItem["ID"] ? ' selected' : '')?>><?=$arItem["VALUE"]?></option>
                  <?}?>
                </select>
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("UF_INN")?> <b>*</b></label>
                <input size="30" type="text" name="UF_INN" id="UF_INN" class="input-field" value="<?=$arResult["arUser"]["UF_INN"]?>" />
            </div>
              <?}?>
            <?}else{?>
            <div class="form-row clearfix">
                <label><?=GetMessage('USER_ICQ')?></label>
                <input type="text" name="PERSONAL_ICQ" maxlength="50" class="input-field" value="<?=$arResult["arUser"]["PERSONAL_ICQ"]?>" />
            </div>
            <div class="form-row clearfix">
                <label><?=GetMessage("USER_PHOTO")?></label>
                <?=$arResult["arUser"]["PERSONAL_PHOTO_INPUT"]?>
            </div>
            <?}?>*/ ?>
        </form>
    </fieldset>

</div>
