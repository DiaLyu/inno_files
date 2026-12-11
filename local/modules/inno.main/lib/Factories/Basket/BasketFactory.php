<?php

namespace Inno\Main\Factories\Basket;

use Bitrix\Currency\CurrencyManager;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Sale\BasketBase;
use Inno\Main\DTO\Basket\Basket;

class BasketFactory
{
    /**
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function build(BasketBase $basket): Basket
    {
        $basketCurrency = CurrencyManager::getBaseCurrency();
        $currencySymbolList = CurrencyManager::getSymbolList();

        $basketPrice = roundEx($basket->getOrderableItems()->getPrice(), 2);
        $basketBasePrice = roundEx($basket->getOrderableItems()->getBasePrice(), 2);

        if ($basketBasePrice > $basketPrice) {
            $basketPercentDiscount = roundEx(($basketBasePrice / $basketPrice - 1) * -100, 0);
        } else {
            $basketPercentDiscount = 0;
            $basketPrice = 0;
        }

        $total = [
            'base' => $basketBasePrice,
            'discount' => $basketPrice,
            'percent' => $basketPercentDiscount,
            'currency' => $currencySymbolList[$basketCurrency]
        ];

        $basketDTO = new Basket();
        $basketDTO->totalCount = count($basket->getQuantityList());
        $basketDTO->selectedCount = count($basket->getOrderableItems());
        $basketDTO->total = $total;

        $items = [];
        $basketItems = $basket->getBasketItems();
        foreach ($basketItems as $basketItem) {
            $items[] = BasketItemFactory::build($basketItem);
        }

        $basketDTO->items = $items;

        return $basketDTO;
    }

    public static function buildEmpty(): Basket
    {
        $basketDTO = new Basket();
        $basketDTO->items = [];
        $basketDTO->totalCount = 0;
        $basketDTO->selectedCount = 0;
        $basketDTO->total = [
            'base' => 0,
            'discount' => 0,
            'percent' => 0,
            'currency' => CurrencyManager::getBaseCurrency()
        ];
        return $basketDTO;
    }
}