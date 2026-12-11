<?php

namespace Comly\ImageConverter\Queue;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\Type\DateTime;
use Comly\ImageConverter\Domain\QueueStatus;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Строка = исходник + формат. Индексы создаёт Migrator.
 */
class QueueTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'comly_imageconverter_queue';
    }

    public static function getMap(): array
    {
        return [
            (new IntegerField('ID'))->configurePrimary()->configureAutocomplete(),
            (new IntegerField('FILE_ID'))->configureNullable(),
            (new StringField('SOURCE_PATH'))->configureRequired()->configureSize(1024),
            (new StringField('PATH_HASH'))->configureRequired()->configureSize(40),
            (new StringField('TARGET_FORMAT'))->configureRequired()->configureSize(8),
            (new StringField('STATUS'))->configureRequired()->configureSize(16)->configureDefaultValue(QueueStatus::New->value),
            (new IntegerField('PRIORITY'))->configureRequired()->configureDefaultValue(0),
            (new IntegerField('ATTEMPTS'))->configureRequired()->configureDefaultValue(0),
            (new IntegerField('SOURCE_SIZE'))->configureNullable(),
            (new IntegerField('RESULT_SIZE'))->configureNullable(),
            (new StringField('BACKUP_PATH'))->configureNullable()->configureSize(1024),
            (new TextField('ERROR'))->configureNullable(),
            (new StringField('LOCKED_BY'))->configureNullable()->configureSize(64),
            (new DatetimeField('LOCKED_AT'))->configureNullable(),
            (new DatetimeField('CREATED_AT'))->configureRequired()->configureDefaultValue(static fn (): DateTime => new DateTime()),
            (new DatetimeField('UPDATED_AT'))->configureRequired()->configureDefaultValue(static fn (): DateTime => new DateTime()),
        ];
    }

    public static function hashPath(string $sourcePath): string
    {
        return sha1($sourcePath);
    }
}
