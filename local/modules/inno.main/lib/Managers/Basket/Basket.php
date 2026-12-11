<?php

namespace Inno\Main\Managers\Basket;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\ArgumentTypeException;
use Bitrix\Main\InvalidOperationException;
use Bitrix\Main\NotImplementedException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Sale;
use Inno\Main\Factories\Basket\BasketFactory;
use Inno\Main\Traits\ErrorableTrait;

class Basket
{
    use ErrorableTrait;

    /**
     * @return \Inno\Main\DTO\Basket\Basket
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws ArgumentTypeException
     * @throws InvalidOperationException
     * @throws NotImplementedException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getDTOByCurrentUser(): \Inno\Main\DTO\Basket\Basket
    {
        \Bitrix\Main\Loader::includeModule("sale");
        \Bitrix\Main\Loader::includeModule("catalog");

        $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), 's1');

        if ($basket->isEmpty()) {
            return BasketFactory::buildEmpty();
        }

        /** @bool $isApplyDiscounts
         * Если true, то к корзине были применены скидки. Если false, то стоит проверить пул ошибок $this->getError()
         */
        $basket = $this->applyDiscounts($basket);
        //$basket->refresh();

        return BasketFactory::build($basket);
    }

    /**
     * Применяет скидки к корзине
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws InvalidOperationException
     */
    public function applyDiscounts(Sale\BasketBase $basket)
    {
        $context = new \Bitrix\Sale\Discount\Context\Fuser($basket->getFUserId());
        $discounts = \Bitrix\Sale\Discount::buildFromBasket($basket, $context);
        if (!is_null($discounts)) {
            $resultDiscountCalculate = $discounts->calculate();
            if (!$resultDiscountCalculate->isSuccess()) {
                $this->addErrorsFromArray($resultDiscountCalculate->getErrorMessages());
                return $basket;
            }
            $resultDataDiscountCalculate = $resultDiscountCalculate->getData();
            if (isset($resultDataDiscountCalculate['BASKET_ITEMS'])) {
                $resultBasketApplyDiscount = $basket->applyDiscount($resultDataDiscountCalculate['BASKET_ITEMS']);
                if (!$resultBasketApplyDiscount->isSuccess()) {
                    $this->addErrorsFromArray($resultBasketApplyDiscount->getErrorMessages());
                    return $basket;
                }
            }
        }
        return $basket;
    }
}