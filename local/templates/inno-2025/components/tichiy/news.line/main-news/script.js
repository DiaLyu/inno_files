$(function () {
    /*$('.news .news-show-more').click(function() {
        $(this).remove();
        $('.news .news-grid .news-block').removeClass('hidden');
    });	*/
    $('.body-contacts .contacts-subscribe .cs-form .custom-checkbox').click(function() {
        const $input = $(this).closest('.cs-form').find('.select-item');
        
        $input.prop('checked', !$input.prop('checked'));
        
        $(this).toggleClass('checked', $input.prop('checked'));
        $(this).toggleClass('unchecked', !$input.prop('checked'));
    });
    $('.body-contacts .contacts-info .contacts-info-map .m-form .custom-checkbox').click(function() {
        const $input = $(this).closest('.m-form').find('.select-item');
        
        $input.prop('checked', !$input.prop('checked'));
        
        $(this).toggleClass('checked', $input.prop('checked'));
        $(this).toggleClass('unchecked', !$input.prop('checked'));
    });
    $('.body-contacts .contacts-subscribe .cs-form button').click(function() {
        const emailInput = $('.body-contacts .contacts-subscribe .cs-form #subscribe-email-input');
        const $input = $('.body-contacts .contacts-subscribe .cs-form .select-item');

        const email = emailInput.val();
        if(!email) {
            emailInput.addClass('error');
            return;
        }
        else {
            emailInput.removeClass('error');
        }
        if ($input.prop('checked')) {
            $.post( "/ajax/sendMailSubscribeForm.php", { mail: email })
            .done(function( ) {
                $('.body-contacts .contacts-subscribe .cs-form').hide();
                $('.body-contacts .contacts-subscribe .cs-form-result').css('display', 'flex');
            });
        } else {
            $('.body-contacts .contacts-subscribe .cs-form .custom-checkbox').addClass('error');
        }
    });
    $('.body-contacts .contacts-info .contacts-info-map .m-form button').click(function() {
        const nameInput = 		$('.body-contacts .contacts-info .contacts-info-map .m-form #call-me-name-input');
        const phoneInput = 		$('.body-contacts .contacts-info .contacts-info-map .m-form #call-me-phone-input');
        const commentInput = 	$('.body-contacts .contacts-info .contacts-info-map .m-form #call-me-comment-input');
        const $inputPolicy = $('.body-contacts .contacts-info .contacts-info-map .m-form .policy');
        const $inputPersonal = $('.body-contacts .contacts-info .contacts-info-map .m-form .personal');

        const name = nameInput.val();
        const phone = phoneInput.val();
        const comment = commentInput.val();

        let allRight = true;
        if(!name) {
            nameInput.addClass('error');
            allRight = false;
        }
        else {
            nameInput.removeClass('error');
        }
        if(!phone) {
            phoneInput.addClass('error');
            allRight = false;
        }
        else {
            phoneInput.removeClass('error');
        }
        if (!$inputPolicy.prop('checked')) {
            $inputPolicy.closest('.m-form').find('.custom-checkbox').addClass('error');
            allRight = false;
        } else {
            $inputPolicy.closest('.m-form').find('.custom-checkbox').removeClass('error');
        }
         if (!$inputPersonal.prop('checked')) {
            $inputPersonal.closest('.m-form').find('.custom-checkbox').addClass('error');
            allRight = false;
        } else {
            $inputPersonal.closest('.m-form').find('.custom-checkbox').removeClass('error');
        }

        if(allRight !== true) {
            return;
        }

        $.post( "/ajax/sendMailContactUsForm.php/", {name: name, phone: phone, comment: comment})
            .done(function( ) {
                $('.body-contacts .contacts-info .contacts-info-map .m-form').hide();
                $('.body-contacts .contacts-info .contacts-info-map .m-form-result').css('display', 'flex');
            });
    });
});