<?php declare(strict_types = 1);

namespace Rest\Catalog;

/**
 * Класс для работы с функциями админки
 */
class Admin {
    /**
     * Добавляем ограничения доставки
     */
    public static function onSaleDeliveryRestrictionsClassNamesBuildListHandler(\Bitrix\Main\Event $event) {
        return new \Bitrix\Main\EventResult(
            \Bitrix\Main\EventResult::SUCCESS,
            array(
                'salerestrictions' => '/local/php_interface/include/salerestrictions.php'
            )
        );
    }

    /**
     * Добавляем ограничения служб оплаты
     */
    public static function onSalePaySystemRestrictionsClassNamesBuildListHandler(\Bitrix\Main\Event $event) {
        return new \Bitrix\Main\EventResult(
            \Bitrix\Main\EventResult::SUCCESS,
            array(
                'salerestrictions' => '/local/php_interface/include/salerestrictions.php'
            )
        );
    }

    /**
     * Добавляем ограничения доставки
     */
    public static function onSaleDeliveryRestrictionsClassNamesBuildListHandler2(\Bitrix\Main\Event $event) {
        return new \Bitrix\Main\EventResult(
            \Bitrix\Main\EventResult::SUCCESS,
            array(
                'salerestrictions2' => '/local/php_interface/include/salerestrictions2.php'
            )
        );
    }

    /**
     * Добавляем ограничения служб оплаты
     */
    public static function onSalePaySystemRestrictionsClassNamesBuildListHandler2(\Bitrix\Main\Event $event) {
        return new \Bitrix\Main\EventResult(
            \Bitrix\Main\EventResult::SUCCESS,
            array(
                'salerestrictions2' => '/local/php_interface/include/salerestrictions2.php'
            )
        );
    }
}