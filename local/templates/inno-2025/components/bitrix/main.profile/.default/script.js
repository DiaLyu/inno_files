$(document).ready(function () {
    /*var $form = $(".bx-auth-profile form");

    $.validator.addMethod("pValidate", $.validator.methods.required, "Необходимо дать согласие на обработку ваших персональных данных");

    $form.validate({
        rules: {
            pValidate: "pValidate"
        },
        errorPlacement: function(error, element) {
            if(element.is('[name="pValidate"]')){
                error.css({
                    color: 'red',
                'font-weight': 'normal',
                'font-size': 'smaller'
            });

                element.parent("label").after(error);
            }
      }
    });*/


    $('.bx-auth-profile form').validate({
        errorPlacement: function (error, element) {
            if ($(element).attr('name') == 'pValidate') {
                $(error).insertAfter($(element).parent());
            } else {
                error.insertAfter(element);
            }
        },
        rules: {
            pValidate: {
                required: true
            }
        },
        messages: {
            pValidate: "Необходимо дать согласие на обработку ваших персональных данных"
        }
    });

    $('[name="deleteProfile"]').click(function (e) {
        e.preventDefault();
        let isDeleteProfile = confirm('Вы точно хотите удалить профиль и всю информацию в нём?');
        if (isDeleteProfile === true) {
            let data = {
                sessid: BX.message('bitrix_sessid'),
                id: $(this).val()
            };

            $.post('/api/user/delete/', data, function (response) {
                if (response.status == 'success') {
                    alert(response.data.message);
                    window.location.reload();
                } else {
                    if (response.status == 'error') {
                        let message = '';
                        response.errors.forEach(function (elem, index) {
                            message = message + '\n' + elem.message
                        })
                        alert(message);
                    } else {
                        alert('Неизвестная ошибка. Профиль не удален!');
                    }
                }
            });
        }
    });

});