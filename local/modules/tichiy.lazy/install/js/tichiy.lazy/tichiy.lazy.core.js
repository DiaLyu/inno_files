let lazyTimer

BX.ready(function() {
    BX.addCustomEvent('onAjaxSuccess', function () {
        window.clearTimeout(lazyTimer);
        lazyTimer = window.setTimeout(() => {AT_LAZY.init()},400);
    });
})

// region AT_LAZY - Обработка lazy изображений
let AT_LAZY = {};

document.addEventListener("DOMContentLoaded", function () {
    //Строгий режим
    "use strict";

    const lazyOptions = {
        // родитель целевого элемента - область просмотра
        root: null,
        // без отступов
        rootMargin: '0px',
        // процент пересечения - половина изображения
        threshold: .1
    }

    //app object map
    var app = {
        tools: {},
        elem: {},
        vars: {
            //Classes
            attr:           'data-lazy',
            loaded:         'data-loaded',
        },
    }

    //TOOLS SECTION
    // region app.tools.deactivate -- Отключаем прослушиватель полностью
    app.tools.deactivate = () => {
        observer.disconnect();
    }
    // endregion
    // region app.tools.getLazyElems -- Получаем все элементы на странице нуждающиеся в lazy-load
    app.tools.getLazyElems = (params, data = false) => {
        app.elem = [...document.querySelectorAll('[' + app.vars.attr + ']')]
    }
    // endregion
    // region app.tools.setObserver -- Получаем все элементы на странице нуждающиеся в lazy-load
    app.tools.setObserver = (params, data = false) => {
        for (const el of app.elem) {
            // Создаем новый observer (наблюдатель)
            let observer = new IntersectionObserver(function (entries, obs) {
                entries.forEach(function (entry) {
                    // Если элемент в зоне видимости, то ничего не происходит
                    if (!entry.isIntersecting) return;

                    // Отключаем «наблюдатель»
                    obs.unobserve(entry.target);

                    BX.onCustomEvent('onLazyLoad');

                    //Обрабатываем
                    var src = entry.target.getAttribute('data-src')
                    if(src){
                        entry.target.src = src
                        entry.target.removeAttribute(app.vars.attr)
                        entry.target.setAttribute(app.vars.loaded, 'true')
                    }

                    var bg = entry.target.getAttribute('data-bg')
                    if(bg){
                        entry.target.removeAttribute('data-bg')
                        entry.target.removeAttribute(app.vars.attr)
                        entry.target.classList.add(app.vars.loaded)
                        entry.target.classList.remove(app.vars.attr)
                        entry.target.style.backgroundImage="url(" + bg + ")"
                    }

                    entry.target.removeAttribute(app.vars.attr)
                });
            }, lazyOptions);

            // Прикрепляем элемент к «наблюдателю»
            observer.observe(el);
        }
    }
    // endregion

    //LOAD SECTION
    // region app.init -- Инициализация
    app.init = () => {
        app.tools.getLazyElems()
        app.tools.setObserver()
    }
    // endregion

    app.init()

    //write to global var
    AT_LAZY = app;
});
// endregion
