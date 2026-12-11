<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
{
    die();
}

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponent $component
 */

//one css for all system.auth.* forms
$APPLICATION->SetAdditionalCSS("/bitrix/css/main/system.auth/flat/style.css");
?>

<div class="bx-authform">
    <?if($_SESSION['REG']):?>
        <div  style="text-align: center;margin-bottom: 20px;">
            <h2>Вы успешно зарегистрированы</h2>
            <p><strong>После подтверждения администрацией, Вам будет открыт доступ к заказам на сайте.</strong></p>
        </div>
        <?unset($_SESSION['REG']);?>
    <?endif;?>

    <?
    if(!empty($arParams["~AUTH_RESULT"])):
        $text = str_replace(array("<br>", "<br />"), "\n", $arParams["~AUTH_RESULT"]["MESSAGE"]);
        ?>
        <div class="alert alert-danger"><?=nl2br(htmlspecialcharsbx($text))?></div>
    <?endif?>

    <?
    if($arResult['ERROR_MESSAGE'] <> ''):
        $text = str_replace(array("<br>", "<br />"), "\n", $arResult['ERROR_MESSAGE']);
        ?>
        <div class="alert alert-danger"><?=nl2br(htmlspecialcharsbx($text))?></div>
    <?endif?>

    <?
    if(MOBILE_APPLICATION):
        // Пока авторизация через телефон только для приложения
    ?>
        <div class="innoAuth__selectType">
            <p>Выберите вариант авторизации</p>
            <a href="/personal/">С помощью Email</a>
            <a class="active" href="/auth_sms/">С помощью SMS</a>
        </div>
    <?endif;?>

    <h3 class="bx-title"><?=GetMessage("AUTH_PLEASE_AUTH")?></h3>

    <?if($arResult["AUTH_SERVICES"]):?>
        <?
        $APPLICATION->IncludeComponent("bitrix:socserv.auth.form",
            "flat",
            array(
                "AUTH_SERVICES" => $arResult["AUTH_SERVICES"],
                "AUTH_URL" => $arResult["AUTH_URL"],
                "POST" => $arResult["POST"],
            ),
            $component,
            array("HIDE_ICONS"=>"Y")
        );
        ?>

        <hr class="bxe-light">
    <?endif?>

    <form class="js--form-auth" name="form_auth" method="post" target="_top" action="<?=$arResult["AUTH_URL"]?>" data-turbo="false">

        <input type="hidden" name="AUTH_FORM" value="Y" />
        <input type="hidden" name="TYPE" value="AUTH" />
        <?if ($arResult["BACKURL"] <> ''):?>
            <input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
        <?endif?>
        <?foreach ($arResult["POST"] as $key => $value):?>
            <input type="hidden" name="<?=$key?>" value="<?=$value?>" />
        <?endforeach?>

        <div class="bx-authform-formgroup-container">
            <div class="bx-authform-label-container"><?=GetMessage("AUTH_LOGIN")?></div>
            <div class="bx-authform-input-container">
                <input type="text" name="USER_LOGIN" maxlength="255" value="<?=$arResult["LAST_LOGIN"]?>" />
            </div>
        </div>
        <div class="bx-authform-formgroup-container">
            <div class="bx-authform-label-container"><?=GetMessage("AUTH_PASSWORD")?></div>
            <div class="bx-authform-input-container">
                <?if($arResult["SECURE_AUTH"]):?>
                    <div class="bx-authform-psw-protected" id="bx_auth_secure" style="display:none"><div class="bx-authform-psw-protected-desc"><span></span><?echo GetMessage("AUTH_SECURE_NOTE")?></div></div>

                    <script type="text/javascript">
                        document.getElementById('bx_auth_secure').style.display = '';
                    </script>
                <?endif?>
                <input type="password" name="USER_PASSWORD" maxlength="255" autocomplete="off" />
            </div>
        </div>

        <?if($arResult["CAPTCHA_CODE"]):?>
            <input type="hidden" name="captcha_sid" value="<?echo $arResult["CAPTCHA_CODE"]?>" />

            <div class="bx-authform-formgroup-container dbg_captha">
                <div class="bx-authform-label-container">
                    <?echo GetMessage("AUTH_CAPTCHA_PROMT")?>
                </div>
                <div class="bx-captcha"><img src="/bitrix/tools/captcha.php?captcha_sid=<?echo $arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" /></div>
                <div class="bx-authform-input-container">
                    <input type="text" name="captcha_word" maxlength="50" value="" autocomplete="off" />
                </div>
            </div>
        <?endif;?>

        <?if (!MOBILE_APPLICATION && $arResult["STORE_PASSWORD"] == "Y"):?>
            <div class="bx-authform-formgroup-container">
                <div class="checkbox">
                    <label class="bx-filter-param-label">
                        <input type="checkbox" id="USER_REMEMBER" name="USER_REMEMBER" value="Y" />
                        <span class="bx-filter-param-text"><?=GetMessage("AUTH_REMEMBER_ME")?></span>
                    </label>
                </div>
            </div>
        <?endif?>
        <div class="bx-authform-formgroup-container">
            <input type="submit" class="btn btn-primary js--sub" name="Login" value="<?=GetMessage("AUTH_AUTHORIZE")?>" />
        </div>
        <div class="d--policy d--privacy d--privacy-row">
            <a href="/legal/inno_user_agreement.pdf" target="_blank">Пользовательское соглашение</a>
            <span class="div">*</span>
            <a href="/legal/inno_privacy_policy.pdf" target="_blank">Политика конфиденциальности</a>
        </div>
    </form>

    <?if ($arParams["NOT_SHOW_LINKS"] != "Y"):?>
        <hr class="bxe-light">

        <noindex>
            <div class="bx-authform-link-container">
                <a href="<?=$arResult["AUTH_FORGOT_PASSWORD_URL"]?>" rel="nofollow"><b><?=GetMessage("AUTH_FORGOT_PASSWORD_2")?></b></a>
            </div>
        </noindex>
    <?endif?>

    <?if(!MOBILE_APPLICATION && $arParams["NOT_SHOW_LINKS"] != "Y" && $arResult["NEW_USER_REGISTRATION"] == "Y" && $arParams["AUTHORIZE_REGISTRATION"] != "Y"):?>
        <noindex>
            <div class="bx-authform-link-container">
                <?=GetMessage("AUTH_FIRST_ONE")?><br />
                <a href="<?=$arResult["AUTH_REGISTER_URL"]?>" rel="nofollow"><b><?=GetMessage("AUTH_REGISTER")?></b></a>
            </div>
        </noindex>
    <?endif?>

</div>

<script type="text/javascript">
    <?if ($arResult["LAST_LOGIN"] <> ''):?>
    try{document.form_auth.USER_PASSWORD.focus();}catch(e){}
    <?else:?>
    try{document.form_auth.USER_LOGIN.focus();}catch(e){}
    <?endif?>
</script>

<?php
if($_REQUEST['register'] == 'done'){
    ?><script>document.addEventListener("DOMContentLoaded", function () {
        setTimeout(() => {
            yaCounter94943930.reachGoal('registration_succeed');
            window.location.href = '/auth/';
        }, 300)
    })</script><?php
}
?>

<script>
    document.addEventListener("click", function (e) {
        var el = e.target.closest('.js--sub')
        if(!!el){
            //e.preventDefault()
            //e.stopPropagation()

            var name = document.querySelector('.bx-authform-input-container [name="USER_LOGIN"]'),
                pas = document.querySelector('.bx-authform-input-container [name="USER_PASSWORD"]')

            if(!!name && name.value.length > 2 && !!pas && pas.value.length > 2)
                yaCounter94943930.reachGoal('auth');

            //document.querySelector('.js--form-auth').submit()
        }
    })
</script>
