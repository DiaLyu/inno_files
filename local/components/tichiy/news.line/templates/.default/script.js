document.addEventListener("DOMContentLoaded", function () {
    // region Инициализируем все слайдеры товаров
    let hits = document.querySelectorAll('.sections--single-slide');

    for (let i = 0; i < hits.length; i++){
        options = {
            perPage: 4,
            gap: 30,
            //type   : 'loop',
            interval : 15000,
            rewind : true,
            autoplay : false,
            arrows : false,
            pagination : true,
            breakpoints: {
                1024: {
                    perPage: 3,
                },
                767: {
                    perPage: 2,
                },
            },
        };

        var hitSplide = new Splide(hits[i], options);
        hitSplide.mount(window.splide.Extensions);
    }
    // endregion
});