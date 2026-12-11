$(document).ready(function(){
	$('.element-date-show').on('click',function(e){
		e.preventDefault();
		if($(this).hasClass('s')){
			$(this).find('a').text('Раскрыть все даты');
			$(this).removeClass('s');
			$(this).parents('.element').find('table tr').each(function(index, el)
			{
				if(index>= 2) $(el).addClass('hide');
			});
		}
		else{
			$(this).parents('.element').find('table .hide').removeClass('hide');
			$(this).addClass('s');
			$(this).find('a').text('Скрыть все даты');
		}
	});

	$('.event-content .date a').on('click',function(e){
		e.preventDefault();
		var top = $(this).parents('.item').find('.element').offset().top;
		$('html, body').animate({scrollTop: top }, 'slow');
		
	});
	$('.element-info-box .btn-blue,.event-info').on('click',function(e){
		e.preventDefault();
		var event_id = $(this).data('id');
		var el_id = $(this).data('el');
		var date_id  = $(this).data('date-id');
		var ticket_id = $(this).data('ticket-id');
		var ticket_cost = $(this).data('cost');
		var access_to_shop = $(this).data('access-shop');
		let make_pdf = $(this).data('pdf');
		var that = this;
		$.confirm({
			backgroundDismiss: true,
			escapeKey: true,
			columnClass: 'col-md-6 col-md-offset-3',
			buttons: {
        		tryAgain: {
		            text: 'Отправить',
		            btnClass: 'btn-blue',
		            action: function()
		            {
		            	//return false;
		            	var msg = '';
		            	this.$content.find("[type = text][required],[type = email][required]").each(function(index, el) {
		            		if(!$(el).val().length){
		            			 msg = 'Заполните все обязательные поля';
		            		}
		            	});
		            	if(msg)
		            	{
						 	$.alert({
						 		backgroundDismiss: true,
								escapeKey: true,
								content:msg,
								title:''
						 	});
						 	return false;
		            	}
		            	var obj = this.$content.find('form').serialize();
						if(ticket_cost === 'Бесплатно' && ticket_id && make_pdf) {
							$.post('',obj,function(html){
							});
						} else {
							$.post('',obj,function(html){
								if(access_to_shop) { //если авторизован то в корзину, иначе на формление заказа
									window.location.href = '/personal/cart/';
								} else {
									//window.location.href = '/personal/cart/order/?status=new_user&fio='+fio+'&phone='+phone+'&email='+email;
									window.location.href = '/personal/cart/order/';
								}
							});
						}
		            }
		        },
		        close: {
		        	text: 'Отмена',
		        }
		    },
		    content: function () {
		        var self = this;
		        return $.post(
	        	'',
	        	{'event_id':event_id,'el_id':el_id,'date_id':date_id,'ticket_id':ticket_id,'ticket_cost':ticket_cost,'make_pdf':make_pdf},
	        	function(html)
	        	{
	        		self.setTitle('<div class="text-center">Регистрация на мероприятие '+$(that).data('title')+'</div>');
	        		self.setContent(html);
	        	});


		    },
		    onContentReady: function () {
		        // bind to events
		        var jc = this;
		        this.$content.find('form').on('submit', function (e)
		        {
		            // if the user submits the form by pressing enter in the field.
		            e.preventDefault();
		            jc.$$formSubmit.trigger('click'); // reference the button and click it
		        });
		    }
		});

	});

	$('body').on('change','[name = EVENTS\\[CITY\\]]',function(){
		$('.jconfirm-title .text-center').text("Регистрация на мероприятие "+$('[name = EVENTS\\[CITY\\]] option:selected').text());
		if($('[name = EVENTS\\[CITY\\]] option:selected').data('group') == 'Y'){
			$('.group_open').addClass('hide');
			$('.jconfirm-buttons .btn-blue').addClass('hide');
			$('.group_full').removeClass('hide');
		}
		else{
			$('.group_full').addClass('hide');
			$('.group_open').removeClass('hide');
			$('.jconfirm-buttons .btn-blue').removeClass('hide');
		}
	});
})