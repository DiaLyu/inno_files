<?php

namespace Inno\Main\Entity;

use Bitrix\Main\Entity;
use Bitrix\Main\Entity\DataManager;
use Bitrix\Main\SystemException;

/**
 * \Inno\Main\Entity\OrderCheckDeliveryQueueTable::getEntity()->createDbTable();
 */
class OrderCheckDeliveryQueueTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'inno_queue_check_delivery';
    }

    /**
     * @throws SystemException
     */
    public static function getMap(): array
    {
        return [
            new Entity\IntegerField('id', [
                'primary' => true,
                'autocomplete' => true
            ]),
            new Entity\IntegerField('order_id', ['required' => true])
        ];
    }
}