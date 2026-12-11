<?php

$MESS['COMLY_IMAGECONVERTER_MODULE_NOT_INSTALLED'] = 'Модуль конвертации изображений не установлен.';

// Вкладки
$MESS['COMLY_IMAGECONVERTER_TAB_MAIN'] = 'Основное';
$MESS['COMLY_IMAGECONVERTER_TAB_MAIN_TITLE'] = 'Что делает модуль и как хранить картинки';
$MESS['COMLY_IMAGECONVERTER_TAB_SITE'] = 'Показ на сайте';
$MESS['COMLY_IMAGECONVERTER_TAB_SITE_TITLE'] = 'Как посетители получают картинки в WebP/AVIF';
$MESS['COMLY_IMAGECONVERTER_TAB_LOAD'] = 'Нагрузка на сервер';
$MESS['COMLY_IMAGECONVERTER_TAB_LOAD_TITLE'] = 'Как быстро обрабатывать картинки, не мешая работе сайта';
$MESS['COMLY_IMAGECONVERTER_TAB_HELP'] = 'Вопросы и ответы';
$MESS['COMLY_IMAGECONVERTER_TAB_HELP_TITLE'] = 'Частые вопросы о работе модуля';
$MESS['COMLY_IMAGECONVERTER_TAB_EXPERT'] = 'Для специалиста';
$MESS['COMLY_IMAGECONVERTER_TAB_EXPERT_TITLE'] = 'Технические параметры, запуск по расписанию, настройка веб-сервера';

// Сводка
$MESS['COMLY_IMAGECONVERTER_SUMMARY_ON'] = 'Модуль включён: новые и существующие картинки конвертируются в WebP/AVIF автоматически';
$MESS['COMLY_IMAGECONVERTER_SUMMARY_OFF'] = 'Модуль выключен: картинки не обрабатываются. Чтобы начать, отметьте «Включить модуль» на вкладке «Основное» и сохраните.';
$MESS['COMLY_IMAGECONVERTER_SUMMARY_DONE'] = 'Сконвертировано картинок';
$MESS['COMLY_IMAGECONVERTER_SUMMARY_WAITING'] = 'Ждут обработки';
$MESS['COMLY_IMAGECONVERTER_SUMMARY_SAVED'] = 'Сэкономлено места и трафика';
$MESS['COMLY_IMAGECONVERTER_SUMMARY_ERRORS'] = 'Не удалось обработать';
$MESS['COMLY_IMAGECONVERTER_SUMMARY_QUEUE_LINK'] = 'Посмотреть список картинок →';

// Основное
$MESS['COMLY_IMAGECONVERTER_INTRO'] = '<p><b>Что делает модуль.</b> Делает картинки сайта легче в 2–5 раз без заметной потери качества: создаёт их копии в современных форматах WebP и AVIF. Страницы открываются быстрее, особенно с телефона, а поисковые системы оценивают сайт выше.</p>'
    . '<p><b>Как это происходит.</b> Картинки обрабатываются постепенно, в фоне, небольшими порциями. Посетители и выгрузка товаров из 1С этого не замечают: если сервер занят, обработка сама приостанавливается.</p>'
    . '<p><b>Что с оригиналами.</b> По умолчанию оригиналы не трогаются. Чтобы вернуть на сайт оригиналы, достаточно снять одну галочку — без повторной обработки.</p>';
$MESS['COMLY_IMAGECONVERTER_FIELD_ENABLED'] = 'Включить модуль';
$MESS['COMLY_IMAGECONVERTER_HINT_ENABLED'] = 'Новые картинки (загруженные вручную или пришедшие из 1С) будут конвертироваться автоматически.';
$MESS['COMLY_IMAGECONVERTER_FIELD_FORMATS'] = 'В какие форматы переводить';
$MESS['COMLY_IMAGECONVERTER_FORMAT_WEBP'] = 'WebP — рекомендуется';
$MESS['COMLY_IMAGECONVERTER_FORMAT_WEBP_TEXT'] = 'Картинки легче примерно в 2–3 раза. Поддерживается всеми современными браузерами и телефонами.';
$MESS['COMLY_IMAGECONVERTER_FORMAT_AVIF'] = 'AVIF — ещё легче';
$MESS['COMLY_IMAGECONVERTER_FORMAT_AVIF_TEXT'] = 'Ещё на 20–30 % легче WebP, но обрабатывается в несколько раз дольше. Имеет смысл вместе с WebP: браузер получит лучший из форматов, которые понимает.';
$MESS['COMLY_IMAGECONVERTER_FORMAT_NOT_SUPPORTED'] = 'Сервер пока не умеет создавать этот формат — обратитесь к специалисту.';

$MESS['COMLY_IMAGECONVERTER_FIELD_QUALITY_PROFILE'] = 'Качество картинок';
$MESS['COMLY_IMAGECONVERTER_QUALITY_PROFILE_HIGH'] = 'Максимальное качество';
$MESS['COMLY_IMAGECONVERTER_QUALITY_PROFILE_HIGH_TEXT'] = 'Для сайтов, где важна каждая деталь: ювелирные изделия, ткани, фотографии. Экономия меньше.';
$MESS['COMLY_IMAGECONVERTER_QUALITY_PROFILE_BALANCED'] = 'Сбалансированное — рекомендуется';
$MESS['COMLY_IMAGECONVERTER_QUALITY_PROFILE_BALANCED_TEXT'] = 'Разница с оригиналом на глаз не видна, картинки легче в 2–3 раза. Подходит большинству магазинов.';
$MESS['COMLY_IMAGECONVERTER_QUALITY_PROFILE_COMPACT'] = 'Максимальное сжатие';
$MESS['COMLY_IMAGECONVERTER_QUALITY_PROFILE_COMPACT_TEXT'] = 'Самый маленький размер файлов. При сильном увеличении могут быть заметны небольшие потери. Подходит для мелких превью и фонов.';
$MESS['COMLY_IMAGECONVERTER_QUALITY_PROFILE_CUSTOM'] = 'Свои настройки';
$MESS['COMLY_IMAGECONVERTER_QUALITY_PROFILE_CUSTOM_TEXT'] = 'Качество задаёт специалист на вкладке «Для специалиста».';

$MESS['COMLY_IMAGECONVERTER_FIELD_STORAGE_MODE'] = 'Что делать с оригиналами';
$MESS['COMLY_IMAGECONVERTER_STORAGE_MODE_VARIANTS'] = 'Оставлять оригиналы — рекомендуется';
$MESS['COMLY_IMAGECONVERTER_STORAGE_MODE_VARIANTS_TEXT'] = 'WebP/AVIF-копии хранятся рядом, оригиналы не меняются. Полностью безопасно: выключили модуль — всё как было. Занимает немного больше места на диске.';
$MESS['COMLY_IMAGECONVERTER_STORAGE_MODE_REPLACE'] = 'Заменять оригиналы';
$MESS['COMLY_IMAGECONVERTER_STORAGE_MODE_REPLACE_TEXT'] = 'Экономит место на диске: вместо картинки хранится только версия в WebP/AVIF, а оригинал на время откладывается в резервную копию. Используйте, только если не хватает места: очень старые браузеры не покажут такие картинки, а прямые ссылки на старые файлы перестанут открываться. Галочки «Включить модуль» и «Показывать посетителям картинки в WebP/AVIF» оригиналы не возвращают: вернуть их можно только кнопкой «Вернуть оригинал» в списке картинок, пока не истёк срок хранения копий.';
$MESS['COMLY_IMAGECONVERTER_FIELD_BACKUP_RETENTION_DAYS'] = 'Сколько дней хранить оригиналы после замены';
$MESS['COMLY_IMAGECONVERTER_HINT_BACKUP_RETENTION_DAYS'] = 'Нужно только при замене оригиналов. В течение этого срока любую картинку можно вернуть кнопкой «Вернуть оригинал» в списке картинок. После — копия удаляется, и вернуть оригинал уже нельзя.';

// Показ на сайте
$MESS['COMLY_IMAGECONVERTER_SITE_INTRO'] = '<p>Картинки в WebP/AVIF нужно не только создать, но и показать посетителям. Модуль сам подставляет их в страницы сайта: если браузер посетителя их понимает, он получит версию в WebP/AVIF, если нет — обычную картинку.</p>';
$MESS['COMLY_IMAGECONVERTER_FIELD_DELIVERY_ENABLED'] = 'Показывать посетителям картинки в WebP/AVIF';
$MESS['COMLY_IMAGECONVERTER_HINT_DELIVERY_ENABLED'] = 'Снимите галочку, чтобы посетители снова видели оригиналы. WebP/AVIF-копии сохранятся, а новые продолжат создаваться — включить показ обратно можно в любой момент, повторно ничего конвертировать не придётся.';
$MESS['COMLY_IMAGECONVERTER_FIELD_DELIVERY_CHECK_ACCEPT'] = 'Учитывать браузер посетителя';
$MESS['COMLY_IMAGECONVERTER_HINT_DELIVERY_CHECK_ACCEPT'] = 'Старые браузеры получат обычные картинки. Оставьте включённым, если не знаете, что выбрать. Выключать стоит только по совету специалиста — если на сайте включено композитное кеширование.';
$MESS['COMLY_IMAGECONVERTER_FIELD_LAZY_DISCOVERY'] = 'Находить картинки на страницах автоматически';
$MESS['COMLY_IMAGECONVERTER_HINT_LAZY_DISCOVERY'] = 'Уменьшенные превью в каталоге и картинки оформления сайта обрабатываются в первую очередь — сразу после того, как их увидел первый посетитель.';
$MESS['COMLY_IMAGECONVERTER_FIELD_EXCLUDE_PAGES'] = 'Не менять картинки на страницах';
$MESS['COMLY_IMAGECONVERTER_HINT_EXCLUDE_PAGES'] = 'Адреса разделов, где картинки должны остаться как есть, по одному в строке. Например: <code>/personal/</code> или <code>/promo/</code>. Адрес указывается без домена.';

// Нагрузка
$MESS['COMLY_IMAGECONVERTER_LOAD_INTRO'] = '<p>Модуль обрабатывает картинки понемногу каждую минуту и сам делает паузу, когда сервер занят посетителями или выгрузкой из 1С. Выберите, насколько активно ему работать. Ночью, с 1 до 7 часов, обработка всегда идёт быстрее.</p>';
$MESS['COMLY_IMAGECONVERTER_LOAD_NOW_OK'] = 'Сейчас сервер загружен примерно на #PERCENT# % — обработка идёт.';
$MESS['COMLY_IMAGECONVERTER_LOAD_NOW_BUSY'] = 'Сейчас сервер загружен примерно на #PERCENT# % — обработка на паузе и продолжится, когда нагрузка снизится.';
$MESS['COMLY_IMAGECONVERTER_FIELD_LOAD_PROFILE'] = 'Режим работы';
$MESS['COMLY_IMAGECONVERTER_LOAD_PROFILE_GENTLE'] = 'Бережный';
$MESS['COMLY_IMAGECONVERTER_LOAD_PROFILE_GENTLE_TEXT'] = 'Для слабого сервера или сайта с большим числом посетителей. Уступает, когда сервер занят на #SHARE# %. Днём до ~#PER_HOUR# картинок в час, ночью до ~#PER_NIGHT#.';
$MESS['COMLY_IMAGECONVERTER_LOAD_PROFILE_BALANCED'] = 'Сбалансированный — рекомендуется';
$MESS['COMLY_IMAGECONVERTER_LOAD_PROFILE_BALANCED_TEXT'] = 'Подходит большинству сайтов. Уступает, когда сервер занят на #SHARE# %. Днём до ~#PER_HOUR# картинок в час, ночью до ~#PER_NIGHT#.';
$MESS['COMLY_IMAGECONVERTER_LOAD_PROFILE_FAST'] = 'Быстрый';
$MESS['COMLY_IMAGECONVERTER_LOAD_PROFILE_FAST_TEXT'] = 'Чтобы быстрее обработать все старые картинки или для мощного сервера. Уступает только при загрузке #SHARE# %. Днём до ~#PER_HOUR# картинок в час, ночью до ~#PER_NIGHT#. После первичной обработки рекомендуем вернуть сбалансированный режим.';
$MESS['COMLY_IMAGECONVERTER_LOAD_PROFILE_CUSTOM'] = 'Свои настройки';
$MESS['COMLY_IMAGECONVERTER_LOAD_PROFILE_CUSTOM_TEXT'] = 'Точные ограничения задаёт специалист на вкладке «Для специалиста».';
$MESS['COMLY_IMAGECONVERTER_HINT_LOAD_PROFILE'] = 'Скорость указана примерно: большие фотографии обрабатываются дольше мелких превью.';

// Вопросы и ответы
$MESS['COMLY_IMAGECONVERTER_FAQ_1_Q'] = 'Не замедлит ли модуль сайт или выгрузку из 1С?';
$MESS['COMLY_IMAGECONVERTER_FAQ_1_A'] = 'Нет. Когда посетитель открывает страницу или 1С присылает товары, модуль только записывает, какие картинки нужно обработать, — это занимает доли миллисекунды. Сама обработка идёт отдельно, в фоне, небольшими порциями и приостанавливается, если сервер занят.';

$MESS['COMLY_IMAGECONVERTER_FAQ_2_Q'] = 'Прошла выгрузка из 1С, пришли новые картинки. Что с ними происходит?';
$MESS['COMLY_IMAGECONVERTER_FAQ_2_A'] = 'Ничего делать не нужно, всё происходит само:'
    . '<ol>'
    . '<li><b>Выгрузка.</b> 1С передаёт товар с картинкой, сайт сохраняет её как обычно. Модуль в этот момент только ставит картинку в очередь — выгрузка идёт с прежней скоростью.</li>'
    . '<li><b>Очередь.</b> Новые картинки обрабатываются раньше старых. В списке картинок они видны со статусом «Ждёт обработки».</li>'
    . '<li><b>Обработка.</b> В течение нескольких минут фоновый обработчик создаёт копию в формате WebP (при включённом AVIF — ещё и в AVIF). Оригинал не меняется. Если выгрузка большая — например, несколько тысяч картинок, — очередь разбирается постепенно: днём порциями, ночью быстрее. Если сервер в это время занят, обработка ненадолго откладывается.</li>'
    . '<li><b>Уменьшенные копии для каталога.</b> Превью в списках товаров сайт создаёт при первом показе страницы. Модуль замечает их и конвертирует следующими — обычно в течение пары минут после первого просмотра.</li>'
    . '<li><b>Показ.</b> Как только копия готова, посетители со следующего открытия страницы получают картинку в WebP/AVIF. Если копия оказалась почти не легче оригинала, показывается оригинал — в списке она будет «Пропущено».</li>'
    . '</ol>'
    . 'Если товар в 1С получил новую картинку, старая удаляется сайтом вместе с её WebP/AVIF-копией, а новая проходит тот же путь.';

$MESS['COMLY_IMAGECONVERTER_FAQ_3_Q'] = 'Когда я увижу результат?';
$MESS['COMLY_IMAGECONVERTER_FAQ_3_A'] = 'Новые картинки и картинки, которые уже смотрят посетители, обычно готовы в течение нескольких минут. Все старые картинки сайта обрабатываются постепенно — от нескольких часов до нескольких ночей, в зависимости от их количества и режима на вкладке «Нагрузка на сервер». Прогресс виден вверху этой страницы.';

$MESS['COMLY_IMAGECONVERTER_FAQ_4_Q'] = 'Как проверить, что картинка на сайте подменилась?';
$MESS['COMLY_IMAGECONVERTER_FAQ_4_A'] = '<b>Посмотреть результат:</b> в <a href="#QUEUE_URL#">списке картинок</a> у каждой готовой картинки есть две превью — «оригинал» и сконвертированная версия (WEBP или AVIF), рядом размер до и после. Нажмите на превью, чтобы открыть картинку в полном размере и сравнить.<br><br>'
    . '<b>Проверить, что посетители получают версию в WebP/AVIF, — прямо на сайте:</b>'
    . '<ol>'
    . '<li>Откройте страницу товара или каталог в обычном браузере (Chrome, Яндекс Браузер, Safari).</li>'
    . '<li>Нажмите на картинку правой кнопкой мыши и выберите «Открыть изображение в новой вкладке».</li>'
    . '<li>Посмотрите на адрес в новой вкладке. Если в нём есть <code>comly.imageconverter/variants</code> и он заканчивается на <code>.webp</code> или <code>.avif</code> — картинка подменилась. Если адрес заканчивается на <code>.jpg</code> или <code>.png</code> — пока показывается оригинал.</li>'
    . '</ol>'
    . '<b>Через список картинок:</b>'
    . '<ol>'
    . '<li>На сайте нажмите на картинку правой кнопкой и выберите «Копировать адрес изображения».</li>'
    . '<li>Из адреса возьмите имя файла — последнюю часть после косой черты, например <code>qcviug7loty0ivvgdf46dk3ji20lqdo5.jpg</code>. Сайт сам даёт файлам такие имена, имя из 1С здесь не подойдёт.</li>'
    . '<li>Откройте <a href="#QUEUE_URL#">список картинок</a>, вставьте имя в фильтр «Картинка» и нажмите «Найти». В строке будет видно состояние («Ждёт обработки», «Готово», «Пропущено») и сколько весила картинка до и после.</li>'
    . '</ol>'
    . '<b>Если картинка «Готово», а на сайте всё ещё .jpg:</b>'
    . '<ul>'
    . '<li>обновите страницу без кеша — Ctrl+F5 (на Mac — Cmd+Shift+R);</li>'
    . '<li>проверьте, что на вкладке «Показ на сайте» включено «Показывать посетителям картинки в WebP/AVIF»;</li>'
    . '<li>если на сайте включено композитное кеширование, страница могла сохраниться в кеше до обработки — она обновится при следующем сбросе кеша;</li>'
    . '<li>очень старые браузеры намеренно получают оригинал.</li>'
    . '</ul>';

$MESS['COMLY_IMAGECONVERTER_FAQ_5_Q'] = 'Как проверить, что модуль работает в целом?';
$MESS['COMLY_IMAGECONVERTER_FAQ_5_A'] = 'Вверху страницы должно быть зелёное сообщение «Фоновый обработчик работает», а число сконвертированных картинок — расти. Если сообщение красное, передайте специалисту вкладку «Для специалиста»: скорее всего, не настроен запуск по расписанию.';

$MESS['COMLY_IMAGECONVERTER_FAQ_6_Q'] = 'Ухудшится ли качество картинок?';
$MESS['COMLY_IMAGECONVERTER_FAQ_6_A'] = 'В режиме «Сбалансированное» разница на глаз не видна. Если картинка после обработки не стала заметно легче, модуль оставляет оригинал — такие картинки в списке помечены как «Пропущено», это нормально.';

$MESS['COMLY_IMAGECONVERTER_FAQ_7_Q'] = 'Что значит «Пропущено» и «Не удалось» в списке картинок?';
$MESS['COMLY_IMAGECONVERTER_FAQ_7_A'] = '«Пропущено» — картинку не нужно конвертировать: она уже хорошо сжата, повреждена или слишком большая для обработки. На сайте показывается оригинал, причина написана в колонке «Пояснение». «Не удалось» — модуль трижды пытался и не смог; такие картинки можно отправить на повтор кнопкой «Повторить все ошибки» в <a href="#QUEUE_URL#">списке картинок</a>.';

$MESS['COMLY_IMAGECONVERTER_FAQ_8_Q'] = 'Что будет, если выключить модуль?';
$MESS['COMLY_IMAGECONVERTER_FAQ_8_A'] = 'Модуль полностью останавливается: картинки не обрабатываются, посетители видят оригиналы. Уже созданные WebP/AVIF-копии остаются на диске и снова пригодятся после включения. Исключение — режим «Заменять оригиналы»: там посетители продолжат видеть версии в WebP/AVIF, а оригиналы возвращаются кнопкой «Вернуть оригинал» в списке картинок.';

$MESS['COMLY_IMAGECONVERTER_FAQ_9_Q'] = 'Можно ли временно показывать оригиналы, а потом вернуть картинки в WebP/AVIF?';
$MESS['COMLY_IMAGECONVERTER_FAQ_9_A'] = 'Да, в любой момент и без повторной обработки:'
    . '<ol>'
    . '<li>На вкладке «Показ на сайте» снимите галочку «Показывать посетителям картинки в WebP/AVIF» и сохраните — посетители сразу видят оригиналы.</li>'
    . '<li>WebP/AVIF-копии остаются на диске, новые картинки продолжают обрабатываться в фоне.</li>'
    . '<li>Чтобы вернуть картинки в WebP/AVIF, поставьте галочку обратно — они появятся на сайте сразу, конвертировать заново ничего не нужно.</li>'
    . '</ol>'
    . 'Если на сайте включено композитное кеширование, страницы из кеша обновятся после его сброса. Если специалист настроил показ через nginx, переключать нужно там. В режиме «Заменять оригиналы» такого переключателя нет — см. следующий вопрос.';

$MESS['COMLY_IMAGECONVERTER_FAQ_10_Q'] = 'Как вернуть оригиналы, если выбран режим «Заменять оригиналы»?';
$MESS['COMLY_IMAGECONVERTER_FAQ_10_A'] = 'В этом режиме оригинал на время откладывается в резервную копию, а на сайте вместо него лежит версия в WebP/AVIF. Выключение модуля или галочки показа оригиналы не возвращает. Вернуть их можно так:'
    . '<ol>'
    . '<li>Откройте <a href="#QUEUE_URL#">список картинок</a>. При необходимости отфильтруйте по состоянию «Готово» или найдите нужную картинку по имени файла.</li>'
    . '<li><b>Одну картинку:</b> нажмите на значок меню ☰ в начале строки и выберите «Вернуть оригинал».</li>'
    . '<li><b>Несколько сразу:</b> отметьте строки галочками, внизу списка выберите действие «Вернуть оригинал» и нажмите «Применить». Так обрабатывается одна страница списка; для остальных повторите на следующих страницах.</li>'
    . '<li>Если замена больше не нужна, на вкладке «Основное» переключите режим на «Оставлять оригиналы» — иначе новые картинки продолжат заменяться.</li>'
    . '</ol>'
    . 'Вернуть оригинал можно, только пока хранится его копия — срок задаётся на вкладке «Основное» («Сколько дней хранить оригиналы после замены»). Пункт «Удалить старые резервные копии» в меню «Ещё» удаляет копии старше этого срока сразу; после этого такие оригиналы вернуть нельзя. Кнопка «Вернуть оригинал» показывается только у картинок, для которых копия есть.';

$MESS['COMLY_IMAGECONVERTER_FAQ_11_Q'] = 'Как обработать картинки, которые были на сайте до установки модуля?';
$MESS['COMLY_IMAGECONVERTER_FAQ_11_A'] = 'Те, что смотрят посетители, модуль найдёт сам. Чтобы обработать вообще все, откройте <a href="#QUEUE_URL#">список картинок</a> и нажмите «Добавить старые картинки» (каждое нажатие добавляет 500 штук) — или попросите специалиста запустить полную обработку одной командой с вкладки «Для специалиста».';

$MESS['COMLY_IMAGECONVERTER_FAQ_12_Q'] = 'Как удалить лишние файлы модуля или все WebP/AVIF-копии?';
$MESS['COMLY_IMAGECONVERTER_FAQ_12_A'] = 'Оба действия — в <a href="#QUEUE_URL#">списке картинок</a>, меню «Ещё». Оригиналы картинок и резервные копии режима замены они не трогают.'
    . '<ul>'
    . '<li><b>«Удалить лишние файлы»</b> — убирает WebP/AVIF-копии и записи в списке, у которых больше нет оригинала. Такое бывает после «Очистить кеш» в Битриксе (удаляются превью) или если файлы удалили на сервере в обход сайта. Безопасно запускать в любое время. За одно нажатие проверяется не дольше 20 секунд — если файлов много, появится подсказка нажать ещё раз.</li>'
    . '<li><b>«Удалить все WebP/AVIF-копии»</b> — удаляет все созданные модулем копии и очищает список. Посетители сразу получают оригиналы. Если модуль включён, картинки постепенно обработаются заново. Перед удалением спрашивается подтверждение.</li>'
    . '</ul>'
    . 'При удалении самого модуля можно отметить «Удалить WebP/AVIF-копии картинок». Резервные копии оригиналов удаляются только отдельной галочкой — если использовался режим замены, сначала верните оригиналы.';

// О разработчике
$MESS['COMLY_IMAGECONVERTER_HEADING_DEVELOPER'] = 'О разработчике';
$MESS['COMLY_IMAGECONVERTER_DEVELOPER'] = '<p><b>Comly</b> — превращаем внутренние процессы и взаимодействие с клиентами в понятные и автоматизированные цифровые решения.</p>'
    . '<p>'
    . 'Сайт: <a href="https://comly.dev/" target="_blank" rel="noopener">comly.dev</a><br>'
    . 'Почта: <a href="mailto:hi@comly.ru">hi@comly.ru</a><br>'
    . 'Телефон: <a href="tel:+73412331126">+7 (3412) 33-11-26</a><br>'
    . 'MAX: <a href="https://max.ru/u/f9LHodD0cOLarMF4SEhBFTomgRSMbp34XMsb3vtiKxIaRhR1OPqSek1jjAU" target="_blank" rel="noopener">написать в мессенджер</a><br>'
    . 'Адрес: г. Ижевск, ул. Максима Горького, 241, офис 102'
    . '</p>'
    . '<p style="color:#6b7280">ИП Воронцов Р.А., ИНН 183114152006. Версия модуля: #VERSION#. При обращении в поддержку укажите версию модуля и адрес сайта.</p>';

// Для специалиста
$MESS['COMLY_IMAGECONVERTER_EXPERT_INTRO'] = '<p>Параметры для технического специалиста. Числа качества и нагрузки ниже действуют, только если на вкладках «Основное» и «Нагрузка на сервер» выбран вариант «Свои настройки».</p>';
$MESS['COMLY_IMAGECONVERTER_HEADING_CRON'] = 'Запуск по расписанию (обязательно)';
$MESS['COMLY_IMAGECONVERTER_EXPERT_CRON_TEXT'] = 'Строки собраны для этого сервера: путь к сайту и PHP подставлены автоматически. На другом сайте или сервере берите строки из настроек модуля именно там. Первая строка обрабатывает очередь каждую минуту, вторая — ночное окно с увеличенными порциями. <code>flock</code> не даёт запустить вторую копию, пока работает первая; файл блокировки свой у каждого сайта. Если команды <code>flock</code> на сервере нет, строки можно использовать без неё — повторный запуск модуль отсечёт сам.';
$MESS['COMLY_IMAGECONVERTER_HEADING_CLI'] = 'Разовые команды (необязательно)';
$MESS['COMLY_IMAGECONVERTER_EXPERT_CLI_TEXT'] = 'Выполняются вручную в консоли сервера от пользователя сайта, когда нужно. В cron их добавлять <b>не нужно</b>: для работы модуля достаточно строк запуска по расписанию выше. Новые картинки и картинки, которые открывают посетители, попадают в обработку сами.';
$MESS['COMLY_IMAGECONVERTER_CLI_ARCHIVE'] = '<b>Обработать все старые картинки сайта.</b> Ставит в очередь все картинки, загруженные до установки модуля, — в том числе те, что посетители не открывают. Выполняется один раз после установки. То же самое делает кнопка «Добавить старые картинки» в списке картинок; если картинок очень много, её нужно нажать несколько раз.';
$MESS['COMLY_IMAGECONVERTER_CLI_DIR'] = '<b>Обработать уже созданные превью каталога.</b> Обычно не нужна: превью, которые видят посетители, модуль находит сам. Пригодится, чтобы сконвертировать все превью заранее, не дожидаясь показов.';
$MESS['COMLY_IMAGECONVERTER_CLI_ORPHANS'] = '<b>Удалить лишние файлы.</b> Копии и записи, у которых больше нет оригинала, без ограничения по времени. То же, что «Удалить лишние файлы» в списке картинок. Оригиналы не затрагиваются.';
$MESS['COMLY_IMAGECONVERTER_CLI_STATS'] = '<b>Посмотреть прогресс в консоли.</b> Сколько картинок готово, ждёт и сколько места сэкономлено. Те же цифры видны вверху этой страницы.';
$MESS['COMLY_IMAGECONVERTER_HEADING_NGINX'] = 'Показ через nginx (необязательно)';
$MESS['COMLY_IMAGECONVERTER_EXPERT_NGINX_TEXT'] = 'Самый дешёвый способ показа: PHP не участвует. На BitrixVM блок map добавляется в http-секцию, location — в конфигурацию сайта перед обработкой /upload/. После этого «Показывать посетителям картинки в WebP/AVIF» можно выключить.';
$MESS['COMLY_IMAGECONVERTER_HEADING_SERVER_HARDENING'] = 'Защита сервера (необязательно)';
$MESS['COMLY_IMAGECONVERTER_EXPERT_SERVER_HARDENING_TEXT'] = '<p>Модуль защищён сам по себе и не требует этих настроек: он не выполняет внешних команд, не обращается в интернет, проверяет каждый файл по содержимому до обработки, не пропускает файлы вида <code>shell.php.jpg</code> и не выводит ничего при прямом обращении к своим файлам.</p>'
    . '<p>Ниже — общие меры для всего сервера. Они защищают и от уязвимостей в других модулях и библиотеках:</p>'
    . '<ul>'
    . '<li>закрыть в nginx прямой доступ к <code>/local/modules/</code>, <code>/local/php_interface/</code>, <code>/bitrix/modules/</code> (в свежих версиях BitrixVM уже закрыто);</li>'
    . '<li>в <code>/etc/ImageMagick*/policy.xml</code> запретить неиспользуемые форматы: <code>MVG</code>, <code>MSL</code>, <code>SVG</code>, <code>URL</code>, <code>HTTP</code>, <code>HTTPS</code>, <code>PS</code>, <code>EPS</code>, <code>PDF</code>, <code>XPS</code>;</li>'
    . '<li>на боевом сервере выключить вывод ошибок: <code>display_errors = Off</code>;</li>'
    . '<li>запретить выполнение PHP в <code>/upload/</code> (для BitrixVM — правило nginx <code>location ~* ^/upload/.*\.php$ { deny all; }</code>).</li>'
    . '</ul>';
$MESS['COMLY_IMAGECONVERTER_HEADING_ENVIRONMENT'] = 'Окружение';
$MESS['COMLY_IMAGECONVERTER_HEADING_ENCODING'] = 'Кодирование';
$MESS['COMLY_IMAGECONVERTER_HEADING_LIMITS'] = 'Ограничения обработчика (режим «Свои настройки»)';
$MESS['COMLY_IMAGECONVERTER_HEADING_SOURCES'] = 'Какие файлы обрабатывать';
$MESS['COMLY_IMAGECONVERTER_CAPABILITY_IMAGICK'] = 'PHP-расширение Imagick';
$MESS['COMLY_IMAGECONVERTER_CAPABILITY_IMAGICK_WEBP'] = 'Imagick: WebP';
$MESS['COMLY_IMAGECONVERTER_CAPABILITY_IMAGICK_AVIF'] = 'Imagick: AVIF';
$MESS['COMLY_IMAGECONVERTER_CAPABILITY_GD'] = 'PHP-расширение GD';
$MESS['COMLY_IMAGECONVERTER_CAPABILITY_GD_WEBP'] = 'GD: WebP';
$MESS['COMLY_IMAGECONVERTER_CAPABILITY_GD_AVIF'] = 'GD: AVIF';
$MESS['COMLY_IMAGECONVERTER_CAPABILITY_LOAD_AVERAGE'] = 'Чтение load average';
$MESS['COMLY_IMAGECONVERTER_CAPABILITY_CPU'] = 'Процессор';
$MESS['COMLY_IMAGECONVERTER_CAPABILITY_CPU_VALUE'] = 'ядер: #CPU#, load average сейчас: #LOAD#, порог паузы: #THRESHOLD#';
$MESS['COMLY_IMAGECONVERTER_AVAILABLE'] = 'доступно';
$MESS['COMLY_IMAGECONVERTER_NOT_AVAILABLE'] = 'недоступно';

$MESS['COMLY_IMAGECONVERTER_FIELD_ENGINE'] = 'Кодировщик';
$MESS['COMLY_IMAGECONVERTER_ENGINE_AUTO'] = 'Автоматически (Imagick, иначе GD)';
$MESS['COMLY_IMAGECONVERTER_ENGINE_IMAGICK'] = 'Imagick';
$MESS['COMLY_IMAGECONVERTER_ENGINE_GD'] = 'GD';
$MESS['COMLY_IMAGECONVERTER_FIELD_QUALITY_MODE'] = 'Сжатие';
$MESS['COMLY_IMAGECONVERTER_QUALITY_MODE_AUTO'] = 'Авто: JPEG с потерями, PNG → WebP без потерь';
$MESS['COMLY_IMAGECONVERTER_QUALITY_MODE_LOSSY'] = 'Всегда с потерями';
$MESS['COMLY_IMAGECONVERTER_QUALITY_MODE_LOSSLESS'] = 'Всегда без потерь (фото часто становятся больше оригинала)';
$MESS['COMLY_IMAGECONVERTER_FIELD_WEBP_QUALITY'] = 'Качество WebP, 1–100';
$MESS['COMLY_IMAGECONVERTER_FIELD_AVIF_QUALITY'] = 'Качество AVIF, 1–100';
$MESS['COMLY_IMAGECONVERTER_FIELD_MIN_SAVING_PERCENT'] = 'Минимальная экономия, %';
$MESS['COMLY_IMAGECONVERTER_HINT_MIN_SAVING_PERCENT'] = 'Вариант, который меньше оригинала на меньший процент, не сохраняется и не показывается.';
$MESS['COMLY_IMAGECONVERTER_FIELD_MAX_SOURCE_SIZE_MB'] = 'Максимальный размер исходника, МБ';
$MESS['COMLY_IMAGECONVERTER_FIELD_MAX_MEGAPIXELS'] = 'Максимум мегапикселей';
$MESS['COMLY_IMAGECONVERTER_FIELD_MEMORY_LIMIT_MB'] = 'Лимит памяти Imagick, МБ';
$MESS['COMLY_IMAGECONVERTER_FIELD_LOAD_SHARE_PERCENT'] = 'Пауза при загрузке ядер, %';
$MESS['COMLY_IMAGECONVERTER_HINT_LOAD_SHARE_PERCENT'] = 'Порог load average = число ядер × процент. Используется, если явный порог ниже равен 0.';
$MESS['COMLY_IMAGECONVERTER_FIELD_MAX_LOAD_AVERAGE'] = 'Явный порог load average';
$MESS['COMLY_IMAGECONVERTER_HINT_MAX_LOAD_AVERAGE'] = '0 — считать от числа ядер.';
$MESS['COMLY_IMAGECONVERTER_FIELD_PAUSE_MS'] = 'Пауза между файлами, мс';
$MESS['COMLY_IMAGECONVERTER_FIELD_NORMAL_TIME_LIMIT'] = 'Ежеминутный запуск: время, сек.';
$MESS['COMLY_IMAGECONVERTER_FIELD_NORMAL_FILE_LIMIT'] = 'Ежеминутный запуск: файлов';
$MESS['COMLY_IMAGECONVERTER_FIELD_BULK_TIME_LIMIT'] = 'Ночной запуск: время, сек.';
$MESS['COMLY_IMAGECONVERTER_FIELD_BULK_FILE_LIMIT'] = 'Ночной запуск: файлов';
$MESS['COMLY_IMAGECONVERTER_FIELD_SOURCE_DIRS'] = 'Каталоги-источники';
$MESS['COMLY_IMAGECONVERTER_HINT_SOURCE_DIRS'] = 'По одному на строку, от корня сайта: upload, local/templates, bitrix/templates.';
$MESS['COMLY_IMAGECONVERTER_FIELD_EXCLUDE_PATHS'] = 'Исключить файлы';
$MESS['COMLY_IMAGECONVERTER_HINT_EXCLUDE_PATHS'] = 'Префикс пути (/upload/medialibrary/) или маска (*/watermark*), по одному на строку.';

// Ошибки сохранения
$MESS['COMLY_IMAGECONVERTER_ERROR_ENGINE'] = 'Модуль нельзя включить: сервер не умеет создавать выбранный формат. Снимите галочку с недоступного формата или попросите специалиста установить нужные компоненты. Подробности: #DETAILS#';
$MESS['COMLY_IMAGECONVERTER_ERROR_FIELD'] = 'Проверьте значение поля «#FIELD#».';
$MESS['COMLY_IMAGECONVERTER_ERROR_FORMATS'] = 'Выберите хотя бы один формат: WebP или AVIF.';
$MESS['COMLY_IMAGECONVERTER_ERROR_REPLACE_REQUIRES_SINGLE_FORMAT'] = 'При замене оригиналов можно выбрать только один формат — WebP или AVIF.';
$MESS['COMLY_IMAGECONVERTER_ERROR_SOURCE_DIRS'] = 'Укажите хотя бы один каталог-источник (вкладка «Для специалиста»).';
$MESS['COMLY_IMAGECONVERTER_ERROR_WEBP_QUALITY'] = 'Качество WebP — число от 1 до 100.';
$MESS['COMLY_IMAGECONVERTER_ERROR_AVIF_QUALITY'] = 'Качество AVIF — число от 1 до 100.';
$MESS['COMLY_IMAGECONVERTER_ERROR_MIN_SAVING_PERCENT'] = 'Минимальная экономия — от 0 до 90 %.';
$MESS['COMLY_IMAGECONVERTER_ERROR_NORMAL_TIME_LIMIT'] = 'Время ежеминутного запуска — от 5 до 55 секунд.';
$MESS['COMLY_IMAGECONVERTER_ERROR_BULK_TIME_LIMIT'] = 'Время ночного запуска — от 5 до 55 секунд.';
$MESS['COMLY_IMAGECONVERTER_ERROR_NORMAL_FILE_LIMIT'] = 'Файлов за ежеминутный запуск — от 1 до 500.';
$MESS['COMLY_IMAGECONVERTER_ERROR_BULK_FILE_LIMIT'] = 'Файлов за ночной запуск — от 1 до 2000.';
$MESS['COMLY_IMAGECONVERTER_ERROR_MAX_SOURCE_SIZE_MB'] = 'Размер исходника — от 1 до 200 МБ.';
$MESS['COMLY_IMAGECONVERTER_ERROR_MAX_MEGAPIXELS'] = 'Мегапиксели — от 1 до 200.';
$MESS['COMLY_IMAGECONVERTER_ERROR_MAX_LOAD_AVERAGE'] = 'Порог load average — число от 0 до 512.';
$MESS['COMLY_IMAGECONVERTER_ERROR_LOAD_SHARE_PERCENT'] = 'Загрузка ядер — от 10 до 100 %.';
$MESS['COMLY_IMAGECONVERTER_ERROR_PAUSE_MS'] = 'Пауза — от 0 до 5000 мс.';
$MESS['COMLY_IMAGECONVERTER_ERROR_MEMORY_LIMIT_MB'] = 'Лимит памяти — от 64 до 4096 МБ.';
$MESS['COMLY_IMAGECONVERTER_ERROR_BACKUP_RETENTION_DAYS'] = 'Срок хранения оригиналов — от 1 до 3650 дней.';
$MESS['COMLY_IMAGECONVERTER_ERROR_LOAD_PROFILE'] = 'Выберите режим нагрузки.';
$MESS['COMLY_IMAGECONVERTER_ERROR_QUALITY_PROFILE'] = 'Выберите качество картинок.';
