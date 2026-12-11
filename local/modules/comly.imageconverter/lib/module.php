<?php

namespace Comly\ImageConverter;

use Bitrix\Main\DI\ServiceLocator;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Доступ к сервисам из .settings.php.
 */
final class Module
{
    public const ID = 'comly.imageconverter';

    public const UPLOAD_SUBDIR = 'comly.imageconverter';

    private function __construct()
    {
    }

    /**
     * @template T of object
     * @param class-string<T> $service
     * @return T
     */
    public static function get(string $service): object
    {
        return ServiceLocator::getInstance()->get($service);
    }
}
