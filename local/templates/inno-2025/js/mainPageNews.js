$(function () {	
	/*$('.news .news-show-more').click(function() {
		$(this).remove();
		$('.news .news-grid .news-block').removeClass('hidden');
	});	*/
	$('.body-contacts .contacts-subscribe .cs-form button').click(function() {
		const emailInput = $('.body-contacts .contacts-subscribe .cs-form #subscribe-email-input');
		const email = emailInput.val();
		if(!email) {
			emailInput.addClass('error');
			return;
		}
		else {
			emailInput.removeClass('error');
		}

		$.post( "/ajax/sendMailSubscribeForm.php", { mail: email })
		  .done(function( ) {
			$('.body-contacts .contacts-subscribe .cs-form').hide();
			$('.body-contacts .contacts-subscribe .cs-form-result').css('display', 'flex');
		  });
		
	});
	$('.body-contacts .contacts-info .contacts-info-map .m-form button').click(function() {
		const nameInput = 		$('.body-contacts .contacts-info .contacts-info-map .m-form #call-me-name-input');
		const phoneInput = 		$('.body-contacts .contacts-info .contacts-info-map .m-form #call-me-phone-input');
		const commentInput = 	$('.body-contacts .contacts-info .contacts-info-map .m-form #call-me-comment-input');
		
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

		let reg_phone = /^(\s*)?(\+)?([- _():=+]?\d[- _():=+]?){10,14}(\s*)?$/;

		if(!phone || !reg_phone.test(phone) || phone.length < 18) {
			phoneInput.addClass('error');
			allRight = false;
		}
		else {
			phoneInput.removeClass('error');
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