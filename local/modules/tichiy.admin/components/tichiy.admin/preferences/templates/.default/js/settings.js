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
                        if (!fileInput.getAttribute('id')){
                            option = {
                                id: fileInput.value,
                                field: 'file_delete'
                            }
                        }
                    }

                    if(!!settings[i].querySelector('[name="options[' + name + '][name]"]')){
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