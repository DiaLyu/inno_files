<?php

namespace Comly\ImageConverter;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class ErrorLogger
{
    /** Одна запись каждого типа за хит. */
    private static array $logged = [];

    public static function log(string $type, \Throwable $exception): void
    {
        if (isset(self::$logged[$type])) {
            return;
        }

        self::$logged[$type] = true;

        try {
            \CEventLog::Add([
                'SEVERITY' => 'ERROR',
                'AUDIT_TYPE_ID' => 'COMLY_IMAGECONVERTER_' . $type,
                'MODULE_ID' => Module::ID,
                'ITEM_ID' => $exception::class,
                'DESCRIPTION' => mb_substr($exception->getMessage() . ' @ ' . $exception->getFile() . ':' . $exception->getLine(), 0, 2000),
            ]);
        } catch (\Throwable) {
        }
    }
}
