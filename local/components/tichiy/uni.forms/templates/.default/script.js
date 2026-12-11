var changeCity = function (text){
    aHelper().setCookie('GEO_CITY', text, 365, 'new.naparnik.expert')

    const jsCities = [...document.querySelectorAll('.header--loc span')];
    for (const jsCitY of jsCities) {
        jsCitY.innerHTML = text
    }

    AT.POPUP.tools.fadeOut()
    AT.POPUP.tools.reloadPage(0)
}

var sendAuth = function (data){
    AT.POPUP.ajax.send(data)
        // выполнится, когда промис завершится, независимо от того, успешно или нет
        //.finally(() => console.log("Промис завершён"))
        // таким образом, индикатор загрузки всегда останавливается, прежде чем мы продолжим
        .then(
            result => {
                BX.closeWait()

                console.log(result)

                if(result.NUMBER === 1){
                    let parent = data.form.closest('.d--form')

                    parent.querySelector('.d--title').innerHTML = 'Введите код из смс'

                    data.form.querySelector('.d--auth-phone').innerHTML = data.data.phone
                    data.form.classList.add('--sended')

                    initCaptcha(data.form, 'sendSMS')

                    //Запуск таймера
                    let authTimer = data.form.querySelector('.d--auth-timer span')
                    let seconds = BX.message('SMS_WAIT_TIME')

                    let atimer = setInterval(() => {
                        if(seconds < 1) {
                            data.form.querySelector('.d--auth-timer').innerHTML = '<div class="d--auth-phone-new">Отправить новый код</div>'
                            clearInterval(atimer);
                        }

                        if(!!authTimer)
                            authTimer.textContent = seconds;

                        seconds -= 1;
                    }, 999);

                    //AT.POPUP.tools.load('user-delete-thanks')
                }else if(result.NUMBER === 3){
                    AT.POPUP.tools.load('reg')
                }else if(result.NUMBER === 5){
                    AT.POPUP.tools.load('auth')
                }else{
                    //AT.POPUP.tools.load('user-delete-error')
                }
            },
            err => {
                BX.closeWait()

                console.log(err)

                AT.POPUP.tools.load('user-delete-error')
            }
        )
        //Ловим ошибки
        .catch(err => console.log(err));
}

var Authorize = function (data){
    AT.POPUP.ajax.send(data)
        // выполнится, когда промис завершится, независимо от того, успешно или нет
        //.finally(() => console.log("Промис завершён"))
        // таким образом, индикатор загрузки всегда останавливается, прежде чем мы продолжим
        .then(
            result => {
                BX.closeWait()

                console.log(result)

                if(result.NUMBER === 1){
                    AT.POPUP.tools.load('auth-thanks')
                }else if(result.NUMBER === 3){
                    AT.POPUP.tools.load('reg')
                }else if(result.NUMBER === 2){
                    AT.POPUP.tools.load('auth-error-code')
                }else if(result.NUMBER === 4){
                    AT.POPUP.tools.load('auth-error-attamps')
                }else{
                    AT.POPUP.tools.load('auth-error')
                }
            },
            err => {
                BX.closeWait()

                console.log(err)

                AT.POPUP.tools.load('user-delete-error')
            }
        )
        //Ловим ошибки
        .catch(err => console.log(err));
}

var sendRegister = function (data){
    AT.POPUP.ajax.send(data)
        // выполнится, когда промис завершится, независимо от того, успешно или нет
        //.finally(() => console.log("Промис завершён"))
        // таким образом, индикатор загрузки всегда останавливается, прежде чем мы продолжим
        .then(
            result => {
                BX.closeWait()

                console.log(result)

                if(result.NUMBER === 1){
                    AT.POPUP.tools.load('reg-thanks')
                }else if(result.NUMBER === 3){
                    AT.POPUP.tools.load('reg')
                }else if(result.NUMBER === 2){
                    AT.POPUP.tools.load('auth-error-code')
                }else if(result.NUMBER === 4){
                    AT.POPUP.tools.load('auth-error-attamps')
                }else{
                    AT.POPUP.tools.load('reg-error')
                }
            },
            err => {
                BX.closeWait()

                console.log(err)

                AT.POPUP.tools.load('user-delete-error')
            }
        )
        //Ловим ошибки
        .catch(err => console.log(err));
}

document.addEventListener("DOMContentLoaded", function () {
    const cities = [...document.querySelectorAll('.location--city')];
    for (const city of cities) {
        city.addEventListener('click', function (e) {
            changeCity(city.textContent)
        })
    }

    document.addEventListener('input', function (e) {
        if(e.target.classList.contains('d--SMS')){
            let parent = e.target.closest('form'),
                but = parent.querySelector('.d--submit')

            if(e.target.value.length === 4){
                but.removeAttribute('disabled')
            }else{
                but.setAttribute('disabled','disabled')
            }
        }
    })

    document.addEventListener('change', function (e) {
        //Отмечаем соглашение в политикой конфиденциальности
        if(e.target.classList.contains('d--policy')){
            let parent = e.target.closest('form'),
                but = parent.querySelector('.d--submit'),
                checked = AT.POPUP.check.validate(parent)

            if(e.target.checked && checked){
                but.removeAttribute('disabled')
            }else{
                but.setAttribute('disabled','disabled')
            }
        }

        let el = e.target.closest('#image-upload-rev');
        if(!!el) {
            let parent = el.closest('form')

            if(!!parent){
                /*
                //Ставим ограничение на кол-во файлов
                let inputError = parent.querySelector('.input__file-error')
                if (el.files.length > 3) {
                    el.value = '';
                    inputError.innerHTML = 'Вы превысыли лимит фотографий. Пожалуйста, добавьте не более 3'
                    inputError.classList.add('--show')
                    return
                }else{
                    inputError.innerHTML = ''
                    inputError.classList.remove('--show')
                }

                //Делаем галерею из добавленных фото
                const curFiles = parent.querySelector('#image-upload-rev').files;
                const gallery = parent.querySelector('#gallery');
                gallery.innerHTML = ''; // очищаем галерею от прежних миниатюр

                for(const file of curFiles) {
                    const imageObjectUrl = URL.createObjectURL(file);

                    const divElement = document.createElement('div');
                    divElement.classList.add('review--popup-img')

                    const imgElement = document.createElement('img');
                    imgElement.src = imageObjectUrl; // каждому изображению свойственно иметь свой URL

                    divElement.appendChild(imgElement);

                    gallery.appendChild(divElement); // галерея пополняется с каждой новой загрузкой 🖼️
                }
                */

                let label = el.nextElementSibling,
                    labelVal = 'Загрузить резюме';

                const curFiles = parent.querySelector('#image-upload-rev').files;

                let countFiles = '';
                if (curFiles && curFiles.length >= 1)
                    countFiles = curFiles.length;

                if (countFiles)
                    parent.querySelector('.input__file-button-text').innerText = 'Выбрано файлов: ' + countFiles;
                else
                    parent.querySelector('.input__file-button-text').innerText = labelVal;
            }
        }
    })

    var showTG = () => {
        setTimeout(() => {
            AT.POPUP.tools.load('tg')
        }, 40000)
    }

    var difInDate = (date, twoWeeksInMs) => {
        const startDate = new Date(); // Пример начальной даты
        const endDate = new Date(date);   // Пример конечной даты (3 недели спустя)

        // Разница между датами в миллисекундах
        const differenceMs = endDate.getTime() - startDate.getTime();

        // Проверка условия
        if (differenceMs > twoWeeksInMs) {
            return true
        }else {
            return false
        }
    }

    document.addEventListener('click', function (e) {
        var target = e.target

        //Закрываем форму с qr
        var el = target.closest('.qr--btn-close')
        if(!!el){
            aHelper().setCookie('TG_DELETE', Date.now(), 1)
            AT.POPUP.tools.hideAndShowNeeded()
            AT.POPUP.tools.fadeOut()
        }

        //Обратный звонок
        var el = target.closest('.do--locations .bx-ui-sls-variant')
        if(!!el){
            changeCity(el.querySelector('.newFilLCode').getAttribute('data-name'))
        }

        // region Купить в 1 клик
        el = target.closest('.js--one-click:not([disabled])')
        if(!!el){
            e.stopPropagation()
            e.preventDefault()

            let parent          = el.closest('form'),
                element = document.querySelector('.js--product'),
                phone           = parent.querySelector('input.d--PHONE'),
                name            = parent.querySelector('input.d--NAME'),
                mail            = parent.querySelector('input.d--MAIL'),
                prouct_name     = element.getAttribute('data-name'),
                prouct_link     = element.getAttribute('data-link'),
                prouct_id       = element.getAttribute('data-id')

            if(aHelper().formSubmit(parent)){
                el.setAttribute('disabled', 'disabled')

                let data = {
                    data: {
                        sessid:         BX.bitrix_sessid(),
                        phone:          phone.value,
                        mail:           mail.value,
                        name:           name.value,
                        PRODUCT_NAME:   prouct_name,
                        PRODUCT_LINK:   prouct_link,
                        PRODUCT_ID:     prouct_id,
                    },
                }

                data.url = '/local/api/form/oneclick/'

                BX.showWait();

                AT.POPUP.ajax.send(data)
                    // выполнится, когда промис завершится, независимо от того, успешно или нет
                    //.finally(() => console.log("Промис завершён"))
                    // таким образом, индикатор загрузки всегда останавливается, прежде чем мы продолжим
                    .then(
                        result => {
                            BX.closeWait()

                            //ym(54907387,'reachGoal','b1c')

                            AT.POPUP.tools.load('thanks')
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
        }
        // endregion

        // region Обратный звонок
        el = target.closest('.js--recall:not([disabled])')
        if(!!el){
            e.stopPropagation()
            e.preventDefault()

            let parent = el.closest('form'),
                phone = parent.querySelector('input.d--PHONE'),
                mail = parent.querySelector('input.d--MAIL'),
                name = parent.querySelector('input.d--NAME')

            if(aHelper().formSubmit(parent)){
                el.setAttribute('disabled', 'disabled')

                let data = {
                    data: {
                        sessid: BX.bitrix_sessid(),
                        name: name.value,
                        phone: phone.value,
                        mail: mail.value,
                    },
                }

                data.url = '/api/form/recall/'

                BX.showWait();

                //new Promise(resolve => aHelper().sendRequest(data));

                AT.POPUP.ajax.send(data)
                    // выполнится, когда промис завершится, независимо от того, успешно или нет
                    //.finally(() => console.log("Промис завершён"))
                    // таким образом, индикатор загрузки всегда останавливается, прежде чем мы продолжим
                    .then(
                        result => {
                            BX.closeWait()

                            AT.POPUP.tools.load('thanks')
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
        }
        // endregion

        //region Отклик на вакансию
        el = target.closest('.js--vakancy-add:not([disabled])')
        if(!!el){
            e.stopPropagation()
            e.preventDefault()

            let form = el.closest('form')

            if(aHelper().formSubmit(form)) {

                let formData = new FormData(form);
                formData.append('sessid', BX.bitrix_sessid());

                let fileInput = form.querySelector('#image-upload-rev');
                for (let i = 0; i < fileInput.files.length; i++) {
                    formData.append('files[]', fileInput.files[i]);
                    //console.log(fileInput.files[i])
                    // 'files[]' – это массив файлов, а не единичный элемент.
                }

                BX.showWait();

                el.setAttribute('disabled', 'disabled')

                //new Promise(resolve => helper().sendRequest(data));
                new Promise(resolve => fetch('/local/api/vakancy/add/', { method: 'POST', body: formData })
                    /*.then(response => response.text())
                    .then((response) => {
                        console.log(response)
                    })*/
                    .then(response => response.json())
                    .then(data => {
                        if(data.NUMBER === 1){
                            AT.POPUP.tools.load('vakancy-thanks')
                        }else{
                            AT.POPUP.tools.load('vakancy-error')
                        }
                    })
                    .catch((e) => {
                        console.log(e)
                    })
                );
            }
        }
        // endregion

        //region Задан вопрос faq
        el = target.closest('.js--faq-add:not([disabled])')
        if(!!el){
            e.stopPropagation()
            e.preventDefault()

            let form = el.closest('form')

            if(aHelper().formSubmit(form)) {

                let formData = new FormData(form);
                formData.append('sessid', BX.bitrix_sessid());

                BX.showWait();

                el.setAttribute('disabled', 'disabled')

                //new Promise(resolve => helper().sendRequest(data));
                new Promise(resolve => fetch('/local/api/faq/add/', { method: 'POST', body: formData })
                    /*.then(response => response.text())
                    .then((response) => {
                        console.log(response)
                    })*/
                    .then(response => response.json())
                    .then(data => {
                        console.log(data)
                        if(data.NUMBER === 1){
                            AT.POPUP.tools.load('faq-thanks')
                        }else{
                            AT.POPUP.tools.load('error')
                        }
                    })
                    .catch((e) => {
                        console.log(e)
                    })
                );
            }
        }
        // endregion
    })

    if(aHelper().getCookie('TG_DELETE')){
        //console.log('Скрыто')
        // Количество миллисекунд в двух неделях
       // 30 * 24 * 60 * 60 * 1000; // 30 дней * 24 часа * 60 минут * 60 секунд * 1000 миллисекунд
        if(difInDate(aHelper().getCookie('TG_DELETE'), 30 * 24 * 60 * 60 * 1000)){
            //console.log('Прошло больше 2 недель')
            showTG()
        }
    }else if(aHelper().getCookie('TG_SHOWN')){
        //console.log('Не скрыто.')
        if(difInDate(aHelper().getCookie('TG_SHOWN'), 14 * 24 * 60 * 60 * 1000)){
            //console.log('С момента закрытия прошло больше 14 дней')
            showTG()
        }else {
            //console.log('С момента закрытия прошло меньше 14 дней')
        }
    }else {
        //console.log('Не скрыто. Не было показано')
        showTG()
    }
})