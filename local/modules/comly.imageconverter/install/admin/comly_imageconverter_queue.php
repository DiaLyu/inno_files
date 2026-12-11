<?php

// Выполняется до подключения ядра, функции Битрикса здесь недоступны.
$comlyQueuePage = '/modules/comly.imageconverter/admin/queue.php';

require $_SERVER['DOCUMENT_ROOT'] . (is_file($_SERVER['DOCUMENT_ROOT'] . '/local' . $comlyQueuePage) ? '/local' : '/bitrix') . $comlyQueuePage;
