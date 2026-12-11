$(function () {
    window.swiper2 = new Swiper('.swiper-events2', {
        // Optional parameters
        direction: 'horizontal',
        loop: true,

        pagination: {
            el: '.swiper-pagination-events2',
        },
        slidesPerView: 1,
    });


    /*$(".represent__brands-item").mouseover(function () {
        if ($(".represent__slider").is(":visible")) {
            window.swiper.slideTo($(this).data("slider"), 500);
            return false;
        }
    });*/


});

$(function () {
    $(document).on("click", ".burger__btn", function () {
        $(".burger__btn").toggleClass('burger__btn_active');
    });
})

$(function () {
    $(document).on("click", ".js-header-personal-manager-toggle", function () {
        let menu;
        menu = $(this).parents('.personal__body-header').next();
        if (menu.hasClass('d-none')) {
            menu.removeClass('d-none');
        } else {
            menu.addClass('d-none');
        }
        return false;

    });
    $(document).on("click", ".js-personal-main__menu-toggle", function () {
        let menu;
        menu = $(this).next();
        if (menu.hasClass('d-none')) {
            menu.removeClass('d-none');
            $(this).text("Скрыть меню раздела");
        } else {
            menu.addClass('d-none');
            $(this).text("Раскрыть меню раздела");
        }
        return false;
    });
    $(document).on("click", ".js-catalog-menu__toggle", function () {
        let menu;
        menu = $(this).next();
        if (menu.hasClass('d-none')) {
            menu.removeClass('d-none');
            $(this).text("Скрыть меню каталога");
        } else {
            menu.addClass('d-none');
            $(this).text("Раскрыть меню каталога");
        }
        return false;
    });

    $(document).on("click", ".js-order-item__show-more-button", function () {
        $(this).hide().parent().removeClass('order-item__items-list__more');
        return false;
    });

})

$(function () {
    $(document).on("click",".js-request-call-manager",function() {
        $.post('/ajax/callManager.php',{},function(data){
            $(".js-request-call-manager").css("background-color", "#40bd43").html("Звонок заказан");

            $.confirm({
                backgroundDismiss: true,
                escapeKey: true,
                columnClass: 'col-12 col-md-5',
                content: '<div class="text-center">Спасибо за заявку, мы свяжемся с Вами</div>',
                title: '',
                buttons: {
                    close: {
                        text: 'Закрыть',
                    }
                },

            });
        });
        return false;
    });

    $(document).on('click', '.js-modalSendEmail__send-button', function () {
        let flagSend = true;
        let errors = '';
        $(".js-modalSendEmail__errors").html('');
        if ($(".js-modalSendEmail__form SELECT").val() == '') {
            flagSend = false;
            errors += 'Выберите тему обращения<br/>';
        }
        if ($(".js-modalSendEmail__form TEXTAREA").val() == '') {
            flagSend = false;
            errors += 'Введите текст обращения<br/>';
        }
        if (flagSend) {
            let arParams = $(".js-modalSendEmail__form").serialize();
            $.ajax({
                type: 'POST',
                url: '/ajax/sendMailModal.php',
                data: arParams,
                success: (data) => {
                    if (data.status == 'ok') {
                        $(".js-modalSendEmail__close-button").click();
                        $(".js-modalSendEmail__open-button").css("background-color", "#40bd43").html("Отправлено");
                        $(".js-modalSendEmail__form SELECT").val('');
                        $(".js-modalSendEmail__form TEXTAREA").val('');
                    } else {
                        $(".js-modalSendEmail__errors").html(data.message);
                    }
                },
                headers: {
                    'Access-Control-Allow-Origin': '*',
                },
                dataType: 'json'
            });
        } else {
            $(".js-modalSendEmail__errors").html(errors);
        }
    });

    $(document).on('click', '.js-modalRegistrationEventForm__send-button', function () {
        // Получить все поля таблицы
        const inputs = $("#modalRegistrationEventForm input.form-control");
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

        if (isValid) {
            let arParams = $("#modalRegistrationEventForm").serialize();
            $.ajax({
                type: 'POST',
                url: '/ajax/sendMailRegistrationEventModal.php',
                data: arParams,
                success: (data) => {
                    if (data.status == 'ok') {
                        $(".js-modalRegistrationEventForm__close-button").click();
                        $(".js-modalRegistrationEvent__open-button").css("background-color", "#40bd43").html("Отправлено");
                        inputs.each(function() {
                            $(this).val('');
                        });
                    } else {
                        $(".js-modalRegistrationEvent__errors").html(data.message);
                    }
                },
                headers: {
                    'Access-Control-Allow-Origin': '*',
                },
                dataType: 'json'
            });
        };
    });

    window.addEventListener('b24:form:init', (event) => {
        $(".b24-widget-button-social-item.ui-icon-service-vk")
            .clone()
            .removeClass("ui-icon-service-vk")
            .addClass("ui-icon-service-whatsapp")
            .attr("href","https://wa.me/79255982903")
            .appendTo(".b24-widget-button-social")
    });
    // В ручную добавляем иконку телеграмма
    window.addEventListener('b24:form:init', (event) => {
        $(".b24-widget-button-social-item.ui-icon-service-vk")
            .clone()
            .removeClass("ui-icon-service-vk")
            .addClass(" ui-icon-service-telegram")
            .attr("href","https://t.me/innoimplantrussia")
            .appendTo(".b24-widget-button-social")
    });

});
$(function () {
    if($(window).width() > 769) {
        $(".diler-cards__wrapper .diler-cards__card:even").each(function () {

            let that = $(this);
            let next = that.parent().next().find(".js-diler-cards__card");

            let thatTitle = that.find(".js-diler-cards__title");
            let nextTitle = next.find(".js-diler-cards__title");

            if (thatTitle.height() < nextTitle.height()) {
                thatTitle.height(nextTitle.height());
            } else {
                nextTitle.height(thatTitle.height());
            }

            if (that.height() < next.height()) {
                that.height(next.height());
            } else {
                next.height(that.height());
            }

        });
    }
});


// region Custom Ajax result callbacks
var collectData = function (response, params){
    AT.BASKET.tools.processing(response)
}

var addToBasket = function (response, params){
    AT.BASKET.tools.addToBasket(response, params)
}

var addToCompare = function (response, params){
    AT.BASKET.tools.addToCompare(response, params)
}

var addToFav = function (response, params){
    AT.BASKET.tools.addToFav(response, params)
}
// endregion

// region Notifications
/**
 * Анонимная самовызывающаяся функция-обертка
 * @param {document} d - получает документ
 */
/*
note({
    content: "<b>Сообщение успешно отправлено</b>",
    type: "success", //success,warn,info,error
    time: 5
});
*/
!function (d) {
    "use strict";

    /**
     * Основная функция.
     * @param {Object} [settings] - предвартиельные настройки
     */
    window.note = function (settings) {

        /**
         * Настройки по умолчанию
         */
        settings = Object.assign({}, {
            callback: false,
            content: "",
            time: 4.5,
            type: "info"
        }, settings);

        if (!settings.content.length) return;

        /**
         * Функция создания элементов
         * @param {String} name - название DOM-элемента
         * @param {Object} attr - объект с атрибутами
         * @param {Object} append - DOM-элемент, в который будет добавлен новый узел
         * @param {String} [content] - контент DOM-элемента
         */
        var create = function (name, attr, append, content) {
            var node = d.createElement(name);
            for (var val in attr) {
                if (attr.hasOwnProperty(val)) node.setAttribute(val, attr[val]);
            }
            if (content) node.insertAdjacentHTML("afterbegin", content);
            append.appendChild(node);
            if (node.classList.contains("note-item-hidden")) node.classList.remove("note-item-hidden");
            return node;
        };

        /**
         * Генерация элементов
         */
        var noteBox = d.getElementById("notes") || create("div", {"id": "notes"}, d.body);
        var noteItem = create("div", {
                "class": "note-item",
                "data-show": "false",
                "role": "alert",
                "data-type": settings.type
            }, noteBox),
            noteItemText = create("div", {"class": "note-item-text"}, noteItem, settings.content),
            noteItemBtn = create("div", {
                "class": "note-item-btn",
                "aria-label": "Скрыть"
            }, noteItem);

        /**
         * Функция проверки видимости алерта во viewport
         * @returns {boolean}
         */
        var isVisible = function () {
            var coords = noteItem.getBoundingClientRect();
            return (
                coords.top >= 0 &&
                coords.left >= 0 &&
                coords.bottom <= (window.innerHeight || d.documentElement.clientHeight) &&
                coords.right <= (window.innerWidth || d.documentElement.clientWidth)
            );
        };

        /**
         * Функция удаления алертов
         * @param {Object} [el] - удаляемый алерт
         */
        var remove = function (el) {
            el = el || noteItem;
            el.setAttribute("data-show", "false");
            window.setTimeout(function () {
                el.remove();
            }, 250);
            if (settings.callback) settings.callback(); // callback
        };

        /**
         * Удаление алерта по клику на кнопку
         */
        noteItemBtn.addEventListener("click", function () {
            remove();
        });

        /**
         * Визуальный вывод алерта
         */
        window.setTimeout(function () {
            noteItem.setAttribute("data-show", "true");
        }, 250);


        /**
         * Проверка видимости алерта и очистка места при необходимости
         */
        if (!isVisible()) remove(noteBox.firstChild);

        /**
         * Автоматическое удаление алерта спустя заданное время
         */
        window.setTimeout(remove, settings.time * 1000);

    };

}(document);
// endregion

// region AT.BASKET - добавление в корзину\сравнение\избранное
document.addEventListener("DOMContentLoaded", function () {
    //Строгий режим
    "use strict";

    //app object map
    var app = {
        ajax: {},
        event: {},
        tools: {},
        check: {},
        elements: {},
        class: {
            data: 'js--data',
            product: 'js--product',
            quantity: 'js--quantity',
            inBasket: '--in-basket',
            inCompare: '--in-compare',
            inFav: '--in-fav',
            basketInHeader: 'header--basket',
        }
    }

    //AJAX SECTION
    // region application.ajax.send -- Отправка через ajax
    app.ajax.send = function(params){
        fetch(params.url, {
            method: "POST",
            body: JSON.stringify(params.data),
            //headers:{"content-type": "application/x-www-form-urlencoded"}
            headers:{"content-type": "application/json"}
            //headers:{"content-type": "text/plain"}
        })
            /*.then(response => response.text())
            .then((response) => {
                console.log(response)
            })*/
            .then(response => response.json())
            .then(data => {
                BX.closeWait()
                window[params.callback](data, params)
            })
            .catch((e) => {
                console.log(e)
                BX.closeWait()
            });
    };
    // endregion
    // region application.ajax.sendText -- Отправка через ajax text
    app.ajax.sendText = function(params){
        fetch(params.url, {
            method: "POST",
            body: JSON.stringify(params.data),
            //headers:{"content-type": "application/x-www-form-urlencoded"}
            headers:{"content-type": "application/json"}
            //headers:{"content-type": "text/plain"}
        })
            .then(response => response.text())
            .then((response) => {
                console.log(response)
            })
            /*.then(response => response.json())
            .then(data => {
                BX.closeWait()
                window[params.callback](data, params)
            })*/
            .catch((e) => {
                console.log(e)
                BX.closeWait()
            });
    };
    // endregion

    //CHECK SECTION
    // region app.check.click -- Общая функция проверки кликов
    app.check.click = function(e){
        var el = e.target.closest('.quantity--plus')
        if(!!el) {
            e.stopPropagation()
            e.preventDefault()

            let parent = el.closest('.js--data'),
                max = parent.getAttribute('data-max'),
                input = parent.querySelector('.item--quantity-input'),
                val = input.value,
                newVal = parseInt(val) + 1

            if(newVal < max)
                input.value = newVal

            let data = {
                data: {
                    sessid: BX.bitrix_sessid(),
                    id: el.closest('.js--product').getAttribute('data-id'),
                    quantity: input.value,
                },
            }

            data.url = '/local/api/basket/update/'

            BX.showWait();

            //new Promise(resolve => aHelper().sendRequest(data));

            AT.POPUP.ajax.send(data)
                // выполнится, когда промис завершится, независимо от того, успешно или нет
                //.finally(() => console.log("Промис завершён"))
                // таким образом, индикатор загрузки всегда останавливается, прежде чем мы продолжим
                .then(
                    result => {
                        BX.closeWait()
                        console.log(result)
                    },
                    err => {
                        BX.closeWait()
                        console.log(err)

                    }
                )
                //Ловим ошибки
                .catch(err => console.log(err));

            return
        }

        var el = e.target.closest('.quantity--minus')
        if(!!el) {
            e.stopPropagation()
            e.preventDefault()

            let parent = el.closest('.js--data'),
                max = parent.getAttribute('data-max'),
                input = parent.querySelector('.item--quantity-input'),
                val = input.value,
                newVal = parseInt(val) - 1

            if(newVal > 0)
                input.value = newVal

            let data = {
                data: {
                    sessid: BX.bitrix_sessid(),
                    id: el.closest('.js--product').getAttribute('data-id'),
                    quantity: newVal,
                },
            }

            data.url = '/local/api/basket/update/'

            if(newVal < 1){
                data.url = '/local/api/basket/delete/'
            }

            BX.showWait();

            //new Promise(resolve => aHelper().sendRequest(data));

            AT.POPUP.ajax.send(data)
                // выполнится, когда промис завершится, независимо от того, успешно или нет
                //.finally(() => console.log("Промис завершён"))
                // таким образом, индикатор загрузки всегда останавливается, прежде чем мы продолжим
                .then(
                    result => {
                        BX.closeWait()

                        if(newVal < 1)
                            app.tools.startCollect()

                        console.log(result)
                    },
                    err => {
                        BX.closeWait()
                        console.log(err)

                    }
                )
                //Ловим ошибки
                .catch(err => console.log(err));

            return
        }

        //Реализуем обработчик для Избранного, Сравнения, Корзины
        el = e.target.closest('.' + app.class.data)
        if(!!el) {
            let data = {
                    element: el,
                    data: {
                        sessid: BX.bitrix_sessid(),
                        ID: el.closest('.' + app.class.product).getAttribute('data-id'),
                        id: el.closest('.' + app.class.product).getAttribute('data-id'),
                    },
                },
                additional = '',
                action = ''

            //e.stopPropagation()
            //e.preventDefault()
            console.log(data)
            switch (el.getAttribute('data-type')) {
                case 'compare':
                    data.url = '/local/api/compare/add/'
                    data.callback = 'addToCompare'
                    data.data.action = el.classList.contains(app.class.inCompare) ? 'DELETE_FROM_COMPARE_LIST' : 'ADD_TO_COMPARE_LIST'
                    additional = {action: data.data.action}

                    if(!el.classList.contains(app.class.inCompare))
                        ym(54907387,'reachGoal','addtocompare')

                    note({
                        content: '<div class="note--box"><div class="note--left"><svg width="22" height="16"><use xlink:href="#success"></use></svg></div><div class="note--right"><span>Товар добавлен в список сравнений</span><a href="/my/compare/" class="svg--fill"><span>Перейти к сравнению</span><svg width="22" height="16"><use xlink:href="#arrow--right"></use></svg></a></div></div>',
                        type: 'fav', //success,warn,info,error
                        time: 5
                    });

                    break;
                case 'basket':
                    if (el.closest('.' + app.class.product).classList.contains(app.class.inBasket)) {
                        //window.location.href = '/basket/'
                        return
                    }

                    data.url = '/local/api/basket/add/'
                    data.callback = 'addToBasket'

                    var parent = el.closest('.' + app.class.product),
                        quantity = parent.querySelector('.' + app.class.quantity)

                    if (!!quantity)
                        data.data.quantity = quantity.value

                    note({
                        content: '<div class="note--box"><div class="note--left"><svg width="22" height="16"><use xlink:href="#success"></use></svg></div><div class="note--right"><span>Товар добавлен в корзину</span><a href="/personal/cart/" class="svg--fill"><span>Перейти в корзину</span><svg width="22" height="16"><use xlink:href="#arrow--right"></use></svg></a></div></div>',
                        type: 'fav', //success,warn,info,error
                        time: 5
                    });

                    break;
                case 'fav':
                    data.url = '/local/api/fav/add/'
                    data.callback = 'addToFav'
                    data.data.action = el.classList.contains(app.class.inFav) ? 'DELETE_FROM_WISHLIST_LIST' : 'ADD_TO_WISHLIST_LIST'
                    additional = {action: data.data.action}

                    note({
                        content: '<div class="note--box"><div class="note--left"><svg width="22" height="16"><use xlink:href="#success"></use></svg></div><div class="note--right"><span>Товар добавлен в избранное</span><a href="/my/favourite/" class="svg--fill"><span>Перейти в избранное</span><svg width="22" height="16"><use xlink:href="#arrow--right"></use></svg></a></div></div>',
                        type: 'fav', //success,warn,info,error
                        time: 5
                    });

                    break;
            }

            //var dop = app.tools.serialize(new FormData(form));
            if (!!additional)
                data.data = Object.assign(data.data, additional);

            BX.showWait();

            new Promise(resolve => app.ajax.send(data));
        }

    };
    // endregion
    // region app.check.input -- Общая функция проверки инпутов
    app.check.input = function(e){
        if(e.target.classList.contains('item--quantity-input')) {
            let parent = e.target.closest('.js--data'),
                max = parent.getAttribute('data-max'),
                input = parent.querySelector('.item--quantity-input'),
                newVal = input.value

            if(newVal < max)
                input.value = newVal
            else
                input.value = max
        }
    };
    // endregion

    //EVENTS SECTION
    // region app.event.click -- click
    app.event.click = (e) => app.check.click(e)
    // endregion
    // region app.event.input -- input
    app.event.input = (e) => app.check.input(e)
    // endregion

    //TOOLS SECTION
    // region app.tools.startCollect -- Получаем ID всех товаров на странице
    app.tools.startCollect = () => {
        let data = {
            url: '/local/api/catalog/collect/',
            callback: 'collectData',
            data: {
                sessid: BX.bitrix_sessid(),
                IDS: app.tools.getIDS()
            },
        };

        new Promise(resolve => app.ajax.send(data));
    }
    // endregion
    // region app.tools.getIDS -- Получаем ID всех товаров на странице
    app.tools.getIDS = () => {
        var IDS = []

        const products = [...document.querySelectorAll('.' + app.class.product)];
        for (const product of products) {
            IDS.push(product.getAttribute('data-id'))
        }

        return IDS
    }
    // endregion
    // region app.tools.serialize -- Сериализация данных
    app.tools.serialize = (data) => {
        let obj = {};
        for (let [key, value] of data) {
            if(!value)
                continue;

            if (obj[key] !== undefined) {
                if (!Array.isArray(obj[key])) {
                    obj[key] = [obj[key]];
                }
                obj[key].push(value);
            } else {
                obj[key] = value;
            }
        }
        return obj;
    }
    // endregion
    // region app.tools.processing -- Обрабатываем полученные данные при старте страницы
    app.tools.processing = (response) => {
        console.log(response)
        if (!!response.BASKET){
            if (!!response.BASKET.IDS)
                var IDS = response.BASKET.IDS

            if (response.BASKET.QUANTITY > 0){
                const baskets = [...document.querySelectorAll('.' + app.class.basketInHeader)];
                for (const basket of baskets) {
                    basket.setAttribute('data-value', response.BASKET.QUANTITY)
                    basket.querySelector('.js--basket-count').innerHTML = response.BASKET.QUANTITY
                }
            }
        }

        if (!!response.COMPARE) {
            if (!!response.COMPARE.ITEMS)
                var COMPARE = response.COMPARE.ITEMS

            if (!!response.COMPARE.COUNT) {
                const compares = [...document.querySelectorAll('.header--compare')];
                for (const compare of compares) {
                    compare.querySelector(' .js--basket-count').innerHTML = response.COMPARE.COUNT
                    compare.setAttribute('data-value', response.COMPARE.COUNT)
                }
            }
        }

        if (!!response.FAVOURITE) {
            if (!!response.FAVOURITE.ITEMS)
                var FAV = response.FAVOURITE.ITEMS


            if (!!response.FAVOURITE.COUNT) {
                const favsBoxes = [...document.querySelectorAll('.header--fav')];
                for (const favsBox of favsBoxes) {
                    favsBox.setAttribute('data-value', response.FAVOURITE.COUNT)
                }

                const favs = [...document.querySelectorAll('.header--fav .js--basket-count')];
                for (const fav of favs) {
                    fav.innerHTML = response.FAVOURITE.COUNT
                }
            }
        }

        if (!!response.ORDERS) {
            if (!!response.ORDERS.COUNT) {
                const ordersBoxes = [...document.querySelectorAll('.header--order')];
                for (const ordersBox of ordersBoxes) {
                    ordersBox.setAttribute('data-value', response.ORDERS.COUNT)
                }

                const orders = [...document.querySelectorAll('.header--order .js--basket-count')];
                for (const order of orders) {
                    order.innerHTML = response.ORDERS.COUNT
                }
            }
        }

        const products = [...document.querySelectorAll('.' + app.class.product)];
        for (const product of products) {
            var id = product.getAttribute('data-id'),
                com = product.querySelector('[data-type="compare"]'),
                fv = product.querySelector('[data-type="fav"]')

            if (!!IDS) {
                if (IDS.includes(id)) {
                    product.classList.add(app.class.inBasket)

                    for (let i = 0; i < response.BASKET.ITEMS.length; i++){
                        if(response.BASKET.ITEMS[i].PRODUCT_ID === id){
                            var inp = product.querySelector('.item--quantity-input')
                            if (!!inp)
                                inp.value = parseInt(response.BASKET.ITEMS[i].QUANTITY)
                        }
                    }

                }else {
                    product.classList.remove(app.class.inBasket)
                }
            }else {
                product.classList.remove(app.class.inBasket)
            }

            if (!!COMPARE) {
                if (COMPARE.includes(id)){
                    if (!!com)
                        com.classList.add(app.class.inCompare)
                }else{
                    if (!!com)
                        com.classList.remove(app.class.inCompare)
                }
            }else{
                if (!!com)
                    com.classList.remove(app.class.inCompare)
            }

            if (!!FAV) {
                if (FAV.includes(id)){
                    if (!!fv)
                        fv.classList.add(app.class.inFav)
                }else{
                    if (!!fv)
                        fv.classList.remove(app.class.inFav)
                }
            }else{
                if (!!fv)
                    fv.classList.remove(app.class.inFav)
            }

            if (!!com)
                product.querySelector('[data-type="compare"]').style.visibility = 'visible'

            if (!!fv)
                product.querySelector('[data-type="fav"]').style.visibility = 'visible'
        }
    }
    // endregion
    // region app.tools.addToBasket -- Обработчик добавления в корзину
    app.tools.addToBasket = (response, params) => {
        params.element.closest('.' + app.class.product).classList.add(app.class.inBasket)
        console.log(response)
        //response = JSON.parse(response)
        if(!!response.BASKET && !!response.BASKET.BASKET_COUNT){

            const baskets = [...document.querySelectorAll('.' + app.class.basketInHeader)];
            for (const basket of baskets) {
                basket.setAttribute('data-value', response.BASKET.QUANTITY)
                basket.querySelector('.js--basket-count').innerHTML = response.BASKET.QUANTITY
            }
        }

        if (params.element.closest('.popup--swiper')) {
            app.tools.startCollect()
            reloadCatalog()
            return
        }

        AT.POPUP.tools.load('buy', {el: params.data.ID})

        app.tools.startCollect()
    }
    // endregion
    // region app.tools.addToCompare -- Обработчик добавления в сравнение
    app.tools.addToCompare = (response, params) => {
        if (response.ACTION === 'ADD') {
            params.element.classList.add(app.class.inCompare)
        }else{
            params.element.classList.remove(app.class.inCompare)
        }

        const compares = [...document.querySelectorAll('.header--compare')];
        for (const compare of compares) {
            compare.querySelector(' .js--basket-count').innerHTML = response.COUNT
            compare.setAttribute('data-value', response.COUNT)
        }

        app.tools.startCollect()
    }
    // endregion
    // region app.tools.addToFav -- Обработчик добавления в избранное
    app.tools.addToFav = (response, params) => {
        if(response.ACTION === 'ADD') {
            params.element.classList.add(app.class.inFav)
        }else {
            params.element.classList.remove(app.class.inFav)
        }

        const favsBoxes = [...document.querySelectorAll('.header--fav')];
        for (const favsBox of favsBoxes) {
            favsBox.setAttribute('data-value', response.COUNT)
        }

        const favs = [...document.querySelectorAll('.header--fav .js--basket-count')];
        for (const fav of favs) {
            fav.innerHTML = response.COUNT
        }

        app.tools.startCollect()
    }
    // endregion

    //LOAD SECTION
    // region app.init -- Инициализация
    app.init = () => {
        app.tools.startCollect()
        document.addEventListener('click', app.event.click);
        document.addEventListener('input', app.event.input);
    }
    // endregion

    //write to global var
    AT.BASKET = app;
});
// endregion

// region aTip - asteriks
var aTip = (function() {

    function fadeIn(el) {
        let opacity = 0.01,
            fadeEl = el;

        if(fadeEl){
            fadeEl.style.opacity = opacity;
            fadeEl.style.display = "block";
            var timer = setInterval(function() {
                if(opacity >= 1) {
                    clearInterval(timer);
                }
                fadeEl.style.opacity = opacity;
                opacity += opacity * 0.1;
            }, 5);
        }
    }

    function fadeOut(el) {
        let opacity = 1,
            fadeOutEl = el;

        if(fadeOutEl){
            fadeOutEl.style.display = "block";

            var timer = setInterval(function() {
                if(opacity <= 0.01) {
                    clearInterval(timer);
                    fadeOutEl.style.display = "none";
                }
                fadeOutEl.style.opacity = opacity;
                opacity -= opacity * 0.1;
            }, 5);
        }
    }

    function isHidden(el) {
        return (el.offsetParent === null)
    }

    Element.prototype.remove = function() {
        this.parentElement.removeChild(this);
    }

    NodeList.prototype.remove = HTMLCollection.prototype.remove = function() {
        for(var i = this.length - 1; i >= 0; i--) {
            if(this[i] && this[i].parentElement) {
                this[i].parentElement.removeChild(this[i]);
            }
        }
    }

    var api = {
        init: function () {
            let asteriks = document.querySelectorAll('.asteriks');

            for (let i = 0; i < asteriks.length; i++){

                asteriks[i].addEventListener("mouseenter", (e) => {
                    var el = asteriks[i],
                        title = el.getAttribute('data-title');

                    if(!!title){
                        el.setAttribute('tipText',title);
                        el.removeAttribute('data-title');

                        var newDiv = document.createElement("div");

                        newDiv.className = "nTip";
                        newDiv.innerHTML = title;

                        if(document.body.clientWidth < 670) {
                            newDiv.style.top = e.pageY + 30 + 'px';
                            newDiv.style.left = 15 + 'px';
                            newDiv.style.width = 'calc(100% - 30px)';
                        }else{
                            newDiv.style.top = e.pageY + 10 + 'px';
                            newDiv.style.left = e.pageX + 20 + 'px';
                        }

                        if(!!document.querySelector('.nTip'))
                            document.querySelector('.nTip').remove();

                        document.body.appendChild(newDiv);
                        fadeIn(newDiv);
                    }

                });

                asteriks[i].addEventListener("mouseleave", (e) => {
                    var el = asteriks[i];

                    if(!!el.getAttribute('tipText'))
                        el.setAttribute('data-title',el.getAttribute('tipText'));

                    if(!!document.querySelector('.nTip'))
                        document.querySelector('.nTip').remove();
                });

                asteriks[i].addEventListener("mousemove", (e) => {
                    var tip = document.querySelector('.nTip');

                    if(!!tip){
                        if(document.body.clientWidth < 670) {
                            tip.style.top = e.pageY + 30 + 'px';
                            tip.style.left = 15 + 'px';
                            tip.style.width = 'calc(100% - 30px)';
                        }else{
                            tip.style.top = e.pageY + 10 + 'px';
                            tip.style.left = e.pageX + 20 + 'px';
                        }
                    }
                });
            }
        }
    }

    return api;
});
// endregion

// region equalheight - Выравниаваем высоту элементов
/* Usage equalheight(document.querySelector('.js-slider'), '.js--product-title') */

function setHeight(el, val) {
    if (typeof val === "function") val = val();
    if (typeof val === "string") el.style.height = val;
    else el.style.height = val + "px";
}

var equalheight = function(container, element){
    var currentTallest = 0,
        currentRowStart = 0,
        rowDivs = new Array(),
        $el,
        topPosition = 0;

    if(!!container){
        Array.from(container.querySelectorAll(element)).forEach((el,i) => {
            el.style.height = "auto";
            topPostion = el.offsetTop;
            if(currentRowStart != topPostion){
                for (currentDiv = 0 ; currentDiv < rowDivs.length ; currentDiv++) {
                    setHeight(rowDivs[currentDiv], currentTallest)
                }
                rowDivs.length = 0;
                currentRowStart = topPostion;
                currentTallest = parseFloat(getComputedStyle(el, null).height.replace("px", ""))
                rowDivs.push(el);
            } else {
                rowDivs.push(el);
                currentTallest = (currentTallest < parseFloat(getComputedStyle(el, null).height.replace("px", ""))) ? (parseFloat(getComputedStyle(el, null).height.replace("px", ""))) : (currentTallest);
            }
            for (currentDiv = 0 ; currentDiv < rowDivs.length ; currentDiv++) {
                setHeight(rowDivs[currentDiv], currentTallest)
            }
        })
    }
}
// endregion

var reloadCatalog = function () {
    AT.BASKET.init()
    aTip().init()
}

var loadMoreCatalog = function (data, params){
    BX.closeWait()

    const htmlObject = new DOMParser().parseFromString(data, 'text/html').body.firstChild
    const elements = [...htmlObject.querySelectorAll('.catalog--block-item')]
    const pagination = htmlObject.querySelector('.pagination--box')

    let parent = params.data.el.closest('.catalog--wrap'),
        sliderBox = document.querySelector('.slider--block.--active') //На страницах со множеством catalog.section используем для определения верного контейнера

    const container = parent.querySelector('.catalog--block-list')
    const loadMore = parent.querySelector('.load-more')
    const nav = parent.querySelector('.page--nav')

    let moreBox = parent.querySelector('.load--more-box'),
        pagBox = parent.querySelector('.pagination--box')

    if (!!sliderBox){
        moreBox = sliderBox.querySelector('.load--more-box')
        pagBox = sliderBox.querySelector('.pagination--box')
    }

    for (const element of elements) {
        container.appendChild(element)
    }

    if(!!pagination){
        nav.remove()
        if (!!htmlObject.querySelector('.load-more')){
            loadMore.setAttribute('data-url',htmlObject.querySelector('.load-more').getAttribute('data-url'))
        }else{
            moreBox.remove()
        }

        pagBox.appendChild(pagination.querySelector('.page--nav'))
    }

    reloadCatalog()

    BX.onCustomEvent('onNavLoad');
}

document.addEventListener("DOMContentLoaded", function () {

    reloadCatalog();

    const header = document.querySelector("header");
    const headerHeight = header.offsetHeight;
    function updateSticky() {

        // Мобильные устройства (ширина ≤ 550)
        if (window.innerWidth <= 550) {
            if (window.pageYOffset > 0) {
        header.classList.add("sticky");
            } else {
        header.classList.remove("sticky");
            }
            return;
        }

        // ПК (ширина > 550) — фикс через 40px
        if (window.pageYOffset > 40) {
            header.classList.add("sticky");
        } else {
            header.classList.remove("sticky");
        }
    }

    updateSticky();

    window.addEventListener("scroll", updateSticky);
    window.addEventListener("resize", updateSticky);

    let phones = [...document.querySelectorAll('#call-me-phone-input')];
    if(phones.length > 0){
        for (const phone of phones)
            IMask(phone, {mask: '+7 (000) 000-00-00'})
    }

    phones = [...document.querySelectorAll('#widget_phone')];
    if(phones.length > 0){
        for (const phone of phones)
            IMask(phone, {mask: '+7 (000) 000-00-00'})
    }

    phones = [...document.querySelectorAll('.course-question-form .phone')];
    if(phones.length > 0){
        for (const phone of phones)
            IMask(phone, {mask: '+7 (000) 000-00-00'})
    }

    phones = [...document.querySelectorAll('.js--phone')];
    if(phones.length > 0){
        for (const phone of phones)
            IMask(phone, {mask: '+7 (000) 000-00-00'})
    }

    //if(!!document.querySelector('.sticky-sidebar'))
        //var stickySidebar = new Sticky('.sticky-sidebar');

    document.addEventListener("change", function (e) {
        var privacy = e.target.closest('.d--privacy')
        if(!!privacy){
            var check = e.target,
                parent = privacy.closest('form')

            if(!!parent){
                let but = parent.querySelector('.js--agree')
                if(!!but){
                    if(check.checked){
                        but.removeAttribute('disabled')
                    }else {
                        but.setAttribute('disabled','disabled')
                    }
                }
            }
        }

        privacy = e.target.closest('.total-policy')
        if(!!privacy){
            var check = e.target,
                parent = privacy.closest('#order-container')

            if(!!parent){
                let errors = false
                const agrees = [...parent.querySelectorAll('.js--check-agree')];
                for (const agree of agrees) {
                    if(!agree.checked)
                        errors = true
                }

                if(!errors){
                    parent.querySelector('.save-order').classList.remove('--disabled')
                }else {
                    parent.querySelector('.save-order').classList.add('--disabled')
                }
            }
        }
    })

    document.addEventListener("click", function (e) {
        var loadMore = e.target.closest('.load-more')
        if(!!loadMore){
            let url = loadMore.getAttribute('data-url'),
                block = loadMore.closest('.catalog--wrap').getAttribute('data-block'),
                data = {
                    url: url,
                    callback: 'loadMoreCatalog',
                    data: {
                        sessid: BX.bitrix_sessid(),
                        ajax: 'Y',
                        block: block ? block : 'catalog',
                        el: loadMore,
                    },
                }

            BX.showWait();

            if(!!document.querySelector('.slider--block.--active')){
                delete data.data.block
            }

            new Promise(resolve => aHelper().sendRequestText(data));
        }

        el = e.target.closest('.js--subcribe');
        if(!!el){
            e.stopPropagation()
            e.preventDefault()

            let data = {
                url: '/local/api/product/subscribe_add/',
                callback: 'subscribeShow',
                parent: el.closest('.js--product'),
                data: {
                    sessid: BX.bitrix_sessid(),
                    id: el.getAttribute('data-id'),
                    name: el.getAttribute('data-name'),
                    type: 'ADD',
                },
            };

            let parent = el.closest('.js--product');
            if(parent.classList.contains('--subscribed')){
                data.url = '/local/api/product/subscribe_remove/'
                data.data.type = 'DELETE'
                data.data.sub = parent.getAttribute('data-sub')
                parent.classList.remove('--subscribed')
            }/*else {
                parent.classList.add('--subscribed')
            }*/


            BX.showWait();
            console.log(data)
            //new Promise(resolve => aHelper().sendRequest(data));

            AT.POPUP.ajax.send(data)
                // выполнится, когда промис завершится, независимо от того, успешно или нет
                //.finally(() => console.log("Промис завершён"))
                // таким образом, индикатор загрузки всегда останавливается, прежде чем мы продолжим
                .then(
                    result => {
                        console.log(result)

                        BX.closeWait()

                        if(aHelper().isJson(result))
                            result = JSON.parse(result)

                        if(!!result.ITEM_ID && !!result.ID){
                            const items = [...document.querySelectorAll('.js--product[data-parentid="' + result.ITEM_ID + '"]')];
                            console.log(items)
                            for (const item of items) {
                                item.classList.add('--subscribed')
                                item.setAttribute('data-sub', result.ID)
                            }
                        }
                    },
                    err => {
                        BX.closeWait()
                        console.log(err)

                        AT.POPUP.tools.load('error')
                    }
                )
                //Ловим ошибки
                .catch(err => console.log(err));
        }
    })

});