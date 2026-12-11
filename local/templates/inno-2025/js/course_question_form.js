$(document).ready(function() {
    $('.course-question-form .custom-checkbox').click(function() {
        const $input = $('.course-question-form .select-item');
        
        $input.prop('checked', !$input.prop('checked'));
        
        $(this).toggleClass('checked', $input.prop('checked'));
        $(this).toggleClass('unchecked', !$input.prop('checked'));
    });

    $('.course-question-form .send-button').click(function() {
        const nameInput = $('.course-question-form input.name');
        const phoneInput = $('.course-question-form input.phone');
        let reg_phone = /^(\s*)?(\+)?([- _():=+]?\d[- _():=+]?){11,14}(\s*)?$/;
        const $input = $('.course-question-form .select-item');

        const name = nameInput.val();
        let allRight = true;
        if(!name) {
            nameInput.addClass('error');
            allRight = false;
        }
        else {
            nameInput.removeClass('error');
        }

        const phone = phoneInput.val();
        if(!phone) {
            phoneInput.addClass('error');
            allRight = false;
        } else {
            if (!reg_phone.test(phone)) {
                phoneInput.addClass('error');
                allRight = false;
            }else{
                phoneInput.removeClass('error');
            }
        }

        if (!$input.prop('checked')) {
            $('.course-question-form .custom-checkbox').addClass('error');
            allRight = false;
        } else {
            $('.course-question-form .custom-checkbox').removeClass('error');
        }
    
        if(allRight !== true) {
            return;
        }
    
        $.post( "/api/educationV4/modalQuestions/", { name: name, phone: phone })
            .done(function( ) {
                $('.course-question-form .course-question-form-shade').css("height", "100%");
                $('.course-question-form .course-question-form-shade').css("opacity", "1");
            })
            /*.fail( function(xhr, textStatus, errorThrown) {
                alert(xhr.responseText);
            })*/;
    });
});