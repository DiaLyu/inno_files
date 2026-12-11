<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>
<?php
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH."/js/jquery.mask.min.js");
$APPLICATION->AddHeadScript( "https://www.google.com/recaptcha/api.js?render=".RE_V3_SITE_KEY);

?>
<?CJSCore::Init(array("fx"));?>
<h1>Регистрация нового пользователя</h1>
<?if($USER->IsAuthorized()){?>
  <p>Вы зарегистрированы на сервере и успешно авторизованы.</p>
<?}else{?>
  <?if($arResult["USE_EMAIL_CONFIRMATION"] === "Y"){?>
  <p>На указанный в форме e-mail придет запрос на подтверждение регистрации.</p>
<?}?>

<div class="registration-wrapper row">

    <div class="error-message <?=($arResult['Juridical']) ? 'juridical' : ''?>">
    <?if(count($arResult["ERRORS"]) > 0):?>
        <?foreach ($arResult["ERRORS"] as $key => $error){
            echo $error;
        }?>
    <?endif;?>
    </div>

    <div class="switcher row">
        <a class="col-6 col-sm-6 col-md-3 link-underline" data-target="registration_jur" href="#"><i class="bi bi-people-fill"></i>Юридическое лицо</a>
        <a class="col-6 col-sm-6 col-md-3 link-underline active" data-target="registration_fiz" href="#"><i class="bi bi-person-fill"></i>Физическое лицо</a>
    </div>

    <form class="js-register-form" method="post" action="<?=POST_FORM_ACTION_URI?>" name="regform" enctype="multipart/form-data">

        <!-- Юр. лица -->
        <div class="tab registration_jur">
            <div class="necessarily"><span>*</span> - обязательны для заполнения</div>

            <fieldset>

                <div class="mb-3">
                    <label for="REGISTER_EMAIL" class="form-label">Введите E-mail</label> <b>*</b>
                    <input type="text" class="form-control required" name="REGISTER[EMAIL]" id="REGISTER_EMAIL" value="<?=$arResult["VALUES"]["EMAIL"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_PASSWORD" class="form-label">Пароль</label> <b>*</b>
                    <input size="30" type="password" name="REGISTER[PASSWORD]" class="form-control required" id="REGISTER_PASSWORD" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_CONFIRM_PASSWORD" class="form-label">Подтвердите пароль</label> <b>*</b>
                    <input size="30" type="password" name="REGISTER[CONFIRM_PASSWORD]" class="form-control required" id="REGISTER_CONFIRM_PASSWORD" autocomplete="off" />
                </div>

                <div class="mb-3">
                    <label for="REGISTER_LAST_NAME" class="form-label">Фамилия</label> <b>*</b>
                    <input size="30" type="text" name="REGISTER[LAST_NAME]" id="REGISTER_LAST_NAME" class="form-control required" value="<?=$arResult["VALUES"]["LAST_NAME"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_NAME" class="form-label">Имя</label> <b>*</b>
                    <input size="30" type="text" name="REGISTER[NAME]" id="REGISTER_NAME" class="form-control required" value="<?=$arResult["VALUES"]["NAME"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_SECOND_NAME" class="form-label">Отчество</label> <b>*</b>
                    <input size="30" type="text" name="REGISTER[SECOND_NAME]" id="REGISTER_SECOND_NAME" class="form-control required" value="<?=$arResult["VALUES"]["SECOND_NAME"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_PERSONAL_CITY" class="form-label">Город</label> <b>*</b>
                    <input size="30" type="text" name="REGISTER[PERSONAL_CITY]" id="REGISTER_PERSONAL_CITY" class="form-control required" value="<?=$arResult["VALUES"]["PERSONAL_CITY"]?>" />

                </div>
                <div class="mb-3">
                    <label for="REGISTER_WORK_PHONE" class="form-label">Телефон</label> <b>*</b>
                    <input size="30" type="text" name="REGISTER[WORK_PHONE]" id="REGISTER_WORK_PHONE" class="form-control required" value="<?=$arResult["VALUES"]["WORK_PHONE"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_WORK_COMPANY" class="form-label">Наименование организации</label> <b>*</b>
                    <input size="30" type="text" name="REGISTER[WORK_COMPANY]" id="REGISTER_WORK_COMPANY" class="form-control required" value="<?=$arResult["VALUES"]["WORK_COMPANY"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_UF_INN" class="form-label">ИНН</label> <b>*</b>
                    <input size="30" type="text" name="REGISTER[UF_INN]" id="REGISTER_UF_INN" class="form-control required" value="<?=$arResult["VALUES"]["UF_INN"]?>" />
                </div>

            </fieldset>
        </div>
        <!-- Юр. лица -->

        <!-- Физ. лица -->
        <div class="tab registration_fiz">
            <div class="necessarily"><span>*</span> - обязательны для заполнения</div>
            <fieldset>
                <div class="mb-3">
                    <label for="REGISTER_EMAIL" class="form-label">Введите E-mail</label> <b>*</b>
                    <input type="text" class="form-control required" name="REGISTER[EMAIL]" id="REGISTER_EMAIL" value="<?=$arResult["VALUES"]["EMAIL"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_PASSWORD" class="form-label">Пароль</label><b> *</b>
                    <input size="30" type="password" name="REGISTER[PASSWORD]" class="form-control required" id="REGISTER_PASSWORD" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_CONFIRM_PASSWORD" class="form-label">Подтвердите пароль</label><b> *</b>
                    <input size="30" type="password" name="REGISTER[CONFIRM_PASSWORD]" class="form-control required" id="REGISTER_CONFIRM_PASSWORD" autocomplete="off" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_LAST_NAME" class="form-label">Фамилия</label><b> *</b>
                    <input size="30" type="text" name="REGISTER[LAST_NAME]" id="REGISTER_LAST_NAME" class="form-control required" value="<?=$arResult["VALUES"]["LAST_NAME"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_NAME" class="form-label">Имя</label><b> *</b>
                    <input size="30" type="text" name="REGISTER[NAME]" id="REGISTER_NAME" class="form-control required" value="<?=$arResult["VALUES"]["NAME"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_SECOND_NAME" class="form-label">Отчество</label><b> *</b>
                    <input size="30" type="text" name="REGISTER[SECOND_NAME]" id="REGISTER_SECOND_NAME" class="form-control required" value="<?=$arResult["VALUES"]["SECOND_NAME"]?>" />
                </div>
                <div class="mb-3">
                    <label for="REGISTER_PERSONAL_CITY" class="form-label">Город</label> <b>*</b>
                    <input size="30" type="text" name="REGISTER[PERSONAL_CITY]" id="REGISTER_PERSONAL_CITY" class="form-control required" value="<?=$arResult["VALUES"]["PERSONAL_CITY"]?>" />

                </div>
                <div class="mb-3">
                    <label for="REGISTER_PERSONAL_PHONE" class="form-label">Телефон</label><b> *</b>
                    <input size="30" type="text" name="REGISTER[PERSONAL_PHONE]" id="REGISTER_PERSONAL_PHONE" class="form-control required" value="<?=$arResult["VALUES"]["PERSONAL_PHONE"]?>" />
                </div>

            </fieldset>
        </div>
        <!-- Физ. лица -->


        <div class="checkboxes clearfix">
            <div>
                <label for="subcribed">
                    <input type="hidden" value="0" name="UF_SUBSCRIBED"/>
                    <input type="checkbox" value="1" id="subcribed" name="UF_SUBSCRIBED" checked <?/*=(isset($_POST["UF_SUBSCRIBED"]) && $_POST["UF_SUBSCRIBED"] ? ' checked' : '')*/?> /> Согласен получать информационную рассылку
                </label>
            </div>
            <?/*<div>
                <label for="confirm_document" >
                    <input type="checkbox" id="confirm_document" name="confirm_document" value="1" checked /> Согласен с условиями договора <a href="<?=$arParams["FILE_LINK"]?>" target="_blank">Ознакомится с договором</a>
                </label>
            </div>*/?>
            <div>
                <?$APPLICATION->IncludeFile("/includes/personal_validation.php")?>
            </div>
        </div>


        <?if($arResult["BACKURL"] <> ''){?>
            <input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
        <?}?>
        <input type="hidden" name="REGISTER[LOGIN]" value="<?=RandString(20)?>" />
        <input type="hidden" id="uf_jur_type" name="REGISTER[UF_JUR_TYPE]" value="0" />
        <input id="check" name="check" type="hidden" value="" />
        <input type="hidden" name="recaptcha_response" id="recaptchaResponse">
        <input type="hidden" name="ip" value="<?=\Bitrix\Main\Service\GeoIp\Manager::getRealIp()?>">
        <button name="register_submit_button" class="btn btn-blue js--agree" value="1" disabled>Зарегистрироваться</button>
        <div class="d--policy d--privacy">
            <div class="form--agreement">
                <div class="check--row">
                    <input type="checkbox" class="custom-checkbox js--check-agree" name="agree" id="user--reg"  /><label for="user--reg">Я принимаю <a href="/legal/inno_user_agreement.pdf" target="_blank">Пользовательское соглашение</a> и <a href="/legal/inno_privacy_policy.pdf" target="_blank">Политику конфиденциальности</a></label>
                </div>
            </div>
        </div>
    </form>

    <div><br/></div>

    <div>Если у Вас уже имеется учетная запись на нашем сайте, то перейдите на <a href="/auth/">страницу авторизации</a></div>
</div>
    <script>
        grecaptcha.ready(function () {
            grecaptcha.execute('<?=RE_V3_SITE_KEY?>', { action: '' }).then(function (token) {
                var recaptchaResponse = document.getElementById('recaptchaResponse');
                recaptchaResponse.value = token;
            });
        });
    </script>
<?}?>
