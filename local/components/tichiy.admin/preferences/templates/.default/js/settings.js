function setCookie (cName, cValue, expDays) { // eslint-disable-line camelcase
    let date = new Date();
    date.setTime(date.getTime() + (expDays * 24 * 60 * 60 * 1000));
    const expires = "expires=" + date.toUTCString();
    document.cookie = cName + "=" + cValue + "; " + expires + "; path=/";
}

function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
}

var checkOrder = function(response, params){
    let results = document.querySelector('.js--check-order-result')

    if(!!results && response)
        results.innerHTML = '<pre>' + response + '</pre>'
}

function kmpSearch(pattern, text){
    // Searches for the given pattern string in the given text string using the Knuth-Morris-Pratt string matching algorithm.
    // If the pattern is found, this returns the index of the start of the earliest match in 'text'. Otherwise -1 is returned.
    if (pattern.length == 0)
        return 0; // Immediate match

    // Compute longest suffix-prefix table
    var lsp = [0]; // Base case
    for (var i = 1; i < pattern.length; i++) {
        var j = lsp[i - 1]; // Start by assuming we're extending the previous LSP
        while (j > 0 && pattern.charAt(i) != pattern.charAt(j))
            j = lsp[j - 1];
        if (pattern.charAt(i) == pattern.charAt(j))
            j++;
        lsp.push(j);
    }

    // Walk through text string
    var j = 0; // Number of chars matched in pattern
    for (var i = 0; i < text.length; i++) {
        while (j > 0 && text.charAt(i) != pattern.charAt(j))
            j = lsp[j - 1]; // Fall back in the pattern
        if (text.charAt(i) == pattern.charAt(j)) {
            j++; // Next char matched, increment position
            if (j == pattern.length)
                return i - (j - 1);
        }
    }
    return -1; // Not found
}

document.addEventListener("DOMContentLoaded", function () {
    let form = document.querySelector('.settings_form'),
        loader = document.querySelector('.settings_form')

    function sendAjax(params){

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
                loader.classList.remove('--loader')
            })
            /*.then(response => response.json())
            .then(data => {
                BX.closeWait()
                window[params.callback](data, params)
            })*/
            .catch((e) => {
                loader.classList.remove('--loader')
                console.log(e)
                BX.closeWait()
            });
    }

    document.addEventListener('click', function (e) {
        var el = e.target;

        var target = el.closest('.opt--section:not(.--selected)')
        if(!!target){
            let menu = document.querySelectorAll('.opt--section');
            for (let i = 0; i < menu.length; i++)
                menu[i].classList.remove('--selected');

            setCookie('SELECTED_OPTION',target.getAttribute('data-name'),365);

            target.classList.add('--selected');

            menu = document.querySelectorAll('.settings--tab');
            for (let i = 0; i < menu.length; i++)
                menu[i].classList.remove('--selected')

            document.querySelector('.settings--tab.' + target.getAttribute('data-name')).classList.add('--selected')
        }

        target = el.closest('.settings--block-name')
        if(!!target){
            let parent = target.closest('.settings--block')

            if (parent.classList.contains('--opened')){
                parent.classList.remove('--opened')
            }else{
                parent.classList.add('--opened')
            }
        }

        target = el.closest('.js--check-order')
        if(!!target){
            let parent = target.closest('.custom--box'),
                input = parent.querySelector('.js--order-id')

            if(input.value.length > 0){
                parent.classList.remove('--error')

                let data = {
                    url: '/api/order/check/',
                    callback: 'checkOrder',
                    data: {
                        sessid: BX.bitrix_sessid(),
                        orderID: input.value
                    },
                };

                new Promise(resolve => sendAjax(data));
            }else{
                parent.classList.add('--error')
            }
        }

        target = el.closest('.settings--button')
        if(!!target){
            loader.classList.add('--loader')

            let data = {
                url: '/local/api/settings/save/',
                callback: 'collectData',
                data: {
                    sessid: BX.bitrix_sessid(),
                    options: {}
                },
            };

            let settings = document.querySelectorAll('.settings--row'),
                params = {},
                obj = {}

            for (let i = 0; i < settings.length; i++){
                var name = settings[i].getAttribute('data-name'),
                    option = {},
                    type = settings[i].getAttribute('data-type')

                if(type === 'file'){
                    var fileInput = settings[i].querySelector('[name="options[' + name + ']"]')

                    if(!!fileInput){
                        if (!fileInput.getAttribute ('id')){
                            option = {
                                id: fileInput.value,
                                field: 'file_delete'
                            }
                        }
                    }
                    if(!!settings[i].querySelector('[name="options[' + name + '][name]"]')){
                        let formData = new FormData();
                        formData.append('sessid', BX.bitrix_sessid());

                        let fileInput = settings[i].querySelector('.adm-fileinput-drag-area-input');
                        console.log(fileInput.files)
                        for (let i = 0; i < fileInput.files.length; i++) {
                            formData.append('files[]', fileInput.files[i]);
                            //console.log(fileInput.files[i])
                        }

                        for (let [key, value] of formData.entries()) {
                            console.log(`${key}: ${value}`);
                        }

                        console.log(settings[i].querySelectorAll('[name="options[' + name + '][name]"]'))

                        option = {
                            name: settings[i].querySelector('[name="options[' + name + '][name]"]').value,
                            type: settings[i].querySelector('[name="options[' + name + '][type]"]').value,
                            tmp_name: settings[i].querySelector('[name="options[' + name + '][tmp_name]"]').value,
                            size: settings[i].querySelector('[name="options[' + name + '][size]"]').value,
                            error: settings[i].querySelector('[name="options[' + name + '][error]"]').value,
                            field: 'file'
                        }
                    }

                    if(Object.keys(option).length === 0){
                        option = {
                            field: 'fileDontUpdate'
                        }
                    }

                    obj[name] = JSON.stringify(option)
                }else{
                    params = settings[i].querySelectorAll('[name]')
                    for (let j = 0; j < params.length; j++){
                        switch (params[j].getAttribute('type')) {
                            case 'checkbox':
                                option = Number(params[j].checked)
                                break;
                            default:
                                //if(params[j].value !== ''){
                                if(params.length === 1)
                                    option = params[j].value
                                else
                                    option[j] = params[j].value
                                //}
                                break;
                        }
                    }
                    obj[name] = option
                }
            }

            data.data.options = Object.assign(data.data.options, obj);
            console.log(data)
            new Promise(resolve => sendAjax(data));
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    document.addEventListener('click', function (e) {
        var el = e.target;

        //Показываем\скрываем фейк выпадающий список
        var target = el.closest('.select--list-visible')
        if(!!target){
            var span = target.querySelector('span'),
                parent = target.closest('.select--list'),
                opened = parent.classList.contains('opened');

            let selects = document.querySelectorAll('.select--list.opened');
            for (let i = 0; i < selects.length; i++)
                selects[i].classList.remove('opened');

            if(opened){
                parent.classList.remove('opened')
            }else{
                parent.classList.add('opened')
            }
        }

        //Выбираем вариант фейка выпадающего списка
        target = el.closest('.select--list-item')
        if(!!target){
            var parent = target.closest('.select--list'),
                visible = parent.querySelector('.select--list-visible span'),
                id = target.getAttribute('data-value'),
                input = parent.querySelector('[type="hidden"]'),
                temp, text = '', data = [];

            parent.classList.remove('opened')

            if(!!input && input.value){
                temp = JSON.parse(input.value)
                if(temp.indexOf(id) >= 0){
                    data = temp.filter(item => !(item === id));
                }else{
                    temp.push(id)
                    data = temp
                }
            }else{
                data.push(id)
            }

            input.value = JSON.stringify(data)

            if(data.length > 0){
                for (let i = 0; i < data.length; i++){
                    if(text) text += ', <br>'
                    text += parent.querySelector('[data-value="' + data[i] + '"]').textContent
                }
            }else{
                text = 'Сделайте выбор'
            }

            visible.innerHTML = text

            /*
                        let selects = parent.querySelectorAll('.select--list-item');
                        for (let i = 0; i < selects.length; i++)
                            selects[i].classList.remove('selected');

                        target.classList.add('selected');

             */
            if(target.classList.contains('selected')){
                target.classList.remove('selected')
            }else{
                target.classList.add('selected')
            }


        }

        target = e.target.closest('.select--search-clean')
        if (!!target) {
            inp = target.closest('.select--list-search').querySelector('input')
            inp.value = ''

            var items = target.closest('.select--list').querySelectorAll('.select--list-item')
            for (let i = 0; i < items.length; i++) {
                items[i].classList.remove('--hidden')
            }
        }

        //Скрываем фейковые селекты при любом клике вовне
        target = el.closest('.select--list')
        if(!!target) {
        }else{
            let selects = document.querySelectorAll('.select--list');
            for (let i = 0; i < selects.length; i++)
                selects[i].classList.remove('opened');
        }
    });

    document.addEventListener("input", function (e) {
        var inp = e.target.closest('.js--select-search')
        if (!!inp) {
            let search = inp.value.toString().toLowerCase(),
                parent = inp.closest('.select--list-items'),
                name = parent.querySelectorAll('.select--list-item')

            //if(search.length > 2){
            for (let i = 0; i < name.length; i++) {
                if (search.length < 1) {
                    name[i].classList.remove('--hidden');
                } else {
                    text = name[i].textContent.toString().toLowerCase();

                    if (kmpSearch(search, '0' + text) < 1)
                        name[i].classList.add('--hidden');
                    else
                        name[i].classList.remove('--hidden');
                }
            }
            //}
        }
    })
});