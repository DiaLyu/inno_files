var aHelper = (function(config) {
    config = Object.assign({
        validatationClass:      'd--required',
        errorClass:             '--error',
        successClass:           '--success',
        lazyDelay:              5000,
        loaded:                 false,
    }, config);

    var api = {
        //Простой lazy load
        lazyLoad: function() {
            //Блок замены src изображений для товаров в галерее
            if(document.querySelector( '.js--lazy' )){
                let cl = !config.loaded ? '.js--lazy:not([data-delayed])' : '.js--lazy',
                    zoomPic = document.querySelectorAll(cl);

                for (let i = 0; i < zoomPic.length; i++){
                    if(zoomPic[i].getAttribute('data-type') && zoomPic[i].getAttribute('data-src')){
                        if(screen.width < 700 && !!zoomPic[i].getAttribute('data-small')){
                            zoomPic[i].style.backgroundImage = "url('" + zoomPic[i].getAttribute('data-small') + "')"
                        }else{
                            switch (zoomPic[i].getAttribute('data-type')) {
                                case 'background':
                                    zoomPic[i].style.backgroundImage = "url('" + zoomPic[i].getAttribute('data-src') + "')"
                                    break;
                                case 'image':
                                    zoomPic[i].setAttribute('src', zoomPic[i].getAttribute('data-src'))
                                    break;
                                default:
                                    zoomPic[i].setAttribute('href', zoomPic[i].getAttribute('data-src'));
                                    break;
                            }
                        }
                    }
                    zoomPic[i].classList.remove('js--lazy')
                }

                config.loaded = true
                setTimeout(() => api.lazyLoad(), config.lazyDelay)
            }
        },
        //Предзагрузка изображений
        preload: function() {
            let preload = document.querySelectorAll('.js--item-image');

            if(preload.length > 0){
                var images = [];

                Object.keys(preload).forEach(function(k) {
                    images.push(preload[k].value);
                });

                Object.keys(preload).forEach(function(k) {
                    images.push(preload[k].value);
                });

                images.forEach((image, i) => {
                    image = new Image();
                    image.src = images[i];
                });
            }
        },
        //Проверка на json
        isJson: function(str) {
            try{
                JSON.parse(str);
            }catch (e){
                return false;
            }

            return true;
        },
        //Сериализируем форму
        serialize: function(data) {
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
        },
        //Отправка запрос с json результатом
        sendRequest: function(params) {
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
                    window[params.callback](data, params)
                })
                .catch((e) => {
                    console.log(e)
                });
        },
        //Отправка запроса с текстовым результатом
        sendRequestText: function(params) {
            fetch(params.url, {
                method: "POST",
                body: JSON.stringify(params.data),
                headers:{"content-type": "text/plain"}
            })
                .then(response => response.text())
                .then((response) => {
                    if(params.data.debug && params.data.debug === 1)
                        console.log(response)

                    window[params.callback](response, params)
                })
                .catch((e) => {
                    console.log(e)
                });
        },
        //Отправка файлов
        sendRequestFiles: function() {
            let data;

            let formData = new FormData(form);
            formData.append('sessid', BX.bitrix_sessid());

            let fileInput = document.querySelector('#image-upload');
            for (let i = 0; i < fileInput.files.length; i++) {
                formData.append('files[]', fileInput.files[i]);
                // 'files[]' – это массив файлов, а не единичный элемент.
            }

            var dop = helper().serialize(formData);
            data = Object.assign(data, dop);

            //new Promise(resolve => helper().sendRequest(data));
            new Promise(resolve => fetch('/api/product/review_add/', { method: 'POST', body: formData })
                /*.then(response => response.text())
                .then((response) => {
                    console.log(response)
                })*/
                .then(response => response.json())
                .then(data => {
                    formShow(data, params)
                })
                .catch((e) => {
                    console.log(e)
                })
            );
        },
        //Отправка запроса
        send: function(params) {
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
        },
        //Валидация форм
        formSubmit: function (form) {
            let formData = form.querySelectorAll('.' + config.validatationClass),
                flag = 0,
                reg_email = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            reg_phone = /^(\s*)?(\+)?([- _():=+]?\d[- _():=+]?){10,14}(\s*)?$/;

            for (let i = 0; i < formData.length; i++) {
                var THIS_VALUE = formData[i].value;

                if (formData[i].classList.contains('d--PHONE')) {
                    if (reg_phone.test(THIS_VALUE)) {
                        formData[i].classList.add(config.successClass);
                        formData[i].classList.remove(config.errorClass);
                        formData[i].closest('.d--row').classList.remove(config.errorClass);
                    } else {
                        formData[i].classList.remove(config.successClass);
                        formData[i].classList.add(config.errorClass);
                        formData[i].closest('.d--row').classList.add(config.errorClass);
                        flag++;
                    }
                } else if (formData[i].classList.contains('d--EMAIL')) {
                    if (reg_email.test(THIS_VALUE)) {
                        formData[i].classList.add(config.successClass);
                        formData[i].classList.remove(config.errorClass);
                        formData[i].closest('.d--row').classList.remove(config.errorClass);
                    } else {
                        formData[i].classList.remove(config.successClass);
                        formData[i].classList.add(config.errorClass);
                        formData[i].closest('.d--row').classList.add(config.errorClass);
                        flag++;
                    }
                } else if (formData[i].classList.contains('d--FIO')) {
                    if (THIS_VALUE.length > 2) {
                        formData[i].classList.add(config.successClass);
                        formData[i].classList.remove(config.errorClass);
                        formData[i].closest('.d--row').classList.remove(config.errorClass);
                    } else {
                        formData[i].classList.remove(config.successClass);
                        formData[i].closest('.d--row').classList.add(config.errorClass);
                        formData[i].classList.add(config.errorClass);
                        flag++;
                    }
                } else if (formData[i].classList.contains('d--MAIL') || formData[i].classList.contains('d--mail') || formData[i].classList.contains('js-mail')) {

                } else {
                    if (THIS_VALUE) {
                        formData[i].classList.add(config.successClass);
                        formData[i].classList.remove(config.errorClass);
                        formData[i].closest('.d--row').classList.remove(config.errorClass);
                    } else {
                        formData[i].classList.remove(config.successClass);
                        formData[i].classList.add(config.errorClass);
                        formData[i].closest('.d--row').classList.add(config.errorClass);
                        flag++;

                    }
                }
            }

            if (flag)
                return false;
            else
                return true;
        },
        //Склонение слов
        //Использование aHelper().getNoun(4, 'товар', 'товара', 'товаров')
        getNoun: function (number, one, two, five) {
            let n = Math.abs(number);
            n %= 100;
            if (n >= 5 && n <= 20) {
                return five;
            }
            n %= 10;
            if (n === 1) {
                return one;
            }
            if (n >= 2 && n <= 4) {
                return two;
            }
            return five;
        },
        //Форматируем числа
        //aHelper().number_format(4, 2, '.', ' ')
        number_format: function(number, decimals, decPoint, thousandsSep) { // eslint-disable-line camelcase
            //  discuss at: https://locutus.io/php/number_format/
            // original by: Jonas Raoni Soares Silva (https://www.jsfromhell.com)
            // improved by: Kevin van Zonneveld (https://kvz.io)
            // improved by: davook
            // improved by: Brett Zamir (https://brett-zamir.me)
            // improved by: Brett Zamir (https://brett-zamir.me)
            // improved by: Theriault (https://github.com/Theriault)
            // improved by: Kevin van Zonneveld (https://kvz.io)
            // bugfixed by: Michael White (https://getsprink.com)
            // bugfixed by: Benjamin Lupton
            // bugfixed by: Allan Jensen (https://www.winternet.no)
            // bugfixed by: Howard Yeend
            // bugfixed by: Diogo Resende
            // bugfixed by: Rival
            // bugfixed by: Brett Zamir (https://brett-zamir.me)
            //  revised by: Jonas Raoni Soares Silva (https://www.jsfromhell.com)
            //  revised by: Luke Smith (https://lucassmith.name)
            //    input by: Kheang Hok Chin (https://www.distantia.ca/)
            //    input by: Jay Klehr
            //    input by: Amir Habibi (https://www.residence-mixte.com/)
            //    input by: Amirouche
            //   example 1: number_format(1234.56)
            //   returns 1: '1,235'
            //   example 2: number_format(1234.56, 2, ',', ' ')
            //   returns 2: '1 234,56'
            //   example 3: number_format(1234.5678, 2, '.', '')
            //   returns 3: '1234.57'
            //   example 4: number_format(67, 2, ',', '.')
            //   returns 4: '67,00'
            //   example 5: number_format(1000)
            //   returns 5: '1,000'
            //   example 6: number_format(67.311, 2)
            //   returns 6: '67.31'
            //   example 7: number_format(1000.55, 1)
            //   returns 7: '1,000.6'
            //   example 8: number_format(67000, 5, ',', '.')
            //   returns 8: '67.000,00000'
            //   example 9: number_format(0.9, 0)
            //   returns 9: '1'
            //  example 10: number_format('1.20', 2)
            //  returns 10: '1.20'
            //  example 11: number_format('1.20', 4)
            //  returns 11: '1.2000'
            //  example 12: number_format('1.2000', 3)
            //  returns 12: '1.200'
            //  example 13: number_format('1 000,50', 2, '.', ' ')
            //  returns 13: '100 050.00'
            //  example 14: number_format(1e-8, 8, '.', '')
            //  returns 14: '0.00000001'
            number = (number + '').replace(/[^0-9+\-Ee.]/g, '')
            const n = !isFinite(+number) ? 0 : +number
            const prec = !isFinite(+decimals) ? 0 : Math.abs(decimals)
            const sep = (typeof thousandsSep === 'undefined') ? ',' : thousandsSep
            const dec = (typeof decPoint === 'undefined') ? '.' : decPoint
            let s = ''
            const toFixedFix = function (n, prec) {
                if (('' + n).indexOf('e') === -1) {
                    return +(Math.round(n + 'e+' + prec) + 'e-' + prec)
                } else {
                    const arr = ('' + n).split('e')
                    let sig = ''
                    if (+arr[1] + prec > 0) {
                        sig = '+'
                    }
                    return (+(Math.round(+arr[0] + 'e' + sig + (+arr[1] + prec)) + 'e-' + prec)).toFixed(prec)
                }
            }
            // @todo: for IE parseFloat(0.55).toFixed(0) = 0;
            s = (prec ? toFixedFix(n, prec).toString() : '' + Math.round(n)).split('.')
            if (s[0].length > 3) {
                s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep)
            }
            if ((s[1] || '').length < prec) {
                s[1] = s[1] || ''
                s[1] += new Array(prec - s[1].length + 1).join('0')
            }
            return s.join(dec)
        },
        //Перенправление в зависимсоти от выбранного языка
        changeLang: function(el) {
            var url = window.location.pathname,
                url = url.replace('/en', ''),
                url = url.replace('/zh', ''),
                lang = el.attr('data-lang');

            if(lang === global.lang) return

            if(lang !== 'ru'){
                url = '/' + lang + url;
            }

            window.location.href = url;
        },
        //После получения данных из json преобразуем спец. символы в код
        htmlspecialchars: function(text) {
            var map = {
                '&amp;': '&',
                '&#038;': "&",
                '&lt;': '<',
                '&gt;': '>',
                '&quot;': '"',
                '&#039;': "'",
                '&#8217;': "’",
                '&#8216;': "‘",
                '&#8211;': "–",
                '&#8212;': "—",
                '&#8230;': "…",
                '&#8221;': '”'
            };

            return text.replace(/\&[\w\d\#]{2,5}\;/g, function(m) { return map[m]; });
        },
        //Получаем позицию скролла
        getScroll: function(el) {
            if (window.pageYOffset != undefined) {
                return [pageXOffset, pageYOffset];
            } else {
                var sx, sy, d = document,
                    r = d.documentElement,
                    b = d.body;
                sx = r.scrollLeft || b.scrollLeft || 0;
                sy = r.scrollTop || b.scrollTop || 0;
                return [sx, sy];
            }
        },
        //Включаем скролл
        enableScroll: function() {
            document.querySelector('html').removeAttribute('style');

            document.body.removeAttribute('style');

            //window.scrollTo(0, sessionStorage.getItem('scrollPosition')|0);
        },
        //Выключаем скролл
        disableScroll: function() {
            document.querySelector('html').style.height = window.innerHeight + 'px';

            //var scrollPosition = window.pageYOffset;
            //sessionStorage.setItem('scrollPosition', scrollPosition)

            //document.body.setAttribute('style', 'height: ' + window.innerHeight + 'px;width: 100%;position: fixed;overflow: hidden;');
            document.body.setAttribute('style', 'overflow: hidden;');
        },
        //Копируем в память
        copyToClipboard: function (str) {
            const el = document.createElement('textarea');
            el.value = str;
            el.setAttribute('readonly', '');
            el.style.position = 'absolute';
            el.style.left = '-9999px';
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
        },
        //Загрузка скрипта
        loadScript: function (src) {
            let script = document.createElement('script');
            script.src = src;
            script.async = false; //Можем поставить async = true
            document.body.append(script);
        },
        //Загрузка css
        loadCss: function (path) {
            let link = document.createElement('link');

            // set the attributes for link element
            link.rel = 'stylesheet';
            link.type = 'text/css';
            link.href = path;

            // Get HTML head element to append
            // link element to it
            document.getElementsByTagName('HEAD')[0].appendChild(link);
        },
        //Простая проверка на IOS
        is_IOS: function () {
            return [
                    'iPad Simulator',
                    'iPhone Simulator',
                    'iPod Simulator',
                    'iPad',
                    'iPhone',
                    'iPod'
                ].includes(navigator.platform)
                // iPad on iOS 13 detection
                || (navigator.userAgent.includes("Mac") && "ontouchend" in document)
        },
        //Определяем видим ли элемент в области просмотра
        isInViewport: function (element) {
            const rect = el.getBoundingClientRect();
            // DOMRect { x: 8, y: 8, width: 100, height: 100, top: 8, right: 108, bottom: 108, left: 8 }
            const windowHeight = (window.innerHeight || document.documentElement.clientHeight);
            const windowWidth = (window.innerWidth || document.documentElement.clientWidth);

            // http://stackoverflow.com/questions/325933/determine-whether-two-date-ranges-overlap
            const vertInView = (rect.top <= windowHeight) && ((rect.top + rect.height) >= 0);
            const horInView = (rect.left <= windowWidth) && ((rect.left + rect.width) >= 0);

            return (vertInView && horInView);
        },
        //Устанавливаем куки
        setCookie: function(name, value, days, dom = '') { // eslint-disable-line camelcase
            const assign = name + "=" + escape(value) + ";";
            const d = new Date();
            d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
            const expires = "expires=" + d.toUTCString() + ";";
            const path = "path=/;";
            const domain = "domain=" + (dom ? dom : (document.domain.match(/[^\.]*\.[^.]*$/)[0])) + ";";
            document.cookie = assign + expires + path + domain;
        },
        //Получаем куки
        getCookie: function(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
        },
        //Удаляем куки
        delCookie: function(name) {
            document.cookie = name + "=N; expires=-1; path=/; Max-Age=-1;";
            document.cookie = name + "=; Path=/; Domain=" + (document.domain.match(/[^\.]*\.[^.]*$/)[0]) + "; Max-Age=-1;";
        },
        //Получаем параметр урл
        getUrlParam: function (param) {
            var url = new URL(window.location.href);
            return url.searchParams.get(param);
        },
        //Добавляем параметр в урл
        addUrlParam: function (param, value, setHistory = false) {
            let url = new URL(window.location.href)

            url.searchParams.delete(param)

            url.searchParams.append(param, value)

            if(setHistory)
                history.pushState(null, null, url);

            return url
        },
        //Добавляем параметр в урл
        numWord: function (value, words) {
            value = Math.abs(value) % 100;
            var num = value % 10;
            if(value > 10 && value < 20) return words[2];
            if(num > 1 && num < 5) return words[1];
            if(num == 1) return words[0];

            return words[2];
        },
        //это метод предотвращения повторной активации функции в результате быстрой серии событий
        /*
        // Define the function that updates the layout
        function updateLayout() {
          // Update the layout...
        }

        // Create a debounced version of the function
        const debouncedUpdateLayout = aHelper().debounce(updateLayout, 250);

        // Listen for window resize events and call the debounced function
        window.addEventListener("resize", debouncedUpdateLayout);
         */
        debounce: function (func, time = 300) {
            return function() {
                const context = this;
                const args = arguments;
                clearTimeout(time);
                time = setTimeout(() => func.apply(context, args), delay);
            };
        },
        //ограничивает скорость, с которой выполняется функция
        /*
        // Define the function that updates the layout
        function updateLayout() {
          // Update the layout...
        }

        // Create a debounced version of the function
        const debouncedUpdateLayout = aHelper().throttle(updateLayout, 250);

        // Listen for window resize events and call the debounced function
        window.addEventListener("resize", debouncedUpdateLayout);
         */
        throttle: function (func, delay) {
            let wait = false;

            return (...args) => {
                if (wait) {
                    return;
                }

                func(...args);
                wait = true;
                setTimeout(() => {
                    wait = false;
                }, delay);
            }
        },
        //это метод, который предотвратит выполнение, если он уже вызван
        /*
        // Define the function that sends the request
        function requestSomeData() {
          // Send the request...
        }

        // Create a version of the function that can only be called once
        const sendRequestOnce = aHelper().once(sendRequest);

        // Listen for clicks on a button and call the "once" function
        const button = document.querySelector("button");
        button.addEventListener("click", sendRequestOnce);
         */
        once: function (func) {
            let ran = false;
            let result;
            return function() {
                if (ran) return result;
                result = func.apply(this, arguments);
                ran = true;
                return result;
            };
        },
        //это функция JavaScript, которая используется для кэширования результатов данной функции,
        //чтобы предотвратить многократный вызов дорогостоящих в вычислительном отношении подпрограмм с одними и теми же аргументами
        /*
        // Define the function that performs the calculation
        function fibonacci(n) {
            if (n < 2)
                return 1;
            return fibonacci(n - 1) + fibonacci(n - 2);
        }

        // Create a memoized version of the function
        const memoizedFibonacci = aHelper().memoize(fibonacci);
        const result1 = memoizedFibonacci(30);
         */
        memoize: function (func) {
            const cache = new Map();
            return function() {
                const key = JSON.stringify(arguments);
                if (cache.has(key)) {
                    return cache.get(key);
                }
                const result = func.apply(this, arguments);
                cache.set(key, result);
                return result;
            };
        },
        //это продвинутая функция JavaScript, используемая для создания новой функции из существующей
        //путем “предварительного заполнения” некоторых её аргументов.
        /*
        // Define the function that calculates the distance between two points
        function distance(x1, y1, x2, y2) {
          return Math.sqrt((x2 - x1) ** 2 + (y2 - y1) ** 2);
        }

        // Create a curried version of the function that only requires one of the points
        const distanceFromOrigin = aHelper().curry(distance, 3)(0, 0);

        // Call the curried function with the other point
        const d1 = distanceFromOrigin(1, 1);
        const d2 = distanceFromOrigin(2, 2);
         */
        curry: function (func, arity = func.length) {
            return function curried(...args) {
                if (args.length >= arity) return func(...args);
                return function(...moreArgs) {
                    return curried(...args, ...moreArgs);
                };
            };
        },
        //Функция Pick в JavaScript используется для выбора определённых значений из объекта.
        //Это способ создать новый объект, выбрав определённые свойства из предоставленного проекта.
        /*
        const obj = {
            id: 1,
            name: 'Paul',
            password: '82ada72easd7',
            role: 'admin',
            website: 'https://www.paulsblog.dev',
        };

        const selected = aHelper().pick(obj, ['name', 'website']);
        console.log(selected); // { name: 'Paul', website: 'https://www.paulsblog.dev' }
         */
        pick: function (obj, keys) {
            return keys.reduce((acc, key) => {
                if (obj.hasOwnProperty(key)) {
                    acc[key] = obj[key];
                }
                return acc;
            }, {});
        },
        //Функция Omit является противоположностью функции Pick, поскольку она удалит определённые свойства из существующего объекта
        /*
        const obj = {
            id: 1,
            name: 'Paul',
            job: 'Senior Engineer',
            twitter: 'https://www.twitter.com/paulknulst',
            website: 'https://www.paulsblog.dev',
        };

        const selected = aHelper().omit(obj, ['id']);
        console.log(selected); // {name: 'Paul', job: 'Senior Engineer', twitter: 'https://www.twitter.com/paulknulst', website: 'https://www.paulsblog.dev'}
         */
        omit: function (obj, keys) {
            return Object.keys(obj)
                .filter(key => !keys.includes(key))
                .reduce((acc, key) => {
                    acc[key] = obj[key];
                    return acc;
                }, {});
        },
        //Функция Zip – это функция JavaScript, которая сопоставляет каждый переданный массив элементов с другим элементом массива
        //и используется для объединения нескольких массивов в единый массив кортежей.
        /*
        // Define the arrays that contain the coordinates
        const xCoordinates = [1, 2, 3, 4];
        const yCoordinates = [5, 6, 7, 8];
        const zCoordinates = [3, 6, 1, 7];

        // Create a zipped array of points
        const points = aHelper().zip(xCoordinates, yCoordinates, zCoordinates);

        // Use the zipped array of points
        console.log(points);  // [[1, 5, 3], [2, 6, 6], [3, 7, 1], [4, 8, 7]]
         */
        zip: function (...arrays) {
            const maxLength = Math.max(...arrays.map(array => array.length));
            return Array.from({ length: maxLength }).map((_, i) => {
                return Array.from({ length: arrays.length }, (_, j) => arrays[j][i]);
            });
        },
    };

    return api;
});