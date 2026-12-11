<?php

namespace Inno\Main\Managers\Basket;

use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Loader;
use Bitrix\Sale\BasketBase;

/**
 * Добавляем свойства курсов в позиции корзины.
 */
final class CourseBasketProperties
{
    private const PROPS = [
        'EDUCATIONS_COURSES_DATE' => 'Дата',
        'EDUCATIONS_COURSES_TIME_START' => 'Время',
        'EDUCATIONS_COURSES_CITIES' => 'Город',
    ];

    public static function fill(BasketBase $basket): void
    {
        if (!Loader::includeModule('iblock')) {
            return;
        }

        $iblockId = (int)(COURSES_IB ?? 0);
        if ($iblockId <= 0) {
            return;
        }

        $productIds = [];
        foreach ($basket as $basketItem) {
            $productIds[] = (int)$basketItem->getProductId();
        }
        $productIds = array_values(array_unique(array_filter($productIds)));
        if (!$productIds) {
            return;
        }

        $courseIds = self::filterCourseIds($iblockId, $productIds);
        if (!$courseIds) {
            return;
        }

        $values = self::loadValues($iblockId, $courseIds);

        foreach ($basket as $basketItem) {
            $productId = (int)$basketItem->getProductId();
            if (empty($values[$productId])) {
                continue;
            }

            $props = [];
            $sort = 100;
            foreach (self::PROPS as $code => $title) {
                if (!isset($values[$productId][$code])) {
                    continue;
                }
                $props[] = [
                    'NAME'  => $title,
                    'CODE'  => 'COURSE_' . $code,
                    'VALUE' => $values[$productId][$code],
                    'SORT'  => $sort += 10,
                ];
            }

            if ($props) {
                $basketItem->getPropertyCollection()->setProperty($props);
            }
        }
    }

    /**
     * @return int[] ID элементов из списка, которые лежат в инфоблоке курсов
     */
    private static function filterCourseIds(int $iblockId, array $productIds): array
    {
        $ids = [];
        $res = ElementTable::getList([
            'select' => ['ID'],
            'filter' => ['=IBLOCK_ID' => $iblockId, '@ID' => $productIds],
        ]);
        while ($row = $res->fetch()) {
            $ids[] = (int)$row['ID'];
        }

        return $ids;
    }

    /**
     * @return array<int, array<string, string>> [elementId => [CODE => value]]
     */
    private static function loadValues(int $iblockId, array $ids): array
    {
        $raw = array_fill_keys($ids, []);
        \CIBlockElement::GetPropertyValuesArray(
            $raw,
            $iblockId,
            ['ID' => $ids],
            ['CODE' => array_keys(self::PROPS)]
        );

        $result = [];
        foreach ($raw as $elementId => $props) {
            foreach ($props as $code => $prop) {
                $value = self::formatValue($prop);
                if ($value !== '') {
                    $result[(int)$elementId][$code] = $value;
                }
            }
        }

        return $result;
    }

    private static function formatValue(array $prop): string
    {
        $value = $prop['VALUE'] ?? '';
        if ($value === '' || $value === null || $value === false || $value === []) {
            return '';
        }
        $value = (array)$value;

        // Привязка к элементу (город из другого инфоблока)
        if (($prop['PROPERTY_TYPE'] ?? '') === 'E') {
            $names = [];
            $res = ElementTable::getList([
                'select' => ['NAME'],
                'filter' => ['@ID' => array_map('intval', $value)],
            ]);
            while ($row = $res->fetch()) {
                $names[] = $row['NAME'];
            }
            return implode(', ', $names);
        }

        // Строка, дата, список (в VALUE уже текст варианта)
        return implode(', ', array_map('strval', $value));
    }
}