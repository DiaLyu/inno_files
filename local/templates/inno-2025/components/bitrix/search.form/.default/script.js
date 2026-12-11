/*
var searchTitle = function(response, params){
    BX.closeWait()
    console.log(response)
    if(!!response.HTML){
        params.results.innerHTML = aHelper().htmlspecialchars(response.HTML)
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const searchResults = [...document.querySelectorAll('.js--search-result')];

    document.addEventListener('click', function (e) {
        //Поиск в шапке
        target = e.target.closest('.js--search-button')
        if(!!target){
            let parent = target.closest('form')
            if(parent.querySelector('.input-search').value.length > 3) {
                e.preventDefault()
                e.stopPropagation()

                let data = {
                    data: {
                        sessid: BX.bitrix_sessid(),
                        q: parent.querySelector('.input-search').value
                    },
                }

                data.url = '/api/search/title/'
                data.callback = 'searchTitle'
                data.results = parent.closest('.search--box').querySelector('.js--search-result')

                new Promise(resolve => aHelper().sendRequest(data));
            }
        }

        //Закрываем панель поиска
        target = e.target.closest('.search--box')
        if(!!target){

        }else{
            for (const searchResult of searchResults) {
                searchResult.innerHTML = ''
            }
        }
    });

    document.addEventListener('input', function (e) {
        var target = e.target

        var input = target.classList.contains('js--search')
        if(input){
            let parent = target.closest('form')

            e.preventDefault()
            e.stopPropagation()

            if(target.value.length > 3){
                let data = {
                    data: {
                        sessid: BX.bitrix_sessid(),
                        q: target.value
                    },
                }

                data.url = '/api/search/title/'
                data.callback = 'searchTitle'
                data.results = parent.closest('.search--box').querySelector('.js--search-result')

                new Promise(resolve => aHelper().sendRequest(data));
            }
        }
    })
});
*/

document.addEventListener("DOMContentLoaded", function () {
    document.addEventListener('click', function (e) {
        var el = e.target;

        //Очистка поиска
        var target = el.closest('.clear--icon')
        if(!!target){
            var parent = target.closest('.search--form')

            parent.querySelector('input').value = ''
            parent.classList.remove('active')
        }

        //Показ поиска
        target = el.closest('.search--mobile-btn')
        if(!!target){
            var parent = target.closest('header')

            if(parent.classList.contains('search')){
                parent.classList.remove('search')
            }else{
                parent.classList.add('search')
            }
        }

        //Сокрытие поиска
        target = el.closest('.search--close-icon')
        if(!!target){
            target.closest('header').classList.remove('search')
        }
    });

    document.addEventListener('change', function (e) {
        var el = e.target;

        //Показываем\скрываем фейк выпадающий список
        if(el.classList.contains('catalog--search-input')){
            if(el.value.length > 3){
                el.closest('.search--form').classList.add('active')
            }else {
                el.closest('.search--form').classList.remove('active')
            }
        }
    });

    document.addEventListener('input', function (e) {
        var el = e.target;

        //Показываем\скрываем фейк выпадающий список
        if(el.classList.contains('catalog--search-input')){
            if(el.value.length > 3){
                el.closest('.search--form').classList.add('active')
            }else {
                el.closest('.search--form').classList.remove('active')
            }
        }
    });
});