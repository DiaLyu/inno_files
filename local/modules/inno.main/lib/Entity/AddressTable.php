<?php

namespace Inno\Main\Entity;

use Bitrix\Main\Entity;
use Bitrix\Main\Entity\DataManager;
use Bitrix\Main\SystemException;

/**
 * \Inno\Main\Entity\AddressTable::getEntity()->createDbTable();
 */
class AddressTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'inno_user_addresses';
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
            new Entity\IntegerField('user_id', ['required' => true]),
            new Entity\IntegerField('person_type', ['required' => true]),
            new Entity\BooleanField('is_used', ['default_value' => false]),
            new Entity\StringField('name', ['required' => true]),
            new Entity\StringField('address', ['required' => true]),
            new Entity\StringField('city', ['required' => true]),
            new Entity\StringField('region', ['required' => true]),
            new Entity\StringField('flat', ['nullable' => true]),
            new Entity\StringField('porch', ['nullable' => true]),
            new Entity\StringField('floor', ['nullable' => true]),
            new Entity\StringField('person_name', ['required' => true]),
            new Entity\StringField('person_phone', ['required' => true]),
            new Entity\StringField('person_email', ['required' => true]),
            new Entity\StringField('company_name', ['nullable' => true]),
            new Entity\StringField('company_inn', ['nullable' => true]),
            new Entity\StringField('company_kpp', ['nullable' => true]),
            new Entity\StringField('company_bik', ['nullable' => true]),
            new Entity\StringField('company_bill', ['nullable' => true]),
            new Entity\BooleanField('deleted', ['required' => true]),
            new Entity\DatetimeField('updated_at', ['required' => true]),
            new Entity\DatetimeField('created_at', ['required' => true]),
            new Entity\DatetimeField('deleted_at', ['nullable' => true]),
        ];
    }
}