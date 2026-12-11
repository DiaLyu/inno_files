<?php

namespace Inno\Main\Actions;

use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Type\DateTime;
use Inno\Main\Entity\AddressTable;

class CalcMajorExpressDeliveryBaseWithCowellmediAction
{
     /**
      * INNO-87
      * При расчёте стоимости доставки МажорЭкспресс считаем для корзины стоимость товаров, входящих в раздел
      * Cowellmedi и все подразделы.
      *
      * Если $sumPriceCowellmedi для регионов больше 20 000 руб, а для МО больше 10000, то стоимость доставки считаем только для
      * товаров не входящих в разделы и подразделы Cowellmedi.
      * Добавили в беслатную доставку раздел HAENAEM
      *
      * Иначе считаем стоимость доставки для всей корзины.
      * Всё это мы делаем на этапе показа стоимости
      * Скидка только для обычных клиентов
      * Для дистрибьюторов - всегда платная
      */
    public static function get($orderFormDTO)
    {
        // Собираем недостающие данные
        if (empty($orderFormDTO->type)){
            $orderFormDTO->type = 'manager';
            if (isUserByDistributor(CurrentUser::get()->getId())) {
                $orderFormDTO->type = 'user-distributor';
            } elseif (isDistributor(CurrentUser::get()->getId())) {
                $orderFormDTO->type = 'distributor';
            }
        }

        if (empty($orderFormDTO->address)){
            $addresses = [];
            $resultAddressTableGetList = AddressTable::getList(
                [
                    'order' => [
                        'id' => 'desc'
                    ],
                    'filter' => [
                        'user_id' => CurrentUser::get()->getId(),
                        'deleted' => false
                    ]
                ]);
            if ($resultAddressTableGetList->getSelectedRowsCount() > 0) {
                $addresses = $resultAddressTableGetList->fetchAll();
            }

            $orderFormDTO->address = [];
            $orderFormDTO->addressId = 0;

            $resultAddressTableGetList = AddressTable::getList(
                [
                    'filter' => [
                        'user_id' => CurrentUser::get()->getId(),
                        'is_used' => true,
                        'deleted' => false
                    ]
                ]);
            if ($resultAddressTableGetList->getSelectedRowsCount() > 0) {
                $addresses = $resultAddressTableGetList->fetchAll();
            }

            if (! is_null($addresses[0])) {
                $orderFormDTO->address = $addresses[0];
                $orderFormDTO->addressId = (int) $addresses[0]['id'];
            }
        }

        $arrBlocksId = [];
        $sumPriceCowellmedi = 0;
        $otherSum = 0;

        //ToDO возможно $itemsCountCowellmedi нужно удалить, не понятно для чего эта переменная
        $itemsCountCowellmedi = 0;
        $itemsCountOther = 0;

        // Получаем список ID разделов Cowellmedi
        $cowellmediSection = \CIBlockSection::GetByID(318)->Fetch(); // 318 - ID раздела Cowellmedi
        $haenaenSection = \CIBlockSection::GetByID(147312)->Fetch(); // 147312 - ID раздела Haenaem

        $arrBlocksId = [$cowellmediSection['ID']]; // включаем сам раздел в массив
        $arrBlocksId = [$haenaenSection['ID']]; // включаем сам раздел в массив

        $cowellSections = \CIBlockSection::GetList([
            "SORT" => "ASC"
        ],
            [
                "IBLOCK_ID" => $cowellmediSection["IBLOCK_ID"],
                ">LEFT_MARGIN" => $cowellmediSection["LEFT_MARGIN"],
                "<RIGHT_MARGIN" => $cowellmediSection["RIGHT_MARGIN"],
                ">DEPTH_LEVEL" => $cowellmediSection["DEPTH_LEVEL"],
                "ACTIVE" => "Y"
            ]);

        while ($block = $cowellSections->GetNext()) {
            $arrBlocksId[] = $block['ID'];
        }

        $haenaemSections = \CIBlockSection::GetList([
            "SORT" => "ASC"
        ],
            [
                "IBLOCK_ID" => $haenaenSection["IBLOCK_ID"],
                ">LEFT_MARGIN" => $haenaenSection["LEFT_MARGIN"],
                "<RIGHT_MARGIN" => $haenaenSection["RIGHT_MARGIN"],
                ">DEPTH_LEVEL" => $haenaenSection["DEPTH_LEVEL"],
                "ACTIVE" => "Y"
            ]);

        while ($block = $haenaemSections->GetNext()) {
            $arrBlocksId[] = $block['ID'];
        }

        // Получаем список торговых предложений
        $productItems = $orderFormDTO->basket['items'];

        // Суммируем суммы торговых предложений, которые не относятся к разделам Cowellmedi
        foreach ($productItems as $item) {
            $product = \CCatalogProduct::GetByID($item['product_id']);

            if ($product['TYPE'] === '4') {
                $product = \CCatalogSku::GetProductInfo($item['product_id']);
            }

            $arrSection = \CCatalogProduct::GetProductSections($product['ID']);

            if ($arrSection && !empty(array_intersect($arrBlocksId, $arrSection))) {
                $sumPriceCowellmedi += $item['total']['discount'] ?? $item['total']['base'];
                $itemsCountCowellmedi = $itemsCountCowellmedi - 1;
            } else {
                $otherSum += $item['total']['base'];
                $itemsCountOther = $itemsCountOther + 1;
            }
        }

        // Это Регионы
        if ($orderFormDTO->type == 'manager' && $sumPriceCowellmedi > 20000 &&
            $orderFormDTO->address['city'] != 'Москва' && $orderFormDTO->address['region'] != 'Московская область' &&
            $orderFormDTO->address['region'] != 'Центральный федеральный округ;Московская область') {
            $sum = $otherSum;
            $quantity = $itemsCountOther;
        } elseif ($orderFormDTO->type == 'manager' && $sumPriceCowellmedi > 10000 &&
            ($orderFormDTO->address['region'] == 'Московская область' ||
                $orderFormDTO->address['region'] == 'Центральный федеральный округ;Московская область')) {
            $sum = $otherSum;
            $quantity = $itemsCountOther;
        } else {
            $sum = $orderFormDTO->basket['total']['discount'];
            $quantity = $orderFormDTO->basket['totalCount'];
        }

        //$sum и $quantity - Это сумма и кол-во используемое для расчета стоимости доставки

        return [
            'sum' => $sum,
            'sum_cowellmedi' => $sumPriceCowellmedi,
            'quantity' => $quantity,
        ];
    }
}