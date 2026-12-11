$(function(){
    $(document).on("click",".registration-wrapper .switcher A",function(){
        $(".registration-wrapper .tab").hide();
        $("."+$(this).data('target')).show();
        $(".registration-wrapper .switcher A").removeClass("active");
        $(this).addClass('active');
        return false;
    });
})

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

        /*if($('.registration-wrapper form [name = pValidate]:checked').length == 0){
            errors[errors.length] = '<span style="color: red">Необходимо дать согласие на обработку ваших персональных данных</span><br>';
        }*/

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
            if(($(form+"#REGISTER_PASSWORD").val() != $(form+"#REGISTER_CONFIRM_PASSWORD").val()) && $(form+"#REGISTER_PASSWORD").val()!="" && $(form+"#REGISTER_CONFIRM_PASSWORD").val()!="") {
                errors[errors.length] = '<span style="color: red">Введенные пароли не совпадают</span><br>';
            }
            if($(form+"#REGISTER_PASSWORD").val().length<6 && $(form+"#REGISTER_CONFIRM_PASSWORD").val().length<6) {
                errors[errors.length] = '<span style="color: red">Пароль должен быть более 6 символов</span><br>';
            }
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
