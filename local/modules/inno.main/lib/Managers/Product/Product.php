<?php

namespace Inno\Main\Managers\Product;

use Bitrix\Catalog\ProductTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentTypeException;
use Bitrix\Main\NotImplementedException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Sale;
use Inno\Main\Factories\Product\ProductFactory;
use Inno\Main\Traits\ErrorableTrait;

class Product
{
    use ErrorableTrait;


    /**
     * @throws NotImplementedException
     * @throws ArgumentTypeException
     * @throws SystemException
     * @throws ObjectPropertyException
     * @throws ArgumentException
     */
    public function getRecommendedProductDTOListByCurrentBasket(): array
    {
        \Bitrix\Main\Loader::includeModule("sale");
        \Bitrix\Main\Loader::includeModule("catalog");

        $returnData = [];
        $productRepository = new \Inno\Main\Repository\Product();
        $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), 's1');
        if ($basket->isEmpty()) {
            return [];
        }

        $basketItems = $basket->getBasketItems();
        /** @var Sale\BasketItem $basketItem */
        foreach ($basketItems as $basketItem) {
            /** Получить элемент инфоблока и выбрать свойство RELATED_ITEMS */
            $result = \Bitrix\Catalog\ProductTable::getById($basketItem->getProductId());
            if ($result->getSelectedRowsCount() > 0) {
                $product = $result->fetchObject();
                if ($product->getType() == ProductTable::TYPE_OFFER) {
                    $iblockElement = $productRepository->getLinkedIblockElementByOffer($product);
                } else {
                    $iblockElement = $productRepository->getIblockElementByProduct($product);
                }
                // если товар является курсом, то просто скипаем его связанные товары
                if (!$iblockElement) {
                    continue;
                }

                $propertyRelatedItems = $iblockElement->fillRelatedItems();
                $propertyRelatedItemsValue = $propertyRelatedItems->getValueList();
                foreach ($propertyRelatedItemsValue as $propertyRelatedItemsValueItem) {
                    $propertyRelatedItemsValueParts = explode(":", $propertyRelatedItemsValueItem);
                    if ($propertyRelatedItemsValueParts[0] == 'item') {
                        $relatedItemResult = \Bitrix\Catalog\ProductTable::getById((int)$propertyRelatedItemsValueParts[1]);
                        if ($relatedItemResult->getSelectedRowsCount() > 0) {
                            $relatedItem = $relatedItemResult->fetchObject();
                            if ($relatedItem->getType() == ProductTable::TYPE_OFFER) {
                                $returnData[] = ProductFactory::buildFromOffer($relatedItem);
                            } else {
                                if ($relatedItem->getType() == ProductTable::TYPE_SKU) {
                                    $returnData[] = ProductFactory::buildFromSKU($relatedItem);
                                } else {
                                    $returnData[] = ProductFactory::build($relatedItem);
                                }
                            }

                        }
                    }
                    if (count($returnData) >= 4) {
                        break;
                    }
                }
            }
            if (count($returnData) >= 4) {
                break;
            }
        }

        return $returnData;
    }
}