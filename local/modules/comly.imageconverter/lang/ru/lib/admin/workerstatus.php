<?php

$MESS['COMLY_IMAGECONVERTER_WORKER_DOWN_TITLE'] = 'Фоновый обработчик не работает';
$MESS['COMLY_IMAGECONVERTER_WORKER_NEVER'] = 'Обработчик ещё ни разу не запускался.';
$MESS['COMLY_IMAGECONVERTER_WORKER_STALE'] = 'Последний запуск: #TIME# (#MINUTES# мин. назад).';
$MESS['COMLY_IMAGECONVERTER_WORKER_CONSEQUENCES'] = 'Новые файлы копятся в очереди, WebP на сайте не появляются, поиск картинок на страницах приостановлен. Уже готовые варианты отдаются как обычно. Нужно добавить запуск по расписанию (cron).';
$MESS['COMLY_IMAGECONVERTER_WORKER_ALIVE'] = 'Фоновый обработчик работает, последний запуск: #TIME#';
$MESS['COMLY_IMAGECONVERTER_WORKER_RESULT_OK'] = 'Обработано: #PROCESSED#, пропущено: #SKIPPED#, ошибок: #FAILED#.';
$MESS['COMLY_IMAGECONVERTER_WORKER_RESULT_OVERLOADED'] = 'Сервер был нагружен, обработка отложена до снижения нагрузки (#MESSAGE#). Обработано до паузы: #PROCESSED#.';
$MESS['COMLY_IMAGECONVERTER_WORKER_RESULT_LOCKED'] = 'Предыдущий запуск ещё не завершился — это нормально при большой очереди.';
$MESS['COMLY_IMAGECONVERTER_WORKER_RESULT_DISABLED'] = 'Обработка была выключена в настройках.';
$MESS['COMLY_IMAGECONVERTER_WORKER_RESULT_NO_ENGINE'] = 'Нет подходящего кодировщика: #MESSAGE#';
