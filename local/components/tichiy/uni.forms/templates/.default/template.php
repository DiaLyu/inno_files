<div class="d--dialog absCenter">
    <div class="d--inner">
        <div class="d--close"><svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512.001 512.001" style="enable-background:new 0 0 512.001 512.001;" xml:space="preserve"><path d="M284.286,256.002L506.143,34.144c7.811-7.811,7.811-20.475,0-28.285c-7.811-7.81-20.475-7.811-28.285,0L256,227.717 L34.143,5.859c-7.811-7.811-20.475-7.811-28.285,0c-7.81,7.811-7.811,20.475,0,28.285l221.857,221.857L5.858,477.859 c-7.811,7.811-7.811,20.475,0,28.285c3.905,3.905,9.024,5.857,14.143,5.857c5.119,0,10.237-1.952,14.143-5.857L256,284.287 l221.857,221.857c3.905,3.905,9.024,5.857,14.143,5.857s10.237-1.952,14.143-5.857c7.811-7.811,7.811-20.475,0-28.285 L284.286,256.002z"/></svg></div>

    </div>
</div>
<?php

$componentPath = $this->getComponent()->getPath();
$templatePath = $this->GetFolder();

?>
<script>
    var setImage = function(element, img){
        //Детальная страница
        let zoomed = element.querySelector('.catalog-element-img img:first-child')
        if(!!zoomed){
            img.src = zoomed.getAttribute('data-src') ? zoomed.getAttribute('data-src') : zoomed.src
        }else {
            let imgSrc = element.querySelector('.swiper-slide:not(.swiper--video) img:nth-child(1)')
            if (!!imgSrc) {
                img.src = imgSrc.getAttribute('data-src') ? imgSrc.getAttribute('data-src') : imgSrc.src
            }else {
                //Блоки на главной
                imgSrc = element.querySelectorAll('img')
                if (!!imgSrc[0]) {
                    img.src = imgSrc[0].getAttribute('data-src') ? imgSrc[0].getAttribute('data-src') : imgSrc[0].src
                }
            }
        }
    }

    var buy = function (id){
        let element         = document.querySelector('.js--product[data-id="' + id + '"]:not(.element--sidebar):not(.element--float-btns)')

        document.querySelector('.d--inner').classList.add('d--wide')

        if(!!element){
                cheaper         = document.querySelector('.do--buy'),
                img             = cheaper.querySelector('.d--product-image img'),
                //category        = cheaper.querySelector('.d--product-category'),
                title           = cheaper.querySelector('.d--product-name'),
                price           = cheaper.querySelector('.d--product-price')

            cheaper.closest('.d--inner').classList.add('d--wide')

            setImage(element, img)

            //category.innerHTML = element.querySelector('[name="SECTION_NAME"]').value
            if(!!element.querySelector('[name="PRODUCT_NAME"]'))
                title.innerHTML = element.querySelector('[name="PRODUCT_NAME"]').value

            let priceSrc = element.querySelector('.item--price')
            if(!!priceSrc){
                price.innerHTML = priceSrc.innerHTML
            }else {
                price.remove()
            }
        }
    }

    var one_click = function (){
        let element         = document.querySelector('.catalog--detail'),
            cheaper         = document.querySelector('.do--one_click'),
            img             = cheaper.querySelector('.d--product-image img'),
            category        = cheaper.querySelector('.d--product-category'),
            title           = cheaper.querySelector('.d--product-name'),
            price           = cheaper.querySelector('.d--product-price')

        setImage(element, img)

        if(!!element.querySelector('[name="SECTION_NAME"]'))
            category.innerHTML = element.querySelector('[name="SECTION_NAME"]').value

        if(!!element.querySelector('[name="PRODUCT_NAME"]'))
            title.innerHTML = element.querySelector('[name="PRODUCT_NAME"]').value

        if(!!element.querySelector('.catalog-element-row-active .table--offer-name'))
            title.innerHTML = element.querySelector('.catalog-element-row-active .table--offer-name').textContent

        let priceSrc = element.querySelector('.item--price')
        if(!!priceSrc){
            price.innerHTML = priceSrc.innerHTML
        }else{
            price.remove()
        }
    }

    var startPhoneMask = () => {
        const phones = [...document.querySelectorAll('input[name="PHONE"]')];
        for (const phone of phones)
            IMask(phone, {mask: '+7 (000) 000-00-00'})
    }

    // region AT.POPUP - всплывающие окна
    document.addEventListener("DOMContentLoaded", function () {
        //Строгий режим
        "use strict";

        //CONFIG SECTION
        const className = {
            close: 'd--close',// Класс при клике на который скрывается диалог
            show: 'd--show', // Класс при клике на который вызывается диалог
            dialog: 'd--dialog', // Класс контейнера формы
            form: 'd--form', //Класс формы
            submit: 'd--submit', //Кнопка сабмита
            focus: 'd--focus', //Элемент на котором нужно установить фокус
            activation: 'd--active', // Класс активации нужной формы
            formSuccess: 'd--formSuccess', // id формы успеха
            row: 'd--row', //Класс обертки для поля ввода
            validatation: 'd--required', // Класс для валидации
            success: 'd--success', // Класс успешной валидации
            error: 'd--error', // Класс ошибки валидации

            product: 'js--product', // Класс ошибки валидации
            disabled: 'd--disabled', //Класс отключенного поля или кнопки

            custom: 'd--custom', // Класс ошибки валидации

            phone: 'd--PHONE', //поле телефона
            email: 'd--EMAIL', //поле почты
            mail: 'd--MAIL', //поле почты
            name: 'd--NAME', //поле Имя
        }

        const config = {
            validate: true, // Нужна валидация формы или нет
            scrollDisable: true, // Отключаем скролл
            clickToBackCloseForm: true, // Закрытие формы при клике на черный фон
        }

        //application object map
        var application = {
            event: {},
            tools: {},
            check: {},
            ajax: {},
            elements: {
                dialog: document.querySelector('.' + className.dialog),
                close: document.querySelector('.' + className.close),
            },
        }

        //AJAX SECTION
        // region application.ajax.send -- Отправка через ajax
        application.ajax.send = function(params){
            return fetch(params.url, {
                method: "POST",
                body: JSON.stringify(params.data),
                //headers:{"content-type": "application/x-www-form-urlencoded"}
                headers:{"content-type": "application/json"}
                //headers:{"content-type": "text/plain"}
            })
                .then(response => response.json())
                .then(data => {
                    return data
                })
                .catch((e) => {
                    console.log(e)
                });
        };
        // endregion
        // region application.ajax.sendText -- Отправка через ajax
        application.ajax.sendText = function(params){
            return fetch(params.url, {
                method: "POST",
                body: JSON.stringify(params.data),
                //headers:{"content-type": "application/x-www-form-urlencoded"}
                headers:{"content-type": "application/json"}
                //headers:{"content-type": "text/plain"}
            })
                .then(response => response.text())
                .then((response) => {
                    return response
                })
                .catch((e) => {
                    console.log(e)
                });
        };
        // endregion

        //CHECK SECTION
        // region application.check.event -- Общая функция проверки кликов
        application.check.event = function(e){
            application.elements.element = e.target

            // region Проверяем был ли клик по крестику
            var el = e.target.closest('.' + className.close)
            if (!!el) application.tools.fadeOut()
            // endregion
            // region Проверяем был ли клик по кнопке с вызовом формы
            el = e.target.closest('.' + className.show)
            if (!!el) {
                var current = el.getAttribute('data-form')

                application.tools.load(current)

                e.preventDefault()
                e.stopPropagation()
            }
            // endregion
            // region Проверяем был ли клик по темному фону, но не форме
            if (e.target.classList.contains(className.dialog) && application.tools.isVisible(application.elements.dialog) && config.clickToBackCloseForm) {
                application.tools.fadeOut()
            }
            // endregion

            // region Инкремент товара в покупке в 1 клик
            el = e.target.closest('.d--product-increment')
            if(!!el){
                var input = document.querySelector('[name="BUY_ONE_CLICK_QUANTITY"]')

                if(!!input) input.value = parseInt(input.value) + 1
            }
            // endregion
            // region Декремент товара в покупке в 1 клик
            el = e.target.closest('.d--product-decrement')
            if(!!el){
                var input = document.querySelector('[name="BUY_ONE_CLICK_QUANTITY"]')

                if(!!input){
                    var val = parseInt(input.value) - 1
                    input.value = (val >= 1 ? val : 1)
                }
            }
            // endregion
            // region При нажатии d--submit делаем валидацию
            if (e.target.closest('.' + className.submit + ':not(.' + className.disabled + ')' + ':not([disabled])')) {
                form = e.target.closest('form');

                if(!!form){
                    if(form.classList.contains('do--restore'))
                        application.tools.setSkipElements(form, form.querySelector('.custom-radio:checked').value)

                    application.check.validate(form)
                }
            }
            // endregion

            // region Submit button Event example -- Восстановление пароля
            if (e.target.closest('.js--d--restore')) {
                var form = e.target.closest('form');

                if(!!form){
                    if(api.formSubmit(form)){
                        let data = {
                            url: '/ajax/user/restore/',
                            callback: 'userRestore',
                            data: {
                                sessid: BX.bitrix_sessid()
                            },
                        };

                        var dop = api.serialize(new FormData(form));
                        data.data = Object.assign(data.data, dop);

                        BX.showWait();

                        clearTimeout(formTimeout);

                        new Promise(resolve => api.sendRequest(data));
                    }
                }
            }
            // endregion
        };
        // endregion
        // region application.check.input -- Проверка изменения текстовых полей
        application.check.input = function(e){
            application.elements.element = e.target

            //Проверяем было ли изменено текстовое поле
            if (e.target.classList.contains(className.validatation) && config.validate) {
                application.check.validate(e.target.closest('form'));
            }
        };
        // endregion
        // region application.check.validate - Валидация форм
        application.check.validate = function(form){
            let flag = 0,
                reg_email = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/,
                reg_phone = /^(\s*)?(\+)?([- _():=+]?\d[- _():=+]?){10,14}(\s*)?$/

            const formElems = [...form.querySelectorAll('.' + className.validatation)]

            for (const formElem of formElems) {
                var value = formElem.value,
                    row = formElem.closest('.' + className.row);

                if (formElem.classList.contains(className.phone)) {
                    if (reg_phone.test(value)) {
                        row.classList.add(className.success);
                        row.classList.remove(className.error);
                    } else {
                        row.classList.remove(className.success);
                        row.classList.add(className.error);
                        flag++;
                    }
                } else if (formElem.classList.contains(className.email)) {
                    if (reg_email.test(value)) {
                        row.classList.add(className.success);
                        row.classList.remove(className.error);
                    } else {
                        row.classList.remove(className.success);
                        row.classList.add(className.error);
                        flag++;
                    }
                } else if (formElem.classList.contains(className.name)) {
                    if (value.length > 2) {
                        row.classList.add(className.success);
                        row.classList.remove(className.error);
                    } else {
                        row.classList.remove(className.success);
                        row.classList.add(className.error);
                        flag++;
                    }
                } else if (formElem.classList.contains(className.mail)) {
                    //Пропускаем фиктивное поля для остановки ботов
                    //Рекомендую вам сменить имя и тип проверки на ботов
                } else {
                    if (value) {
                        row.classList.add(className.success);
                        row.classList.remove(className.error);
                    } else {
                        row.classList.remove(className.success);
                        row.classList.add(className.error);
                        flag++;

                    }
                }
            }

            var policy = form.querySelector('.d--policy')
            if(!!policy){
                if(!policy.checked)
                    flag++;
            }

            let btn = form.querySelector('.d--submit')

            if(!flag){
                if(!!btn)
                    btn.removeAttribute('disabled')
            }else {
                if(!!btn)
                    btn.setAttribute('disabled','disabled')
            }

            return flag ? false : true
        };
        // endregion

        //EVENTS SECTION
        // region application.event.click -- клик
        application.event.click = (e) => application.check.event(e)
        // endregion
        // region application.event.keydown -- нажатия клавиш
        application.event.keydown = (e) => {
            if (e.keyCode === 27) application.tools.fadeOut() //Esc
        }
        // endregion
        // region application.event.change -- Отслеживаем изменения текстовых полей
        application.event.change = (e) => application.check.input(e)
        // endregion
        // region application.event.input -- Отслеживаем ввод в текстовые поля
        application.event.input = (e) => application.check.input(e)
        // endregion

        //TOOLS SECTION
        // region application.tools.fadeOut -- Скрываем диалог
        application.tools.fadeOut = () =>{
            //Возвращаем форму локаций обратно
            let loc = document.querySelector('.d--inner .do--locations')
            if(!!loc){
                document.querySelector('.d--location-box').appendChild(loc)
            }

            let opacity = 1,
                el = application.elements.dialog;

            if (!!el && application.tools.isVisible(el)) {
                el.style.display = "flex";

                var timer = setInterval(() => {
                    if (opacity <= 0.01) {
                        clearInterval(timer);
                        el.style.display = "none";

                        //После сокрытия формы подчищаем все хвосты
                        application.tools.customToolsRemove()

                        application.tools.enableScroll();
                    }
                    el.style.opacity = opacity;
                    opacity -= opacity * 0.1;
                }, 5);
            }
        };
        // endregion
        // region application.tools.fadeIn -- Показываем диалог
        application.tools.fadeIn = () =>{
            let d = application.elements.dialog,
                opacity = 0.01;

            if (d && application.tools.isHidden(d)) {
                d.style.opacity = opacity;
                d.style.display = "flex";

                var timer = setInterval(() => {
                    if (opacity >= 1) {
                        clearInterval(timer);

                        if (config.scrollDisable) application.tools.disableScroll()
                    }
                    d.style.opacity = opacity;
                    opacity += opacity * 0.1;
                }, 5);
            }
        };
        // endregion
        // region application.tools.show -- Показываем форму
        application.tools.show = (form) =>{
            var focus = application.elements.dialog.querySelector( '.' + form + ' .' + className.focus)

            application.tools.customToolsAdd(form);
            application.tools.hideAndShowNeeded(form);
            application.tools.fadeIn();

            if(!!focus) focus.focus();

            startPhoneMask()
        };
        // endregion
        // region application.tools.hideAndShowNeeded -- Если уже видна какая-либо форма, то скрываем ее и показываем нужную
        application.tools.hideAndShowNeeded = (need) => {
            const forms = [...application.elements.dialog.querySelectorAll('.' + className.form)];

            for (const form of forms) {
                if (form.classList.contains(need))
                    form.classList.add(className.activation);
                else
                    form.classList.remove(className.activation);
            }
        };
        // endregion
        // region application.tools.reload -- Перегружаем форму
        application.tools.reload = (form) => {
            //application.tools.hideAndShowNeeded()
            application.tools.load(form)
        };
        // endregion
        // region application.tools.customToolsAdd -- Добавляем кастомные обработчики
        application.tools.customToolsAdd = (formClass) => {
            var form = application.elements.dialog.querySelector('.' + formClass);
            if(!!form){
                if(form.classList.contains(className.custom))
                    application.elements.dialog.classList.add(className.custom);

                if(formClass === 'd--adress'){
                    document.querySelector('.d--dialog').classList.add('d--popup-adres')
                }

                if(formClass === 'do--table'){
                    application.elements.dialog.classList.add('popup--big')
                    form.querySelector('.d--body').innerHTML = application.elements.element.closest('.detail--scu-table').querySelector('.table--form-html').innerHTML
                }
            }
        };
        // endregion
        // region application.tools.customToolsRemove -- Убираем кастомные обработчики формы
        application.tools.customToolsRemove = () => {
            application.elements.dialog.classList.remove(config.customDialogClass)
            application.elements.dialog.classList.remove('d--popup-adres')
            application.elements.dialog.classList.remove('popup--big')

            BX.closeWait()
        };
        // endregion
        // region application.tools.getActiveForm -- Получаем активную форму
        application.tools.getActiveForm = (form) => {
            return application.elements.dialog.querySelector('.' + form)
        }
        // endregion
        // region application.tools.isHidden -- Проверяем скрыта ли форма
        application.tools.isHidden = (el) => {
            return (el.offsetParent === null)
        }
        // endregion
        // region application.tools.isVisible -- Проверяем видна ли форма
        application.tools.isVisible = (el) => {
            return !!el && !!(el.offsetWidth || el.offsetHeight || el.getClientRects().length);
        }
        // endregion
        // region application.tools.serialize -- Сериализириуем данные формы
        application.tools.serialize = (data) => {
            let obj = {};
            for (let [key, value] of data) {
                if(!value) continue;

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
        // region application.tools.reloadPage -- Перезагружаем страницу
        application.tools.reloadPage = (time) => {
            setTimeout(() => {
                document.location.reload(true)
            }, time);
        }
        // endregion
        // region application.tools.enableScroll -- Разрешаем скролл
        application.tools.enableScroll = () => {
            //document.querySelector('html').removeAttribute('style');
            //document.body.removeAttribute('style');
            //window.scrollTo(0, sessionStorage.getItem('scrollPosition')|0);

            document.querySelector('html').removeAttribute('style');
            document.body.removeAttribute('style');
        }
        // endregion
        // region application.tools.disableScroll -- Запрещаем скролл
        application.tools.disableScroll = () => {
            //window.dispatchEvent(new Event('scrollDisabled'));
            //document.body.setAttribute('style', 'height: ' + window.innerHeight + 'px;width: 100%;position: fixed;overflow: hidden;');

            document.querySelector('html').style.height = window.innerHeight + 'px';
            document.body.setAttribute('style', 'overflow: hidden;');
        }
        // endregion
        // region application.tools.load -- Загружаем форму
        application.tools.load = (form, params = {}) => {
            config.scrollDisable = false

            application.elements.dialog.querySelector('.d--inner').className = "d--inner"

            let data = {
                data: {
                    sessid: BX.bitrix_sessid(),
                    name: form,
                    ajax: 'y',
                },
            }

            if(!!params.el)
                data.data.id = params.el

            data.url = '<?=$componentPath?>/ajax.php'

            BX.showWait();

            application.ajax.send(data)
                // выполнится, когда промис завершится, независимо от того, успешно или нет
                //.finally(() => console.log("Промис завершён"))
                // таким образом, индикатор загрузки всегда останавливается, прежде чем мы продолжим
                .then(
                    result => {
                        if (!!result.form){
                            const forms = [...document.querySelectorAll('.d--inner .d--form')];
                            for (const form of forms) {
                                form.remove()
                            }

                            document.querySelector('.d--inner').insertAdjacentHTML('beforeend', result.form)

                            if(form === 'message')
                                aHelper().setCookie('POPUP_SHOWN', 'Y', 1)

                            if(form === 'message2')
                                aHelper().setCookie('POPUP_SHOWN2', 'Y', 1)

                            if(form === 'tg'){
                                aHelper().setCookie('TG_SHOWN', Date.now(), 14)
                                document.querySelector('.d--inner').classList.add('d--bg-trn')
                            }

                            if(form === 'buy')
                                buy(params.el)

                            if(form === 'one_click')
                                one_click()

                            BX.closeWait()
                            application.tools.disableScroll()
                            application.tools.show('do--' + form)

                            if(form === 'buy'){
                                //reloadCatalog()
                                //lazyTimer = window.setTimeout(() => {AT_LAZY.init()},500);
                            }
                        }

                        BX.closeWait()
                    },
                    err => {
                        console.log(err)

                        BX.closeWait()
                    }
                )
                //Ловим ошибки
                .catch(err => console.log(err)
            )
        }
        // endregion
        // region application.tools.insertForm -- Загружаем готовый html формы
        application.tools.insertForm = (data, params = {}) => {
            const forms = [...document.querySelectorAll('.d--inner .d--form')];
            for (const form of forms) {
                form.remove()
            }

            document.querySelector('.d--inner').insertAdjacentHTML('beforeend', data.form)

            application.tools.show('do--' + data.name)

            if (data.name === 'fera'){
                document.querySelector('.d--inner').classList.add('d--fera')

                const phones = [...document.querySelectorAll('input[name="FERA[PHONE]"]')];
                for (const phone of phones)
                    IMask(phone, {mask: '+7 (000) 000-00-00'})
            }

            startPhoneMask()
        }
        // endregion

        //write to global var
        AT.POPUP = application;

        //Отслеживаем системные события
        document.addEventListener('click', application.event.click);
        document.addEventListener('keydown', application.event.keydown);
        document.addEventListener('input', application.event.input);
        document.addEventListener('change', application.event.change);
    });
    // endregion
</script>