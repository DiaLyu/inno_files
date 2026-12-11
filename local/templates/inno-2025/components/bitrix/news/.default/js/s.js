$(document).ready(function() {

    /*$(document).on("click", '.cart-block .collapse-btn', function(e) {
        $('.cart-block').toggleClass('active');
        e.preventDefault();
    });*/

    $(document).mouseup(function(e) {
        if ($('.cart-block').has(e.target).length === 0) {
            $('.cart-block').removeClass('active');
        }
    });

    /*$(document).on('click', '.employeers', function() {
        $('.shortcuts .dropdown-toggle').click();
        return false;
    });*/

    $('input[type="file"]').styler();

    $('.read-more').click(function(e) {
        e.preventDefault();
        var hiddenBlock = $(this).prev('.more_hidden');
        hiddenBlock.toggleClass('visible');
        if(hiddenBlock.hasClass('visible')) {
          hiddenBlock.show(500);
          $(this).html('Скрыть');
        }else{
          hiddenBlock.hide(500);
          $(this).html('Читать еще');
        }
        return false;
    });

    $(function () {
        var link = window.location.href;
        var str0 = link.split('/')[1];
        var str1 = link.split('/')[2];
        var str2 = link.split('/')[3];
        var str3 = link.split('/')[4];
        if (str2 === 'gallery') {
            var linkBlock1 = $('.desc-tabs').find('li').eq(0);
            var linkBlock2 = $('.desc-tabs').find('li').eq(1);
            if (str3 === '#photo') {
                //linkBlock1.click();
            } else if (str3 === '#video') {
                linkBlock2.click();
            }
        };
    });

    $('.catalog-nav .catalog-btn').click(function(e) {
        e.preventDefault();
        $('.catalog-dropdown').toggleClass('hidden');
        if ($('.submenu').hasClass('active')) {
            $(this).removeClass('active');
        }
        return false;
    });

    //var cdh = $('.catalog-dropdown').outerHeight();
    //var cdmh = cdh - 264;

    //$('.submenu-wrapper').css('min-height', cdmh);

    var cat_item = $('.catalog-dropdown li');

    $('.submenu > a').hover(function(e) {
        cat_item.not($(this).parent().addClass('active')).removeClass('active');
        e.preventDefault();
    });

    var winWidth = $(window).width();

    $(".fancybox").fancybox({
        autoCenter: false,
        openEffect: 'none',
        openSpeed: 'fast',
        closeEffect: 'none',
        closeSpeed: 'fast',
        closeBtn: false,
    });

    $(".fancy").fancybox({
        autoCenter: false,
        openEffect: 'none',
        openSpeed: 'fast',
        closeEffect: 'none',
        closeSpeed: 'fast',
        closeBtn: false,
    });


    $('.submenu-wrapper').bind('mouseleave', function() {
        $('.submenu').removeClass('active');
    });

    $('.catalog-dropdown > li').bind('mouseleave', function() {
        cat_item.not($(this).parent().addClass('active')).removeClass('active');
    });

/*
    $('.search-block select').customSelect();
    $('.search-form-block select').customSelect();
    $('.order-history select').customSelect();
    $('.delivery-addr select').customSelect();
    $('.order-status-form-m select').customSelect();
    $('.oh td > select').customSelect();
    $('.new-clients .status select').customSelect();
    $('.report-status-form select').customSelect();
*/
    // Custom radio buttons
    $.fn.fancyRadio = function() {
        return $(this).each(function() {
            var p = $(this),
                    container = $('<span class="radio-container"/>'),
                    radio = $('<span class="radio"/>');

            p.find('input[type="radio"]').wrap(container);
            p.find('span.radio-container').append(radio);
            p.find('input:checked').parent()
                    .find('span.radio').addClass('selected');
            p.find('input:checked').parent().parent()
                    .find('label').addClass('selected');

            p.find('input[type="radio"]').on('click', function() {
                p.find('span.selected').removeClass('selected');
                p.find('label.selected').removeClass('selected');
                $(this).parent().find('span.radio').addClass('selected');
                $(this).parent().parent().find('label').addClass('selected');
            });
        });
    };

    $('.custom-radio').fancyRadio();
    // end Custom radio buttons

    $(document).on('click', '.take_order', function() {
        var order_id = $(this).data("id");
        $("input[name='orders[" + order_id + "]']").each(function() {
            $(this).val(1);
        });
        $(this).replaceWith('<span class="new">Мой</span>');
        return false;
    });
    $(document).on('click', '.saw_order', function() {
        var order_id = $(this).data("id");
        $("input[name='payed_orders[" + order_id + "]']").each(function() {
            $(this).val(1);
        });
        $(this).replaceWith('<span class="new">Увидел</span>');
        return false;
    });

    $(document).on('click', '.minus', function() {
        var $input = $(this).parent().parent().find('input');
        var count = parseInt($input.val()) - 1;
        count = count < 1 ? 1 : count;
        $input.val(count);
        $input.change();
        return false;
    })
    $(document).on('click', '.plus', function() {
        var $input = $(this).parent().parent().find('input');
        $input.val(parseInt($input.val()) + 1);
        $input.change();
        return false;
    })

    var buy_panel = $('.one-click-panel');
    var close = $('.close');

    $('.buy-one-click > a').click(function(e) {
        buy_panel.wrap('<div class="overlay"></div>').addClass('show');
        e.preventDefault();
    });
    close.click(function(e) {
        buy_panel.removeClass('show').unwrap('<div class="overlay"></div>');
        ;
        e.preventDefault();
    });

    $(document).mouseup(function(e) {
        if (buy_panel.hasClass('show')) {
            if (buy_panel.has(e.target).length === 0) {
                buy_panel.removeClass('show').unwrap('<div class="overlay"></div>');
            }
        }
    });

    $('.included .collapse-btn').click(function(e) {
        $('.included').toggleClass('active');
        e.preventDefault();
    });

    // order error
    $('.order-error-mess').click(function(e) {
        $('.order-error-mess').hide('slow');
        e.preventDefault();
        return false;
    });

    jQuery.validator.addMethod("cyrillic", function(value, element, param) {
        return value.match(new RegExp("." + param + "$"));
    });

    jQuery.validator.addMethod("phone", function(value, element, param) {
        return this.optional(element) || /^[0-9()\-+ ]+$/.test(value);
    });

    $('.registration').validate({
        rules: {
            'REGISTER[EMAIL]': {
                required: true,
                email: true
            },
            'REGISTER[PASSWORD]': {
                required: true
            },
            'REGISTER[CONFIRM_PASSWORD]': {
                required: true
            },
            'REGISTER[LAST_NAME]': {
                required: true,
                cyrillic: "[а-яёА-ЯЁ]+"
            },
            'REGISTER[PERSONAL_PHONE]': {
                required: true/*,
                 phone: true*/
            },
            'REGISTER[PERSONAL_CITY]': {
                required: true,
                cyrillic: "[а-яёА-ЯЁ]+"
            }
        },
        messages: {
            'REGISTER[EMAIL]': "Ошибка",
            'REGISTER[PASSWORD]': "Ошибка",
            'REGISTER[CONFIRM_PASSWORD]': "Ошибка",
            'REGISTER[LAST_NAME]': "Ошибка",
            'REGISTER[PERSONAL_PHONE]': "Ошибка",
            'REGISTER[PERSONAL_CITY]': "Ошибка"

        },
        highlight: function(element) {
            $(element).parent('div').addClass('error-row');
        },
        unhighlight: function(element) {
            $(element).parent('div').removeClass('error-row');
        }
    });

    $('.callback').validate({
        errorPlacement: function(error, element) {
            error.insertAfter(element);
        },
        rules: {
            form_text_3: {
                required: true,
                minlength: 6,
                phone: true
            },
            form_text_4: {
                required: true,
                minlength: 1
            },
            pValidate:{
                required: true,
            }
        },
        messages: {
            form_text_3: "Введите корректный номер телефона",
            form_text_4: "Напишите ваше имя",
            pValidate: "Необходимо дать согласие на обработку ваших персональных данных"
        }
    });

    $('.notfound').validate({
        errorPlacement: function(error, element) {
            if($(element).attr('name') == 'pValidate'){
                $(error).insertAfter($(element).parent());
            }
            else{
                error.insertAfter(element);
            }
        },
        rules: {
            form_text_5: {
                required: true,
                minlength: 1
            },
            form_text_6: {
                required: true,
                minlength: 6,
                phone: true
            },
            form_text_7: {
                required: true,
                email: true
            },
            form_text_8: {
                required: true,
                minlength: 3
            },
            pValidate:{
                required: true,
            }
        },
        messages: {
            form_text_5: "Напишите ваше имя",
            form_text_6: "Введите корректный номер телефона",
            form_text_7: "Введите корректный почтовый адрес",
            form_text_8: "",
            pValidate: "Необходимо дать согласие на обработку ваших персональных данных"
        }
    });

    $('.fast_order').validate({
        errorPlacement: $.noop,
        rules: {
            form_text_9: {
                required: true,
                minlength: 1
            },
            form_text_10: {
                required: true,
                minlength: 6
            },
            form_text_11: {
                required: true,
                minlength: 2
            }
        },
        messages: {
            form_text_9: "",
            form_text_10: "",
            form_text_11: ""
        }
    });

    $('.oneclick_order').validate({
        errorPlacement: $.noop,
        rules: {
            form_text_12: {
                required: true,
                minlength: 6
            },
            form_text_13: {
                required: true,
                minlength: 2
            }
        },
        messages: {
            form_text_12: "",
            form_text_13: ""
        }
    });

    $('.search-form-block form').each(function(i) {
        $(this).validate({
            errorPlacement: $.noop,
            rules: {
                q: {
                    required: true,
                    minlength: 2
                }
            },
            messages: {
                q: {
                    required: "",
                    minlength: ""
                }
            }
        });
    });

    $('.feedback').validate({
        errorPlacement: $.noop,
        rules: {
            form_text_16: {
                required: true,
                minlength: 2
            },
            form_text_17: {
                required: true,
                minlength: 7
            },
            form_text_18: {
                email: true
            },
            form_textarea_19: {
                required: true,
                minlength: 4
            }
        },
        messages: {
            form_text_16: "",
            form_text_17: "",
            form_text_18: "",
            form_textarea_19: ""
        }
    });

    $('.feedback_center').validate({
        errorPlacement: $.noop,
        rules: {
            form_text_20: {
                required: true,
                minlength: 2
            },
            form_text_21: {
                required: true,
                minlength: 7
            },
            form_text_22: {
                email: true
            },
            form_textarea_23: {
                required: true,
                minlength: 4
            }
        },
        messages: {
            form_text_20: "",
            form_text_21: "",
            form_text_22: "",
            form_textarea_23: ""
        }
    });

    $('#FAQ_FORM').validate({
        errorPlacement: $.noop,
        rules: {
            FAQ_TEXT: {
                required: true,
                minlength: 5
            }
        },
        messages: {
            FAQ_TEXT: ""
        }
    });

    $('#FAQ_FORM_ANSWER').validate({
        errorPlacement: $.noop,
        rules: {
            FAQ_ANSWER_TEXT: {
                required: true,
                minlength: 5
            }
        },
        messages: {
            FAQ_ANSWER_TEXT: ""
        }
    });


    var callback_wrapper = $('.callback-wrapper');
    var callback_btn = $('.callback-btn');
    var callback_link = $('.callback-link');
    var callback_link2 = $('.service-links a.call');
    var close_call_btn = $('.callback-wrapper a.close');
    callback_btn.click(function(e) {
        callback_wrapper.addClass('open');
        $(".overlay").addClass("callback");
        $(".overlay").show();
        callback_btn.hide();
        e.preventDefault();
    });

    callback_link.click(function(e) {
        callback_btn.click();
        e.preventDefault();
    });
    callback_link2.click(function(e) {
        callback_btn.click();
        e.preventDefault();
    });

    close_call_btn.click(function(e) {
        callback_wrapper.removeClass('open');
        callback_btn.show();
        $(".overlay.callback").removeClass("callback");
        $(".overlay").hide();
        e.preventDefault();
    });
    $(document).on('click', ".overlay.callback", function() {
        close_call_btn.click();
    })


    var notfound_wrapper = $('.notfound-wrapper');
    var notfound_btn = $('.notfound-btn');
    var notfound_link = $('.notfound-link');
    var close_notfound_btn = $('.notfound-wrapper a.close');

    notfound_btn.click(function(e) {
        notfound_wrapper.addClass('open');
        $(".overlay").addClass("notfound");
        $(".overlay").show();
        notfound_btn.hide();
        e.preventDefault();
    });
    $(".help-block a").click(function() {
        notfound_btn.click();
        return false;
    });
    notfound_link.click(function(e) {
        notfound_btn.click
        e.preventDefault();
    });

    close_notfound_btn.click(function(e) {
        notfound_wrapper.removeClass('open');
        notfound_btn.show();
        $(".overlay.notfound").removeClass("notfound");
        $(".overlay").hide();
        e.preventDefault();
    });
    $(document).on('click', ".overlay.notfound", function() {
        close_notfound_btn.click();
    });
    var consultant_wrapper = $('.consultant-wrapper');
    var consultant_btn = $('.consultant-btn');


    var callback_phone = $('.callback_phone');
    var close_phone_btn = $('.callback_phone a.close');

    $(document).on('click', "a.find-price", function() {
        callback_btn.click();
        return false;
    })
    close_phone_btn.click(function() {
        callback_phone.fadeOut(300);
        $(".overlay.phone").removeClass("phone");
        $(".overlay").hide();
    });
    $(document).on('click', ".overlay.phone", function() {
        close_phone_btn.click();
    });
    $(document).on('click', ".find-price-btn", function(e) {
        callback_phone.fadeIn(300);
        $(".overlay").addClass("phone");
        $(".overlay").show();
        e.preventDefault();
        return false;
    });
    // Carousels

    $('.first-slider1').bxSlider({
        maxSlides: 1,
        moveSlides: 1,
        pager: false,
        controls: true,
        slideMargin: 20,
        auto: true,
        pause: 5000,
        slideWidth: 1128,
        mode: 'fade'
    });

    var w_w = $(window).width();

    if (w_w < 1366) {
        $('.second-slider').bxSlider({
            minSlides: 3,
            maxSlides: 4,
            slideWidth: 170,
            slideMargin: 10,
            moveSlides: 1,
            pager: false,
            controls: true
        });
        $('.third-slider').bxSlider({
            minSlides: 3,
            maxSlides: 4,
            slideWidth: 170,
            slideMargin: 10,
            moveSlides: 1,
            pager: false,
            controls: true
        });
    } else {
        $('.second-slider').bxSlider({
            minSlides: 3,
            maxSlides: 5,
            slideWidth: 170,
            slideMargin: 10,
            moveSlides: 1,
            pager: false,
            controls: true
        });
        $('.third-slider').bxSlider({
            minSlides: 3,
            maxSlides: 5,
            slideWidth: 170,
            slideMargin: 10,
            moveSlides: 1,
            pager: false,
            controls: true
        });
    }
    ;

    $('.fourth-slider').bxSlider({
        minSlides: 3,
        maxSlides: 4,
        slideWidth: 180,
        slideMargin: 10,
        moveSlides: 1,
        pager: false,
        controls: true
    });

    /* ----------------------- */

    $('.recommended').bxSlider({
        minSlides: 3,
        maxSlides: 5,
        slideWidth: 190,
        slideMargin: 30,
        moveSlides: 1,
        pager: false,
        controls: true
    });

    $('.recently-card').bxSlider({
        minSlides: 3,
        maxSlides: 5,
        slideWidth: 190,
        slideMargin: 30,
        moveSlides: 1,
        pager: false,
        controls: true
    });

    $('.recommended-cart').bxSlider({
        minSlides: 2,
        maxSlides: 4,
        slideWidth: 180,
        slideMargin: 10,
        moveSlides: 1,
        pager: false,
        controls: true
    });
    $('.recently-cart').bxSlider({
        slideWidth: 180,
        slideMargin: 20,
        moveSlides: 1,
        pager: false,
        controls: true
    });


    $('.change-link').click(function(e) {
        $(this).parent('.current-info').addClass('hide');
        $('.change-info').addClass('show');
        e.preventDefault();
    });

    var d_radio_btn = $('.delivery-method form input[name="delivery-method"]');
    var d_radio_wrap = $('.delivery-method form .row');

    d_radio_btn.on('click', function() {
        d_radio_wrap.removeClass('show');
        if ($(this).prop('checked')) {
            $(this).parent().parent().addClass('show');
        }
    });

    var heights = [];

    $('.section-product').each(function(indx, element) {
        heights.push($(element).height());
        if ($(this).height() > 36) {
            $(this).parent().append('<a href="#" class="more">ещё</a>');
        }

    });

    $('.section-product-wrapper .more').click(function() {
        var btnText = $(this).text();
        if (btnText === 'ещё') {
            $(this).text('свернуть');
            $(this).parent().addClass('open');
        } else {
            $(this).text('ещё');
            $(this).parent().removeClass('open');
        }
        return false;
    });

    /******basket******/
    $(document).on('click', ".ajax_buy", function() {
        putInBasket($(this).data("id"));
        return false;
    });

    $(document).on('click', ".put_in_basket", function() {
        console.log('.put_in_basket');
        putInBasket($(this).data("id"));

       // if (!$(this).hasClass('in_basket')) {
            $('.buy-modal .name-el').text($(this).parents('.product-list-item').find('.col-2').text());
            $('.buy-modal').show();
        //}

        if ($(this).hasClass('into-cart') || $(this).hasClass('cart')) {
            $(this).addClass('in_basket')
        }
        return false;
    });

    $(document).on('click', ".put_in_basket_quantity", function() {
        console.log(".put_in_basket_quantity");
        putInBasket($(this).data("id"), $("#item_quantity").val());
        return false;
    });

    $(document).on('click', ".put_in_basket_control", function() {
        var qnt = $(this).closest('tr').find(".js-quantity").val();
        putInBasket($(this).data("id"), qnt);
        $('.buy-modal .name-el').text($(this).parents('.product-list-item').find('.col-2').text());
        $('.buy-modal').show();
        return false;
    });

    $(document).on("click", ".remove-from-basket", function() {
        var id = $(this).data('id');
        $.post('/ajax/delete_item.php', {'id': id}, function() {
            UpdateBasket();
        });
        return false;
    });

    // Путин - корзина
    function putInBasket(id, quantity) {
        console.log('putInBasket function');
        quantity = quantity || 1;
        $.post("/ajax/addtobasket.php", {"id": id, "quantity": quantity}, function() {
            UpdateBasket();
        })
    }
    function UpdateBasket() {
        open = $('.cart-block').hasClass('active');
        open = open ? 1 : 0;
        $.post("/ajax/topbasket.php", {"BASKET_OPEN": open}, function(data) {
            $(".cart-wrapper").html(data);
            //$("#basket_top_block a").attr('href','/personal/cart/');
        });
    }


    function mySubmitForm(submit) {
        submit = submit || 0;
        var form = $('#ORDER_FORM');
        if (submit) {
            $('#confirmorder', form).val('Y');
        } else {
            $('#confirmorder', form).val('N');
        }

        $.ajax({
            type: "POST",
            url: form.attr("action"),
            data: form.serialize(),
            success: function(data) {
                $('#order_form_content').html(data);
                //mb delete this
                $('.recommended').bxSlider({
                    minSlides: 3,
                    maxSlides: 5,
                    slideWidth: 190,
                    slideMargin: 30,
                    moveSlides: 1,
                    pager: false,
                    controls: true
                });
            }
        });
    }

    $('.middle').on('change', '.catalog_item_quantity', function() {
        if (parseInt($(this).val() <= 0)) {
            $(this).val(1);
        }
        $.post('/ajax/changeitemsquantity.php', {
            'id': $(this).data('id'),
            'quantity': $(this).val()
        }, function() {
            mySubmitForm();
            UpdateBasket();
        });
    })

    $('.middle').on('click', '.label-link-wrapper .del', function() {
        var id = $(this).attr('href').substr(1);
        $.post('/ajax/delete_item.php', {
            'id': id
        }, function() {
            mySubmitForm();
            UpdateBasket();
        });
        return false;
    })

    $('.middle').on('change', '.bx_section.cart_delivery input[type=radio]', function() {
        mySubmitForm();
    })

    $('.middle').on('change', '.bx_section.cart_paysystem input[type=radio]', function() {
        mySubmitForm();
    })
    /******end basket******/

    $(document).on('click', "#make_my_order", function() {
        mySubmitForm(1);
        return false;
    });

    $(".text select, .question-block .splash-block select").customSelect();
    $(".question-block .splash-link").click(function(){
      $(".splash-block").fadeIn(300);
      $(".overlay").fadeIn(300);
      return false;
    });
    $(".question-block .splash-link-answer").click(function(){
      var form_block = $(".splash-block-admin");
      var answer_id = $(this).data('id');
      $("input[name='FAQ_ANSWER_ID']", form_block).val(answer_id);
      $(".splash-block-admin").fadeIn(300);
      $(".overlay").fadeIn(300);
      return false;
    });
    $(document).on("click", ".overlay, .question-block .splash-block .close", function(){
      $(".overlay").fadeOut(300);
      $(".question-block .splash-block").fadeOut(300);
      return false;
    });
    $(document).on("click", ".overlay, .question-block .splash-block-admin .close", function(){
      $(".overlay").fadeOut(300);
      $(".question-block .splash-block-admin").fadeOut(300);
      return false;
    });

    $(document).on("click", ".showhide-link a", function (){
      parentBlock = $(this).parent();
      $('.answer', parentBlock).slideToggle(300);
      return false;
    });


    $('.cart-block-wrapper .addtocart .buy-btn, .slide-description .buy-btn').click(function() {
        if (!$(this).hasClass('red')) {
            $(this).addClass('red').find('span').text('Добавить');
            $('.buy-modal').show();
        }
    });

    $('.buy-modal .close').click(function() {
        $(this).parent('.buy-modal').hide();
    });

    $(document).mouseup(function(e) {
        if ($('.buy-modal').has(e.target).length === 0) {
            $('.buy-modal').hide();
        }
    });

    recalcHeights();
    $(".registration-wrapper form[class*='registration']").hide();
    $(".switcher .loyer, .switcher .loyer a").click(function(e){
        e.preventDefault();
        $(".registration-wrapper form").fadeOut(300, function(){$("form.registration_jur").fadeIn(300);});
        return false;
    });
    $(".switcher .private, .switcher .private a").click(function(e){
        e.preventDefault();
        $(".registration-wrapper form").fadeOut(300, function(){$("form.registration_fiz").fadeIn(300)});
        return false;
    });

    $('ul.desc-tabs').on('click', 'li:not(.current)', function(e) {
        $(this).addClass('current').siblings().removeClass('current');
        $(this).parents('div.desc-tabs-wrapper').find('div.box').eq($(this).index()).fadeIn(150).siblings('div.box').hide();
        e.preventDefault();
    }).on('click', 'li.current', function(e){
        $(this).removeClass('current');
        $(this).parents('div.desc-tabs-wrapper').find('div.box').hide();
        e.preventDefault();
    });

    $('ul.client-tabs').on('click', 'li:not(.current)', function(e) {
        $(this).addClass('current').siblings().removeClass('current');
        $(this).parents('div.client-tab-wrapper').find('div.box').eq($(this).index()).fadeIn(150).siblings('div.box').hide();
        e.preventDefault();
    }).on('click', 'li.current', function(e){
        $(this).removeClass('current');
        $(this).parents('div.client-tab-wrapper').find('div.box').hide();
        e.preventDefault();
    });

    $('ul.desc-tabs.gallery').on('click', 'li:not(.current)', function(e) {
        $(this).addClass('current').siblings().removeClass('current')
            .parents('div.desc-tab-wrapper').find('div.box').eq($(this).index()).fadeIn(150).siblings('div.box').hide();
        e.preventDefault();
        return false;
    });

    $('.img-wrapper a:nth-child(3n+3)').addClass('clear');

    $('.img-wrapper a').fancybox({
        padding: 0,
        nextEffect: 'fade',
        prevEffect: 'fade',
        wrapCSS: 'gallery',
        beforeShow: function() {
            $('.fancybox-overlay').addClass('bg');
        }

    });

    $(".orders-table input[type=checkbox]").change(function() {
      var block = $(this).parent().next().find("div.time");
      if($(this).is(':checked')){
        block.show();
      }else{
        block.hide();
      }
    });

    $(".orders-table .add_file").click(function(){
      parent = $(this).parents(".row");
      parent.clone().insertAfter(parent);
      return false;
    });

    //выключаем работу некоторых ссылок
    /*$('.log.private, #dLabel1, a[href*="register=yes"]').click(function() {
        return false;
    });*/

    $(document).on("click", ".add2favourite", function (){
      div = $(this).parent();
      $.post("/ajax/add2favourite.php", {"id": $(this).data("id")}, function(data){
        if (data == "ok") $(div).html("<a href='/personal/favourite/'><img title='В избранном' src='/img/star-icon-gray.png' width='16'></a>");
      });
      return false;
    });

    $(document).on("click", "#deleteFromFav", function (){
      div = $(this).parent().parent();
      $.post("/ajax/deleteFromFavourite.php", {"id": $(this).data("id")}, function(data){
        if (data == "ok") $(div).remove();
      });
      return false;
    });
});


//make heights of cells equal in catalog table
var throttleTimeout;

function recalcHeights() {
    $(".product-list-item").each(function() {
        heightsSI = $(this).children("div:not(.product-list-subitem)").map(function() {
            return $(this).height();
        }).get();
        maxHeightSI = Math.max.apply(null, heightsSI);
        $(this).children("div:not(.product-list-subitem)").css("min-height", maxHeightSI);
    });
}

$(window).resize(function() {
    if (!throttleTimeout) {
        throttleTimeout = setTimeout(
            function() {
                recalcHeights();
                throttleTimeout = null;
            },
            500
        );
    }
});



function setHeight($el, inline, add){
  var h = 0;
  var breakpoint = 1200;

  //if($(window).outerWidth() <= breakpoint) return;

  for(var i=0; i < $el.length; i++){
      if(i>0 && i%inline == 0){
        var begin = i-inline,
            end = i;

        if(add > 0){
          h += add;
        }

        $el.slice(begin, end).css('height', h);
        h=0;
      }
      var $curel = $el.eq(i);

      if($curel.outerHeight() > h){
        h = $curel.outerHeight();
      }
    }

    var length = $el.length,
        begin = length - (length%inline),
        end = length;
        h = 0;

    if(begin == end){
      begin = length - inline;
    }

    for(var i=begin; i < end; i++){
      var $curel = $el.eq(i);

      if($curel.outerHeight() > h){
        h = $curel.outerHeight();
      }
    }
    if(add > 0){
      h += add;
    }
    $el.slice(begin, end).css('height', h);

  /*if(inline >= $el.length){
    $el.css('height', h);
  }
  else{

  }*/
}
