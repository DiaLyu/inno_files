document.addEventListener('DOMContentLoaded', function () {
    const modalAnnouncement = document.getElementById('modal-announce');
    const storageKey = 'announcementShownAt';
    const ONE_DAY = 24 * 60 * 60 * 1000; // миллисекунды

    if (modalAnnouncement) {

        function showModal() {
            modalAnnouncement.classList.add('show');
            modalAnnouncement.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function hideModal() {
            modalAnnouncement.classList.remove('show');
            modalAnnouncement.removeAttribute('style');

            // сохраняем текущее время
            localStorage.setItem(storageKey, Date.now());

            document.body.removeAttribute('style');
        }

        modalAnnouncement.querySelector('.modal__overlay').addEventListener('click', hideModal);

        const lastShown = localStorage.getItem(storageKey);

        // если не показывали или прошло больше суток
        if (!lastShown || (Date.now() - lastShown > ONE_DAY)) {
            showModal();

            modalAnnouncement.querySelector('button').addEventListener('click', hideModal);
        }
    }

    // галочки согласия с обработкой данных и блокировка отправки форм
    const initForm = (form) => {
        if (form.dataset.checkboxFormInitialized) return;
        form.dataset.checkboxFormInitialized = 'true';

        const inputPolicy = form.querySelector('.policy');
        const inputPersonal = form.querySelector('.personal');
        const customCheckboxes = form.querySelectorAll('.custom-checkbox');

        let submitBtn = null;
        const btnSelectors = '.d--submit, .js-modalSendEmail__send-button';

        // cначала ищем внутри самой формы
        submitBtn = form.querySelector(btnSelectors);

        // потом в родительском modal-body (для email-модалки)
        if (!submitBtn) {
            const modalBody = form.closest('.modal-body');
            if (modalBody) submitBtn = modalBody.querySelector(btnSelectors);
        }

        customCheckboxes.forEach(el => {
            const input = el.previousElementSibling;

            if (input && input.tagName === 'INPUT') {
                el.classList.toggle('checked', input.checked);
                el.classList.toggle('unchecked', !input.checked);
            }

            el.addEventListener('click', () => {
                if (!input || input.tagName !== 'INPUT') return;

                input.checked = !input.checked;
                input.dispatchEvent(new Event('change', { bubbles: true }));

                el.classList.toggle('checked', input.checked);
                el.classList.toggle('unchecked', !input.checked);
            });
        });

        const updateSubmitButton = () => {
            if (!submitBtn) return;

            const isValid = inputPolicy?.checked;

            if (isValid) {
                submitBtn.removeAttribute('disabled');
                submitBtn.classList.remove('disabled');
            } else {
                submitBtn.setAttribute('disabled', 'disabled');
                submitBtn.classList.add('disabled');
            }
        };

        [inputPolicy, inputPersonal].forEach(input => {
            if (!input) return;
            input.addEventListener('change', updateSubmitButton);
        });

        updateSubmitButton();
        // --- Защита клика для кнопок type="button" вне формы ---
        if (submitBtn) {
            submitBtn.addEventListener('click', (e) => {
                // if (submitBtn.disabled || !inputPolicy?.checked || !inputPersonal?.checked) {
                if (submitBtn.disabled || (inputPolicy && !inputPolicy.checked) || (inputPersonal && !inputPersonal.checked)) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }
            });
        }
    };

    const initAllForms = () => {
        // Обе формы: старая в .d--form и новая email-модалка
        document.querySelectorAll('.d--form form, .js-modalSendEmail__form').forEach(initForm);
        // document.querySelectorAll('.d--form form, .d--inner form, .js-modalSendEmail__form').forEach(initForm);
    };

    // Стартуем сразу (для модалок, уже есть в DOM)
    initAllForms();

    // Следим за динамически подгружаемыми
    const observer = new MutationObserver(() => {
        initAllForms();
    });

    observer.observe(document.body, { childList: true, subtree: true });
});

$(document).on('click', '.js-add-to-cart', function (e) {
    e.preventDefault();

    const productId = $(this).data('product-id');

    $.ajax({
        url: '/bitrix/services/main/ajax.php?action=addToBasket',
        type: 'POST',
        data: {
            productId: productId,
            quantity: 1
        },
        success: function (response) {
            console.log(response);
        }
    });
});

const isHomePage = window.location.pathname === '/';
if (isHomePage) {
    (function () {
        var NS = 'http://www.w3.org/2000/svg';
        // контур оболочки шара (правая половина), центр x=50
        var HALF = 'M50 2 C 85 2, 98 30, 92 55 C 88 72, 70 88, 58 98';
        var FULL = HALF + ' L 42 98 C 30 88, 12 72, 8 55 C 2 30, 15 2, 50 2 Z';

        function el(n, a) {
            var e = document.createElementNS(NS, n);
            for (var k in a) e.setAttribute(k, a[k]);
            return e;
        }

        // точки правой половины контура
        var pts = (function () {
            var p = el('path', { d: HALF });
            var L = p.getTotalLength();
            var r = [];
            var tmp = el('svg', {});
            tmp.appendChild(p);
            document.body.appendChild(tmp);
            for (var i = 0; i <= 40; i++) {
                var q = p.getPointAtLength(L * i / 40);
                r.push([q.x - 50, q.y]);
            }
            document.body.removeChild(tmp);
            return r;
        })();

        function stripe(s1, s2, color, parent) {
            var d = 'M ';
            pts.forEach(function (p, i) {
                d += (i ? 'L ' : '') + (50 + p[0] * s2).toFixed(2) + ' ' + p[1].toFixed(2) + ' ';
            });
            for (var i = pts.length - 1; i >= 0; i--) {
                d += 'L ' + (50 + pts[i][0] * s1).toFixed(2) + ' ' + pts[i][1].toFixed(2) + ' ';
            }
            parent.appendChild(el('path', { d: d + 'Z', fill: color }));
        }

        function bands(colors, ys, parent) {
            for (var i = 0; i < colors.length; i++) {
                var y1 = ys[i];
                var y2 = ys[i + 1];
                parent.appendChild(el('path', {
                    d: 'M-5 ' + y1 + ' Q50 ' + (y1 + 7) + ' 105 ' + y1 +
                       ' L105 ' + (y2 + 0) + ' Q50 ' + (y2 + 7) + ' -5 ' + y2 + ' Z',
                    fill: colors[i]
                }));
            }
        }

        function seams(parent, n) {
            for (var k = 1; k < n; k++) {
                var s = Math.sin(-Math.PI / 2 + Math.PI * k / n);
                var d = 'M ';
                pts.forEach(function (p, i) {
                    d += (i ? 'L ' : '') + (50 + p[0] * s).toFixed(2) + ' ' + p[1].toFixed(2) + ' ';
                });
                parent.appendChild(el('path', {
                    d: d,
                    fill: 'none',
                    stroke: 'rgba(0,0,0,.22)',
                    'stroke-width': 0.5
                }));
            }
        }

        var uid = 0;

        // 4 расцветки
        var DESIGNS = [
            function (g) { // 1: вертикальные дольки
                var cols = ['#ffd21a', '#7b2fb5', '#ff2f8e', '#ff8a1a', '#ffd21a', '#7b2fb5', '#ff2f8e', '#ffd21a'];
                var n = cols.length;
                for (var i = 0; i < n; i++) {
                    stripe(
                        Math.sin(-Math.PI / 2 + Math.PI * i / n),
                        Math.sin(-Math.PI / 2 + Math.PI * (i + 1) / n),
                        cols[i],
                        g
                    );
                }
                seams(g, n);
            },
            function (g) { // 2: горизонтальные полосы
                bands(
                    ['#13a58a', '#1c5fd0', '#ffd21a', '#13a58a', '#ffd21a', '#13a58a', '#ffd21a', '#1c5fd0', '#12379c'],
                    [0, 14, 26, 40, 54, 66, 78, 88, 95, 110],
                    g
                );
                seams(g, 9);
            },
            function (g) { // 3: радуга
                bands(
                    ['#ff3b8a', '#ff8a1a', '#ffd21a', '#3bb56a', '#2fc1e8', '#7b4fd0', '#f6f1e4', '#ff3b3b', '#ffd21a', '#2f6fe0', '#7b2fb5'],
                    [0, 9, 19, 29, 39, 49, 58, 67, 76, 85, 93, 110],
                    g
                );
                seams(g, 10);
            },
            function (g) { // 4: синий / розовый / зелёный / фиолетовый / белый
                bands(
                    ['#2fc1e8', '#ff2f8e', '#7bc85a', '#2f6fe0', '#f0efea', '#7b3fcf', '#ff2f8e', '#1fa89a', '#2f6fe0', '#7b2fb5'],
                    [0, 10, 21, 32, 43, 54, 65, 76, 86, 94, 110],
                    g
                );
                seams(g, 9);
            }
        ];

        function balloonSVG(i) {
            var id = 'b' + (++uid);
            var svg = el('svg', { viewBox: '0 0 100 128' });

            var defs = el('defs', {});
            var clip = el('clipPath', { id: id + 'c' });
            clip.appendChild(el('path', { d: FULL }));
            defs.appendChild(clip);

            var grad = el('radialGradient', { id: id + 'g', cx: '38%', cy: '30%', r: '75%' });
            [
                ['0', '#fff', '.45'],
                ['.45', '#fff', '0'],
                ['1', '#000', '.28']
            ].forEach(function (s) {
                grad.appendChild(el('stop', {
                    offset: s[0],
                    'stop-color': s[1],
                    'stop-opacity': s[2]
                }));
            });
            defs.appendChild(grad);
            svg.appendChild(defs);

            // стропы и корзина
            [
                [42, 98, 45, 114],
                [58, 98, 55, 114],
                [47, 98, 47, 114],
                [53, 98, 53, 114]
            ].forEach(function (l) {
                svg.appendChild(el('line', {
                    x1: l[0], y1: l[1],
                    x2: l[2], y2: l[3],
                    stroke: '#7a6a55',
                    'stroke-width': 0.6
                }));
            });

            svg.appendChild(el('rect', {
                x: 44, y: 114, width: 12, height: 9, rx: 1,
                fill: '#b9792f',
                stroke: '#7a4a14',
                'stroke-width': 0.6
            }));
            svg.appendChild(el('line', {
                x1: 44, y1: 118, x2: 56, y2: 118,
                stroke: '#7a4a14',
                'stroke-width': 0.4
            }));

            // оболочка
            var g = el('g', { 'clip-path': 'url(#' + id + 'c)' });
            DESIGNS[i % 4](g);
            svg.appendChild(g);

            svg.appendChild(el('path', { d: FULL, fill: 'url(#' + id + 'g)' }));
            svg.appendChild(el('rect', {
                x: 41, y: 96, width: 18, height: 3, rx: 1,
                fill: '#444'
            }));

            return svg;
        }

        //управление шарами
        var sky = document.getElementById('sky');
        var sizeInput = document.getElementById('size');
        var countInput = document.getElementById('count');
        var tg = document.getElementById('toggle');
        var panel = document.getElementById('animation-panel');
        var panelToggle = document.getElementById('panel-toggle');

        function rnd(a, b) {
            return a + Math.random() * (b - a);
        }

        function build() {
            sky.innerHTML = '';
            var n = +countInput.value;
            var base = +sizeInput.value;

            for (var i = 0; i < n; i++) {
                var rise = document.createElement('div');
                rise.className = 'b-rise';

                var w = base * rnd(0.8, 1.2);
                rise.style.width = w + 'px';
                rise.style.left = (((i + rnd(0.1, 0.9)) / n) * 92 + 2) + '%';

                var dur = rnd(24, 42);
                rise.style.animationDuration = dur + 's';
                rise.style.animationDelay = (-rnd(0, dur)) + 's';
                rise.style.opacity = rnd(0.85, 1);

                var sway = document.createElement('div');
                sway.className = 'b-sway';
                sway.style.animationDuration = rnd(4, 7) + 's';
                sway.style.animationDelay = (-rnd(0, 5)) + 's';

                sway.appendChild(balloonSVG(i));
                rise.appendChild(sway);
                sky.appendChild(rise);
            }
        }

        build();

        // ---------- сохранение на сервер ----------
        var saveTimer = null;

        function saveSettings(data) {
            // data — объект вида { enabled: 'Y' } или { size: 60 } или { count: 10 }, или несклько сращзу
            clearTimeout(saveTimer);
            saveTimer = setTimeout(function () {
                var body = Object.keys(data)
                    .map(function (key) {
                        return encodeURIComponent(key) + '=' + encodeURIComponent(data[key]);
                    })
                    .join('&');

                fetch('/local/ajax/balloons_toggle.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: body
                })
                .then(function (response) {
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.json();
                })
                .then(function (res) {
                    if (!res.success) {
                        console.error('Не удалось сохранить настройки шаров:', res.error || res);
                    }
                })
                .catch(function (err) {
                    console.error('Ошибка при сохранении настроек шаров:', err);
                });
            }, 300); // небольшая задержка, чтобы не спамить при движении ползунка
        }

        // размер и количество
        sizeInput.oninput = function () {
            build();
            saveSettings({ size: sizeInput.value });
        };

        countInput.oninput = function () {
            build();
            saveSettings({ count: countInput.value });
        };

        // панель
        panelToggle.onclick = function () {
            var isOpen = panel.classList.toggle('is-open');
            panelToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            panelToggle.setAttribute(
                'aria-label',
                isOpen ? 'Скрыть настройки анимации' : 'Открыть настройки анимации'
            );
        };

        function setBalloonsState(enabled) {
            document.body.classList.toggle('no-balloons', !enabled);
            tg.textContent = enabled ? 'Выключить' : 'Включить';
        }

        // начальное состояние уже стоит на body от PHP
        var initiallyEnabled = !document.body.classList.contains('no-balloons');
        setBalloonsState(initiallyEnabled);

        tg.onclick = function () {
            var currentlyEnabled = !document.body.classList.contains('no-balloons');
            var newEnabled = !currentlyEnabled;

            // сразу меняем UI
            setBalloonsState(newEnabled);

            // сохраняем
            saveSettings({ enabled: newEnabled ? 'Y' : 'N' });
        };
    })();
}