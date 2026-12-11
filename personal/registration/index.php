<?
//define("NEED_AUTH", true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Регистрация нового пользователя");
global $USER;
if(!CSite::InGroup(array(1, 9))) {
    LocalRedirect('/personal/');
}
CJSCore::Init(array("fx"));

if($_REQUEST['REGISTER']) {
	$md5 = md5($_REQUEST['REGISTER']['EMAIL']);
	$user = new CUser;
	$arFields = Array(
	  "LID"               => "ru",
	  "ACTIVE"            => "N",
	  "PASSWORD"          => $md5,
	  "CONFIRM_PASSWORD"  => $md5,
	  "GROUP_ID"          => array(3,4,5),
	  "LOGIN"             => $_REQUEST['REGISTER']['EMAIL'],
	);
	$arFields = array_merge($arFields, $_REQUEST['REGISTER']);
	$ID = $user->Add($arFields);
	if (intval($ID) > 0) {
		$confirmLink = 'https://'.SITE_SERVER_NAME.'/auth/confirm/?user='.$ID.'&code='.$md5;
		$arEventFields = array(
			'NAME'          => $_REQUEST['REGISTER']['NAME'],
			'LAST_NAME'     => $_REQUEST['REGISTER']['LAST_NAME'],
			'LINK'          => $confirmLink,
			'EMAIL'         => $_REQUEST['REGISTER']['EMAIL'],
            'MANAGER_EMAIL' => $USER->GetEmail()
		);
		//Выводим результат регистрации
        //pref($arEventFields);
	 	if(CEvent::Send(338, "s1", $arEventFields, 'N', 116)){
	  	echo '<span class="text-success font-weight-bold h4">Пользователь успешно зарегистрирован!</span>';
	  }
	}
	else
	  echo $user->LAST_ERROR;
}

?>
<script>
    $(function()
    {
        $("#REGISTER_WORK_PHONE").mask("+7 (000) 000-00-00");
        $("#REGISTER_PERSONAL_PHONE").mask("+7 (000) 000-00-00");
        $("#REGISTER_UF_INN").mask("0000000000000000000000");
        $("#REGISTER_UF_KPP").mask("0000000000000000000000");
        $("#REGISTER_UF_BIK").mask("0000000000000000000000");
        $("#REGISTER_UF_RS_NUM").mask("0000000000000000000000");
        $("#REGISTER_UF_OGRN").mask("00000000000000000000000");

        if($('.error-message').length > 0){
            if($('.error-message').is('.juridical')){
                $('.registration_jur').show();
                $(".registration_fiz").hide();
            }
            else{
                $('.registration_fiz').show();
                $(".registration_jur").hide();
            }
        }

        var $reg_fiz = $(".registration_fiz");
        var $reg_jur = $(".registration_jur");

        $(".switcher .loyer, .switcher .loyer a").click(function(e){
            e.preventDefault();
            $('.private').removeClass('active');
            $('.loyer').addClass('active');
            $reg_fiz.fadeOut(300, function(){$reg_jur.fadeIn(300);});
            return false;
        });
        $(".switcher .private, .switcher .private a").click(function(e){
            e.preventDefault();
            $('.loyer').removeClass('active');
            $('.private').addClass('active');
            $reg_jur.fadeOut(300, function(){$reg_fiz.fadeIn(300);});
            return false;
        });

        $("button[name='register_submit_button']").click(function()
        {

            if($(".registration_jur").css("display") == "none"){
                var form = ".registration_fiz ";
                var type = 'fiz';
            }
            else{
                var form = ".registration_jur ";
                var type = 'jur';
                $("#uf_jur_type").val(1);
            }

            $(".error-message").html('');
            errors = [];

            $(form+" .required").each(function(){
                if ($(this).val() == "") {
                    name = $(this).parent().find("label").text();
                    if(name)
                        errors[errors.length] = '<span style="color: red">Необходимо заполнить поле "'+name+'"</span><br>';
                }
            });

            if(errors.length>0)
            {
                for(i=0; i<errors.length; i++) {
                    $(".error-message").append(errors[i]);
                }

                $('body,html').animate({
                        scrollTop: 200
                    }, 500);
                return false;
            }
            else
            {
                if(!/.+@.+\..+/i.test($(form+"#REGISTER_EMAIL").val())) {
                    errors[errors.length] = '<span style="color: red">Неверный формат Email</span><br>';
                }

                if(errors.length>0){
                    for(i=0; i<errors.length; i++) {
                        $(".error-message").append(errors[i]);
                    }

                    $('body,html').animate({
                            scrollTop: 200
                        }, 500);
                    return false;
                }
                else{
                    if(type == "fiz")
                        $(".registration_jur").remove();
                    else
                        $(".registration_fiz").remove();

                    $(form).submit();
                }

            }

        });
    });
</script>
<p>После заполнения формы на указанную почту клиента и Вам будет выслана ссылка, по которой будет предложено установить пароль. Сразу после установки пароля клиент сможет начать пользоваться системой заказов.</p>
<div class="registration-wrapper">

    <div class="error-message <?=($arResult['Juridical']) ? 'juridical' : ''?>">
    <?if(is_array($arResult["ERRORS"]) && count($arResult["ERRORS"]) > 0):?>
        <?foreach ($arResult["ERRORS"] as $key => $error){
            echo $error;
        }?>
    <?endif;?>
    </div>

    <div class="reg_info">
      <?$APPLICATION->IncludeComponent("bitrix:main.include","",Array(
              "AREA_FILE_SHOW" => "file",
              "PATH" => SITE_DIR."includes/reg_info.php"
          )
      );?>
    </div>

    <div class="switcher">
        <div class="tab loyer"><a href="#">Зарегистрировать как юридическое лицо</a></div>
        <div class="tab private active"><a href="#">Зарегистрировать как физическое лицо</a></div>
    </div>

    <form method="post" name="regform">

        <!-- Юр. лица -->
        <div class="registration_jur">
            <div class="necessarily"><span>*</span> - обязательны для заполнения</div>

            <fieldset>
                <div class="mb-3">
                    <label for="REGISTER_EMAIL" class="form-label">E-mail <b>*</b></label>
                    <input type="text" class="form-control required" name="REGISTER[EMAIL]" id="REGISTER_EMAIL" value="<?=$arResult["VALUES"]["EMAIL"]?>" />
                </div>

                <div class="mb-3">
                    <label for="REGISTER_LAST_NAME" class="form-label">Фамилия <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[LAST_NAME]" id="REGISTER_LAST_NAME"
                           value="<?=$arResult["VALUES"]["LAST_NAME"]?>" />
                </div>

                <div class="mb-3">
                    <label for="REGISTER_NAME" class="form-label">Имя <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[NAME]" id="REGISTER_NAME"
                           value="<?=$arResult["VALUES"]["NAME"]?>" />
                </div>


                <div class="mb-3">
                    <label for="REGISTER_SECOND_NAME" class="form-label">Отчество <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[SECOND_NAME]" id="REGISTER_SECOND_NAME"
                           value="<?=$arResult["VALUES"]["SECOND_NAME"]?>" />
                </div>


                <div class="mb-3">
                    <label for="REGISTER_WORK_PHONE" class="form-label">Телефон <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[WORK_PHONE]" id="REGISTER_WORK_PHONE"
                           value="<?=$arResult["VALUES"]["WORK_PHONE"]?>" />
                </div>

                <div class="mb-3">
                    <label for="REGISTER_WORK_COMPANY" class="form-label">Наименование организации <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[WORK_COMPANY]" id="REGISTER_WORK_COMPANY"
                           value="<?=$arResult["VALUES"]["WORK_COMPANY"]?>" />
                </div>

                <div class="mb-3">
                    <label for="REGISTER_UF_INN" class="form-label">ИНН <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[UF_INN]" id="REGISTER_UF_INN"
                           value="<?=$arResult["VALUES"]["UF_INN"]?>" />
                </div>
            </fieldset>
        </div>
        <!-- Юр. лица -->

        <!-- Физ. лица -->
        <div class="registration_fiz">
            <div class="necessarily"><span>*</span> - обязательны для заполнения</div>
            <fieldset>
                <div class="mb-3">
                    <label for="REGISTER_EMAIL" class="form-label">E-mail <b>*</b></label>
                    <input type="text" class="form-control required" name="REGISTER[EMAIL]" id="REGISTER_EMAIL" value="<?=$arResult["VALUES"]["EMAIL"]?>" />
                </div>

                <div class="mb-3">
                    <label for="REGISTER_LAST_NAME" class="form-label">Фамилия <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[LAST_NAME]" id="REGISTER_LAST_NAME"
                           value="<?=$arResult["VALUES"]["LAST_NAME"]?>" />
                </div>

                <div class="mb-3">
                    <label for="REGISTER_NAME" class="form-label">Имя <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[NAME]" id="REGISTER_NAME"
                           value="<?=$arResult["VALUES"]["NAME"]?>" />
                </div>

                <div class="mb-3">
                    <label for="REGISTER_SECOND_NAME" class="form-label">Отчество <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[SECOND_NAME]" id="REGISTER_SECOND_NAME"
                           value="<?=$arResult["VALUES"]["SECOND_NAME"]?>" />
                </div>

                <div class="mb-3">
                    <label for="REGISTER_PERSONAL_PHONE" class="form-label">Телефон <b>*</b></label>
                    <input type="text" class="form-control required"
                           name="REGISTER[PERSONAL_PHONE]" id="REGISTER_PERSONAL_PHONE"
                           value="<?=$arResult["VALUES"]["PERSONAL_PHONE"]?>" />
                </div>



            </fieldset>
        </div>
        <!-- Физ. лица -->
        <input type="hidden" id="uf_jur_type" name="REGISTER[UF_JUR_TYPE]" value="0" />
        <input id="check" name="check" type="hidden" value="" />
        <div class="d--policy d--privacy d--privacy-row">
            <p>Нажимая «Зарегистрировать», вы соглашаетесь с <a href="/legal/inno_privacy_policy.pdf" target="_blank">Политикой конфиденциальности</a>.</p>
        </div>
        <div class="text-center">
           <button onclick="document.getElementById('check').value = 'secretcode';" name="register_submit_button" class="btn btn-blue" value="1">
           Зарегистрировать</button>
        </div>
    </form>

</div>
<?/*}*/?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
