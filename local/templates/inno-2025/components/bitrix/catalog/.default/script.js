document.addEventListener("DOMContentLoaded", function () {
    document.addEventListener('click', function (e) {
        var el = e.target;

        //Показываем\скрываем фейк выпадающий список
        var target = el.closest('.js--text-more')
        if(!!target){
            var parent = target.closest('.catalog--text-block')

            if(parent.classList.contains('active')){
                parent.classList.remove('active')
            }else{
                parent.classList.add('active')
            }
        }

        /*
        //Очистка поиска
        var target = el.closest('.clear--icon')
        if(!!target){
            var parent = target.closest('.catalog--search-form')

            parent.querySelector('input').value = ''
            parent.classList.remove('active')
        }
        */
    });
/*
    document.addEventListener('change', function (e) {
        var el = e.target;

        //Показываем\скрываем фейк выпадающий список
        if(el.classList.contains('catalog--search-input')){
            if(el.value.length > 3){
                el.closest('.catalog--search-form').classList.add('active')
            }else {
                el.closest('.catalog--search-form').classList.remove('active')
            }
        }
    });

    document.addEventListener('input', function (e) {
        var el = e.target;

        //Показываем\скрываем фейк выпадающий список
        if(el.classList.contains('catalog--search-input')){
            if(el.value.length > 3){
                el.closest('.catalog--search-form').classList.add('active')
            }else {
                el.closest('.catalog--search-form').classList.remove('active')
            }
        }
    });

 */
});