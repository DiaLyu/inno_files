const globalContextInno22 = {}; // Глобальный контекст

function appCheckImageSrc() {
    const images = document.querySelectorAll('img[data-src]');
    const width = window.innerWidth || document.documentElement.clientWidth;

    images.forEach(img => {
        if (width <= 767) { // Предположим, что мобильная версия начинается на экранах меньше 768px
            img.src = img.getAttribute('data-src');
        } else {
            img.src = img.getAttribute('src');
        }
    });
}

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
function animateToBasket(element, appendElement = false){
    /*
    let activeLink = $(element);
    activeLink = activeLink.eq(0);

    if(!appendElement){
        appendElement = $(".catalog-element");
    }

    let animatedItem = activeLink.clone()
        .css({
            'position' : 'absolute',
            'z-index' : '100',
            'max-width' : '200px',
            'top' : activeLink.offset()['top'],
            'left' : activeLink.offset()['left'],
        })
        .appendTo(appendElement);

    let basket = $(".header-contacts__text-cart-clear");

    animatedItem.animate({
        top: basket.offset()['top'],
        left: basket.offset()['left'],
        opacity: 0,
        width: basket.innerWidth()
    },1000, function(){
        $(this).remove();
    });

     */
}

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

    /*$('.submenu > a').hover(function(e) {
        cat_item.not($(this).parent().addClass('active')).removeClass('active');
        e.preventDefault();
    });*/

    var winWidth = $(window).width();

    Fancybox.bind('.fancybox', {});

    Fancybox.bind('.fancy', {});


    $('html:not(.mobile) .submenu').bind('mouseenter', function() {
        $(this).addClass('active');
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
    //$('.order-history select').customSelect();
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
        let qnt = 1;
        if($(this).hasClass('js-filter-sku')) {
            qnt = $(this).closest('.catalog-element-order-cell').find(".js-quantity").val();
        } else {
            qnt = $(this).closest('tr').find(".js-quantity").val();
        }

        putInBasket($(this).data("id"),qnt);
        animateToBasket(this);

        // if (!$(this).hasClass('in_basket')) {
        //$('.buy-modal .name-el').text($(this).parents('.product-list-item').find('.col-2').text());
        //$('.buy-modal').show();
        //}

        if ($(this).hasClass('into-cart') || $(this).hasClass('cart')) {
            $(this).addClass('in_basket')
        }

        AT.BASKET.tools.startCollect()

        return false;
    });

    $(document).on('click', ".put_in_basket_quantity", function() {
        putInBasket($(this).data("id"), $("#item_quantity").val());
        return false;
    });

    $(document).on('click', ".put_in_basket_control", function() {
        if($(this).hasClass('js-filter-sku')) {
            var qnt = $(this).closest('.catalog-element-order-cell').find(".js-quantity").val();
        } else {
            var qnt = $(this).closest('tr').find(".js-quantity").val();
        }

        /*if($('body').hasClass('mobile')){
            qnt = $(this).closest('tr').prev().find(".js-quantity").val();
        }*/

        putInBasket($(this).data("id"), qnt);
        animateToBasket(this);
        //$('.buy-modal .name-el').text($(this).parents('.product-list-item').find('.col-2').text());
        //$('.buy-modal').show();

        AT.BASKET.tools.startCollect()

        return false;
    });

    $("body").on("click", ".remove-from-basket", function() {
        var id = $(this).data('id');
        $.post('/ajax/delete_item.php', {'id': id}, function() {
            UpdateBasket();
        });

        AT.BASKET.tools.startCollect()

        return false;
    });

    // Путин - корзина
    function putInBasket(id, quantity) {
        quantity = quantity || 1;
        $.post("/ajax/addtobasket.php", {"id": id, "quantity": quantity}, function() {
            UpdateBasket();
        })

        $("a[data-id="+id+"]").css("background","#40bd43").css("color","white").css("border-color","#40bd43");

    }
    function UpdateBasket() {
        let open = $('.cart-block').hasClass('active') ? 1 : 0;
        let url = "/ajax/topbasket.php";

        $.post(url, {"BASKET_OPEN": open}, function(data) {
            $(".cart-wrapper").html(data);
            //$("#basket_top_block a").attr('href','/personal/cart/');
        });

        AT.BASKET.tools.startCollect()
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

    //$(".text select, .question-block .splash-block select").customSelect();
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
    var $reg_fiz = $(".registration_fiz");
    var $reg_jur = $(".registration_jur");

    $(".switcher .loyer, .switcher .loyer a").click(function(e){
        e.preventDefault();
        $reg_fiz.fadeOut(300, function(){$reg_jur.fadeIn(300);});
        return false;
    });
    $(".switcher .private, .switcher .private a").click(function(e){
        e.preventDefault();
        $reg_jur.fadeOut(300, function(){$reg_fiz.fadeIn(300)});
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

    Fancybox.bind('.img-wrapper a', {});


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
            return $(this).outerHeight();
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



function ContinuousGallery(selector, buttonsContainerSelector) {
    const _this = this;

    this._container = $(selector);

    this._outer = $('<div class="gallery-outer"></div>');
    this._inner = $('<div class="gallery-inner"></div>');
    this._items = this._container.find('.gallery-item');
    
    this._outer.append(this._inner);
    this._inner.append(this._items);

    this._container.html(this._outer);
    this._container.addClass('gallery-container');


    const arrowContainer = $(buttonsContainerSelector);
    const rightArrowHtml = "<span class='arrow-right'><span><svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40' fill='none'><path d='M26.1773 21.0101C26.7352 20.4521 26.7351 19.5475 26.1772 18.9897L18.1793 10.9931C17.6214 10.4353 16.717 10.4354 16.1591 10.9932L15.8227 11.3297C15.2648 11.8876 15.2648 12.7921 15.8227 13.35L21.4682 18.9956C22.0264 19.5538 22.0261 20.4589 21.4675 21.0166L15.8242 26.6513C15.2656 27.2091 15.2652 28.1142 15.8234 28.6724L16.159 29.008C16.7169 29.5659 17.6214 29.5659 18.1793 29.008L26.1773 21.0101Z' fill='#6E6E6E'/></svg></span></span>";
    const leftArrowHtml = "<span class='arrow-left'><span><svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40' fill='none'><path d='M14.2823 18.9809C13.7265 19.5467 13.7265 20.4534 14.2823 21.0193L22.0813 28.9601C22.6514 29.5406 23.5867 29.5406 24.1568 28.9601L24.4326 28.6793C24.9884 28.1134 24.9884 27.2067 24.4326 26.6409L18.9049 21.0126C18.3491 20.4468 18.3491 19.54 18.9049 18.9742L24.4298 13.3488C24.9866 12.7819 24.9853 11.8729 24.4269 11.3075L24.1568 11.0341C23.5862 10.4564 22.6532 10.4577 22.0842 11.037L14.2823 18.9809Z' fill='#6E6E6E'/></svg></span></span>"

    arrowContainer.append(leftArrowHtml + rightArrowHtml);

    this._nextSlidePutton = arrowContainer.find('.arrow-right');
    this._prevSlidePutton = arrowContainer.find('.arrow-left');

    this.SlideNext = function() {
        if(_this.IsRightBorder()) {
            return;
        }
        let position = _this._inner[0].offsetLeft;
        position = -position;
        const outerSize = _this._outer[0].clientWidth;
        const innerSize = _this._inner[0].scrollWidth;
        const rightBorder = position + outerSize;

        let offset = 0;

        if(rightBorder >= innerSize) {
            offset = innerSize - outerSize;
        }
        else {
            offset = rightBorder;

            for(let i = _this._items.length - 1; i >= 0; i--) {
                const itemRightPosition = _this._items[i].offsetLeft + _this._items[i].clientWidth;
                const fullyInArea = itemRightPosition <= rightBorder && _this._items[i].offsetLeft >= position;

                if(fullyInArea || _this._items[i].offsetLeft <= position) {
                    if(i < _this._items.length - 1) {
                        offset = _this._items[i + 1].offsetLeft;
                    }
                    else {
                        offset = innerSize - outerSize;
                    }

                    break;
                }

                if(_this._items[i].offsetLeft < rightBorder && _this._items[i].offsetLeft > position) { 
                    offset = _this._items[i].offsetLeft;
                    break;
                }
            }

            if(offset + outerSize >= innerSize) {
                offset = innerSize - outerSize;
            }
        }

        _this._inner.css('left', (-offset) + 'px');
        _this.Check();
    }

    this.SlidePrev = function() {
        if(_this.IsLeftBorder()) {
            return;
        }
        let position = _this._inner[0].offsetLeft;
        position = -position;

        const outerSize = _this._outer[0].clientWidth;
        const rightBorder = position + outerSize;

        let offset = 0;

        if(position <= 0) {
            offset = 0;
        }
        else {
            offset = position - outerSize;
            for(let i = 0; i < _this._items.length; i++) {
                const itemRightPosition = _this._items[i].offsetLeft + _this._items[i].clientWidth;
                const fullyInArea = itemRightPosition <= rightBorder && _this._items[i].offsetLeft >= position;

                let lastImage = null;
                if(fullyInArea || itemRightPosition >= rightBorder) {
                    if(i > 0) {
                        lastImage = i - 1;
                    }
                    else {
                        offset = 0;
                        break;
                    }
                }
                else {
                    if(itemRightPosition > position && itemRightPosition < rightBorder) { 
                        lastImage = i;
                    }
                }

                if(lastImage !== null) {
                    offset = _this._items[lastImage].offsetLeft;
                    for(let j = lastImage - 1; j >= 0; j--) {
                        if(_this._items[lastImage].offsetLeft + _this._items[lastImage].clientWidth > _this._items[j].offsetLeft + outerSize) {
                            break;
                        }
                        offset = _this._items[j].offsetLeft;
                    }
                    break;
                }
            }

            if(offset <= 0) {
                offset = 0;
            }
        }

        _this._inner.css('left', (-offset) + 'px');
        _this.Check();
    }

    this.Check = function() {
        setTimeout(function() {
            if(_this.IsLeftBorder()) {
                _this._prevSlidePutton.addClass('disable');
            }
            else {            
                _this._prevSlidePutton.removeClass('disable');
            }
    
            if(_this.IsRightBorder()) {
                _this._nextSlidePutton.addClass('disable');
            }
            else {            
                _this._nextSlidePutton.removeClass('disable');
            }
        }, 500);
    }

    this.IsLeftBorder = function() {
        return _this._inner[0].offsetLeft >= 0;
    }

    this.IsRightBorder = function() {
        return (-_this._inner[0].offsetLeft) >= _this._inner[0].scrollWidth - _this._outer[0].clientWidth;
    }

    this._nextSlidePutton.click(_this.SlideNext);
    this._prevSlidePutton.click(_this.SlidePrev);

    this._outer[0].addEventListener('touchstart', function(event) {
        _this.touchActiveStartX = event.changedTouches[0].screenX;
     }, false);
     this._outer[0].addEventListener('touchend', function(event) {
        const touchActiveEndX = event.changedTouches[0].screenX;
        const minSwipeLength = 30;
        
        if (touchActiveEndX < _this.touchActiveStartX && _this.touchActiveStartX - touchActiveEndX > minSwipeLength) {
           _this.SlideNext();
        }
        if (touchActiveEndX > _this.touchActiveStartX && touchActiveEndX - _this.touchActiveStartX > minSwipeLength) {
           _this.SlidePrev();
        }
     }, false);

    this.Check();
 }