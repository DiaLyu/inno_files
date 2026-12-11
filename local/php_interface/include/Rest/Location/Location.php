<?php namespace Rest\Location;

use Bitrix\Main\Loader;
use Bitrix\Sale\Location\LocationTable;

/**
 * Класс для логирования
 */
class Location{
    /**
     * Получаем id местоположения по его названию
     * @param $cityName string
     * @return int
     */
    public static function getLocationCodeByName($cityName){
        Loader::includeModule('sale');

        $res = LocationTable::getList([
            'filter' => [
                '=NAME.LANGUAGE_ID' => 'ru', // Указываем русский язык
                '=NAME.NAME' => $cityName,
            ],
            'select' => [
                'ID',
                'CODE',
                'NAME_RU' => 'NAME.NAME',
            ]
        ]);

        if ($item = $res->fetch()) {
            $locationId = $item['CODE'];
            return $locationId;
        }

        return 0;
    }
}