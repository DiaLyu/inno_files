$(document).ready(function() {
    // При клике на widget-chat-item
    $('.widget-chat-item').on('click', function() {
        // Включаем видимость для widget-shadow-wrapper, widget-items-wrapper и widget-close-item
        $('.widget-shadow-wrapper, .widget-close-item').css('visibility', 'visible');
        $('.widget-items-wrapper').css('display', 'flex');
        // Выключаем видимость для widget-chat-item
        $(this).css('display', 'none');
    });

    // При клике на widget-close-item
    $('.widget-close-item').on('click', function() {
        // Выключаем видимость для widget-shadow-wrapper, widget-items-wrapper и widget-close-item
        $('.widget-shadow-wrapper, .widget-close-item').css('visibility', 'hidden');
        $('.widget-items-wrapper').css('display', 'none');
        // Включаем видимость для widget-chat-item
        $('.widget-chat-item').css('display', 'flex');
    });

    // Валидация формы
    $('#modalWidgetForm input').blur(function() {
        if ($(this).val() === '') {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    //Пользователь не сможет отправить форму, если есть невалидные поля
    $('#modalWidgetForm').submit(function(event) {
        if ($('#modalWidgetForm')[0].checkValidity() === false) {
            event.preventDefault();
            event.stopPropagation();
        }
        $('#modalWidgetForm').addClass('was-validated');
    });

    // Обработка отправки данных из модельного окна
    $(document).on('click', '.js-modalWidgetForm__send-button', function () {
        // Получить все поля таблицы
        const inputs = $("#modalWidgetForm input.form-control");
        let isValid = true;

        // Проверить каждое поле
        inputs.each(function() {
            // Если поле пустое, то добавить сообщение об ошибке
            if ($(this).val() === '') {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        let reg_phone = /^(\s*)?(\+)?([- _():=+]?\d[- _():=+]?){10,14}(\s*)?$/;
        let phone = document.querySelector('#widget_phone')

        if(!phone.value || !reg_phone.test(phone.value) || phone.value.length < 18) {
            phone.classList.add('is-invalid');
            isValid = false;
        } else {
            phone.classList.remove('is-invalid');
        }

        if (isValid) {
            let arParams = $("#modalWidgetForm").serialize();
            $.ajax({
                type: 'POST',
                url: '/ajax/sendMailFromWidgetForm.php',
                data: arParams,
                success: (data) => {
                    if (data.status == 'ok') {
                        $(".js-modalWidgetForm__close-button").click();
                        inputs.each(function() {
                            $(this).val('');
                        });
                        $('#modalSuccess').modal('show');
                    } else {
                        $(".js-modalWidget__errors").html(data.message);
                    }
                },
                headers: {
                    'Access-Control-Allow-Origin': '*',
                },
                dataType: 'json'
            });
        };
    });

    // Анимация shake
    function shakeElement() {
        var element = document.getElementById("widget-shake-anim");
        element.style.animation = "shake 0.5s";
        setTimeout(function(){
            element.style.animation = "";
        }, 500);
    }

    setInterval(shakeElement, 4000);
})