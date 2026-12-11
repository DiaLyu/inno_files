( function () {
    'use strict';

    // Флаг, что Метрика уже загрузилась.
    var loadedMetrica = false,
        // Переменная для хранения таймера.
        timerId;

    // Для бота Яндекса грузим Метрику сразу без "отложки",
    // чтобы в панели Метрики были зелёные кружочки
    // при проверке корректности установки счётчика.
    if ( navigator.userAgent.indexOf( 'YandexMetrika' ) > -1 ) {
        loadMetrica();
    } else {
        // Подключаем Метрику, если юзер начал скроллить.
        window.addEventListener( 'scroll', loadMetrica, {passive: true} );

        // Подключаем Метрику, если юзер коснулся экрана.
        window.addEventListener( 'touchstart', loadMetrica );

        // Подключаем Метрику, если юзер дернул мышкой.
        document.addEventListener( 'mouseenter', loadMetrica );

        // Подключаем Метрику, если юзер кликнул мышкой.
        document.addEventListener( 'click', loadMetrica );

        // Подключаем Метрику при полной загрузке DOM дерева,
        // с "отложкой" в 1 секунду через setTimeout,
        // если пользователь ничего вообще не делал (фоллбэк).
        document.addEventListener( 'DOMContentLoaded', loadFallback );
    }

    function loadFallback() {
        console.log('start')
        timerId = setTimeout( loadMetrica, 7000 );
    }

    function loadMetrica( e ) {
        console.log('finish')
        // Пишем отладку в консоль браузера.
        if ( e && e.type ) {
            console.log( e.type );
        } else {
            console.log( 'DOMContentLoaded' );
        }

        // Если флаг загрузки Метрики отмечен,
        // то ничего более не делаем.
        if ( loadedMetrica ) return

        //Metrika
        //Yandex.Metrika counter
        (function (d, w, c) { (w[c] = w[c] || []).push(function() { try { w.yaCounter94943930 = new Ya.Metrika(
            { id:94943930, clickmap:true, trackLinks:true, accurateTrackBounce:true, webvisor:true }
        ); } catch(e) { } }); var n = d.getElementsByTagName("script")[0], s = d.createElement("script"), f = function ()
            { n.parentNode.insertBefore(s, n); }
        ; s.type = "text/javascript"; s.async = true; s.src = "https://mc.yandex.ru/metrika/watch.js"; if (w.opera == "[object Opera]")
        { d.addEventListener("DOMContentLoaded", f, false); }
        else
        { f(); }
        })(document, window, "yandex_metrika_callbacks");


        var _tmr = window._tmr || (window._tmr = []);
        _tmr.push({id: "3700663", type: "pageView", start: (new Date()).getTime()});
        (function (d, w, id) {
            if (d.getElementById(id)) return;
            var ts = d.createElement("script"); ts.type = "text/javascript"; ts.async = true; ts.id = id;
            ts.src = "https://top-fwz1.mail.ru/js/code.js";
            var f = function () {var s = d.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ts, s);};
            if (w.opera == "[object Opera]") { d.addEventListener("DOMContentLoaded", f, false); } else { f(); }
        })(document, window, "tmr-code");

        // Отмечаем флаг, что Метрика загрузилась,
        // чтобы не загружать её повторно при других
        // событиях пользователя и старте фоллбэка.
        loadedMetrica = true;

        // Очищаем таймер, чтобы избежать лишних утечек памяти.
        clearTimeout( timerId );

        // Отключаем всех наших слушателей от всех событий,
        // чтобы избежать утечек памяти.
        window.removeEventListener( 'scroll', loadMetrica );
        window.removeEventListener( 'touchstart', loadMetrica );
        document.removeEventListener( 'mouseenter', loadMetrica );
        document.removeEventListener( 'click', loadMetrica );
        document.removeEventListener( 'DOMContentLoaded', loadFallback );
    }
} )()
