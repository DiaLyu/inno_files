<?php

namespace Inno\Main\Entity;

use Bitrix\Main\Entity;
use Bitrix\Main\Entity\DataManager;
use Bitrix\Main\SystemException;

class SubscribeFormTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'inno_subscribe_form';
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
            new Entity\StringField('mail', ['required' => true]),
        ];
    }
}