<?php

namespace Comly\ImageConverter\Event;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Обработчик из 0.1.x. Нужен в первом хите после обновления, пока миграция не сняла регистрацию.
 *
 * @deprecated FileHandler::onAfterFileSave
 */
final class FileSaveHandler
{
    public static function onAfterFileSave(array $file): void
    {
        FileHandler::onAfterFileSave($file);
    }
}
