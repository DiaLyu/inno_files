<?php

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

// После обновления файлов модуля приводим БД и обработчики к текущей версии.
\Comly\ImageConverter\Install\Migrator::upgradeIfNeeded();
