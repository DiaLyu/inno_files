<?php

namespace Inno\Main\Entity;

use Bitrix\Main\Entity;
use Bitrix\Main\Entity\DataManager;
use Bitrix\Main\SystemException;

class ContactUsFormTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'inno_contactus_form';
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
            new Entity\StringField('name', ['required' => true]),
            new Entity\StringField('phone', ['required' => true]),
            new Entity\StringField('comment', ['required' => true]),
        ];
    }
}