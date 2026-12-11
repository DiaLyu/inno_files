<?php

$MESS['COMLY_IMAGECONVERTER_QUEUE_TITLE'] = 'Конвертация изображений: список';
$MESS['COMLY_IMAGECONVERTER_QUEUE_NOT_INSTALLED'] = 'Модуль конвертации изображений не установлен.';
$MESS['COMLY_IMAGECONVERTER_QUEUE_INTRO'] = 'Здесь видно, какие картинки уже сконвертированы, какие ждут своей очереди и почему некоторые пропущены. Ничего делать не нужно — модуль обрабатывает всё сам. Кнопки вверху пригодятся, чтобы добавить старые картинки или повторить неудачные.';
$MESS['COMLY_IMAGECONVERTER_QUEUE_DISABLED_TITLE'] = 'Модуль выключен — картинки из списка сейчас не обрабатываются';
$MESS['COMLY_IMAGECONVERTER_QUEUE_DISABLED_TEXT'] = 'Добавленные картинки ждут своей очереди и начнут конвертироваться после включения модуля в <a href="#SETTINGS_URL#">настройках</a>.';
$MESS['COMLY_IMAGECONVERTER_QUEUE_NAV'] = 'Картинки';
$MESS['COMLY_IMAGECONVERTER_QUEUE_STATUS'] = 'Состояние';
$MESS['COMLY_IMAGECONVERTER_QUEUE_FORMAT'] = 'Формат';
$MESS['COMLY_IMAGECONVERTER_QUEUE_SOURCE'] = 'Картинка';
$MESS['COMLY_IMAGECONVERTER_QUEUE_ORIGINAL'] = 'оригинал';
$MESS['COMLY_IMAGECONVERTER_QUEUE_OPEN'] = 'Открыть в полном размере';
$MESS['COMLY_IMAGECONVERTER_QUEUE_FILE_ID'] = 'ID файла';
$MESS['COMLY_IMAGECONVERTER_QUEUE_SAVING'] = 'Было → стало';
$MESS['COMLY_IMAGECONVERTER_QUEUE_PRIORITY'] = 'Приоритет';
$MESS['COMLY_IMAGECONVERTER_QUEUE_ATTEMPTS'] = 'Попыток';
$MESS['COMLY_IMAGECONVERTER_QUEUE_ERROR'] = 'Пояснение';
$MESS['COMLY_IMAGECONVERTER_QUEUE_BACKUP'] = 'Резервная копия оригинала';
$MESS['COMLY_IMAGECONVERTER_QUEUE_UPDATED'] = 'Обновлено';
$MESS['COMLY_IMAGECONVERTER_QUEUE_ANY'] = '(любое)';
$MESS['COMLY_IMAGECONVERTER_QUEUE_RETRY'] = 'Попробовать ещё раз';
$MESS['COMLY_IMAGECONVERTER_QUEUE_RESTORE'] = 'Вернуть оригинал';
$MESS['COMLY_IMAGECONVERTER_QUEUE_DELETE'] = 'Убрать из списка';
$MESS['COMLY_IMAGECONVERTER_QUEUE_SAVED'] = 'Сэкономлено места и трафика: <b>#SIZE#</b>.';
$MESS['COMLY_IMAGECONVERTER_QUEUE_ARCHIVE_REMAINING'] = 'Старые картинки, ещё не добавленные в список: около <b>#COUNT#</b>. Их можно добавить кнопкой «Добавить старые картинки».';
$MESS['COMLY_IMAGECONVERTER_QUEUE_ARCHIVE_DONE'] = 'Все старые картинки уже добавлены в список.';

$MESS['COMLY_IMAGECONVERTER_STATUS_NEW'] = 'Ждёт обработки';
$MESS['COMLY_IMAGECONVERTER_STATUS_PROCESSING'] = 'Обрабатывается';
$MESS['COMLY_IMAGECONVERTER_STATUS_DONE'] = 'Готово';
$MESS['COMLY_IMAGECONVERTER_STATUS_SKIPPED'] = 'Пропущено';
$MESS['COMLY_IMAGECONVERTER_STATUS_ERROR'] = 'Не удалось';

$MESS['COMLY_IMAGECONVERTER_REASON_NOT_SMALLER'] = 'Картинка уже хорошо сжата — версия в WebP/AVIF почти не меньше по размеру. Показывается оригинал.';
$MESS['COMLY_IMAGECONVERTER_REASON_SOURCE_MISSING'] = 'Файла уже нет на сайте (удалён или заменён).';
$MESS['COMLY_IMAGECONVERTER_REASON_PATH_NOT_ALLOWED'] = 'Файл находится в папке, которая исключена из обработки.';
$MESS['COMLY_IMAGECONVERTER_REASON_SIZE_LIMIT'] = 'Файл слишком большой для обработки (ограничение на вкладке «Для специалиста»).';
$MESS['COMLY_IMAGECONVERTER_REASON_INVALID_IMAGE'] = 'Файл повреждён или не является картинкой JPEG/PNG.';
$MESS['COMLY_IMAGECONVERTER_REASON_TOO_MANY_PIXELS'] = 'Картинка слишком большого разрешения — пропущена, чтобы не перегружать сервер.';
$MESS['COMLY_IMAGECONVERTER_REASON_RESTORED'] = 'Оригинал возвращён вручную.';
$MESS['COMLY_IMAGECONVERTER_REASON_RETRYING'] = 'Не получилось с первого раза — модуль попробует ещё раз автоматически.';
$MESS['COMLY_IMAGECONVERTER_REASON_FAILED'] = 'Не удалось обработать после нескольких попыток. Можно нажать «Попробовать ещё раз»; если не помогает — покажите сообщение ниже специалисту.';

$MESS['COMLY_IMAGECONVERTER_ACTION_SETTINGS'] = 'Настройки модуля';
$MESS['COMLY_IMAGECONVERTER_ACTION_SETTINGS_TITLE'] = 'Вернуться к настройкам конвертации изображений';
$MESS['COMLY_IMAGECONVERTER_ACTION_MORE'] = 'Ещё';
$MESS['COMLY_IMAGECONVERTER_ACTION_ENQUEUE_ARCHIVE'] = 'Добавить старые картинки';
$MESS['COMLY_IMAGECONVERTER_ACTION_ENQUEUE_ARCHIVE_TITLE'] = 'Добавить в очередь все картинки, загруженные до установки модуля. Если картинок очень много, модуль попросит нажать ещё раз и продолжит с того места, где остановился.';
$MESS['COMLY_IMAGECONVERTER_ACTION_RETRY_ERRORS'] = 'Повторить все ошибки';
$MESS['COMLY_IMAGECONVERTER_ACTION_RETRY_ERRORS_TITLE'] = 'Ещё раз попробовать обработать картинки, которые не получилось сконвертировать';
$MESS['COMLY_IMAGECONVERTER_ACTION_CLEANUP_BACKUP'] = 'Удалить старые резервные копии';
$MESS['COMLY_IMAGECONVERTER_ACTION_CLEANUP_BACKUP_TITLE'] = 'Только для режима замены оригиналов: удалить копии старше срока хранения. После этого вернуть такие оригиналы будет нельзя.';
$MESS['COMLY_IMAGECONVERTER_ACTION_RESET_ARCHIVE'] = 'Просмотреть старые картинки заново';
$MESS['COMLY_IMAGECONVERTER_ACTION_RESET_ARCHIVE_TITLE'] = 'Начать добавление старых картинок с самого начала. Уже обработанные картинки повторно не обрабатываются.';

$MESS['COMLY_IMAGECONVERTER_ACTION_CLEAN_ORPHANS'] = 'Удалить лишние файлы';
$MESS['COMLY_IMAGECONVERTER_ACTION_CLEAN_ORPHANS_TITLE'] = 'Удалить WebP/AVIF-копии и записи в списке, у которых больше нет оригинала (например, после очистки кеша или удаления файлов в обход сайта). Оригиналы не затрагиваются.';
$MESS['COMLY_IMAGECONVERTER_ACTION_PURGE_VARIANTS'] = 'Удалить все WebP/AVIF-копии';
$MESS['COMLY_IMAGECONVERTER_ACTION_PURGE_VARIANTS_TITLE'] = 'Удалить все созданные модулем копии и очистить список. Оригиналы и резервные копии режима замены не удаляются. Если модуль включён, картинки обработаются заново.';
$MESS['COMLY_IMAGECONVERTER_ACTION_PURGE_VARIANTS_CONFIRM'] = 'Удалить все WebP/AVIF-копии картинок? Посетители сразу начнут получать оригиналы. Если модуль включён, картинки постепенно обработаются заново.';
$MESS['COMLY_IMAGECONVERTER_DONE_CLEAN_ORPHANS'] = 'Лишние файлы удалены: #COUNT#. Оригиналы не затронуты.';
$MESS['COMLY_IMAGECONVERTER_DONE_CLEAN_ORPHANS_PARTIAL'] = 'Удалено лишних файлов: #COUNT#. Проверены ещё не все — нажмите «Удалить лишние файлы» ещё раз.';
$MESS['COMLY_IMAGECONVERTER_DONE_PURGE_VARIANTS'] = 'Все WebP/AVIF-копии удалены, список очищен (записей: #COUNT#). Оригиналы не затронуты.';
$MESS['COMLY_IMAGECONVERTER_DONE_ENQUEUE_ARCHIVE'] = 'Добавлено картинок: #COUNT#. Они обработаются в фоне.';
$MESS['COMLY_IMAGECONVERTER_DONE_ENQUEUE_ARCHIVE_PARTIAL'] = 'Добавлено картинок: #COUNT#. Просмотрены ещё не все — нажмите «Добавить старые картинки» ещё раз.';
$MESS['COMLY_IMAGECONVERTER_DONE_RETRY_ERRORS'] = 'Отправлено на повтор: #COUNT#.';
$MESS['COMLY_IMAGECONVERTER_DONE_CLEANUP_BACKUP'] = 'Удалено резервных копий: #COUNT#.';
$MESS['COMLY_IMAGECONVERTER_DONE_RESET_ARCHIVE'] = 'Готово: старые картинки будут просмотрены с начала.';
