<?php

namespace Inno\Main\Factories\Basket;

use Bitrix\Currency\CurrencyManager;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Sale\BasketItemBase;
use Inno\Main\DTO\Basket\Item;
use Inno\Main\Repository\File;
use Inno\Main\Repository\Product;
use Bitrix\Iblock\ElementTable;

class BasketItemFactory
{

    /**
     * @throws ObjectPropertyException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws ArgumentException
     * @throws SystemException
     */
    public static function build(BasketItemBase $basketItem): Item
    {

        $basketItemDTO = new Item();
        $basketItemDTO->id = $basketItem->getId();
        $basketItemDTO->quantity = $basketItem->getQuantity();
        $basketItemDTO->product_id = $basketItem->getProductId();
        $basketItemDTO->pageUrl = (string)$basketItem->getField('DETAIL_PAGE_URL');

        // Получаем IBLOCK_ID товара
        $productId = (int)$basketItem->getProductId();
        $iblockId = 0;

        if ($productId > 0 && \Bitrix\Main\Loader::includeModule('iblock')) {
            $element = \CIBlockElement::GetByID($productId)->Fetch();
            if ($element) {
                $iblockId = (int)$element['IBLOCK_ID'];
            }
        }

        $basketItemDTO->iblock_id = $iblockId;

        $productRepository = new Product();
        $detailImageId = $productRepository->getDetailPictureByProductId($basketItem->getProductId());

        if (!is_null($detailImageId) && $detailImageId ) {
            $fileRepository = new File();
            $basketItemDTO->image = $fileRepository->getPathByFileId($detailImageId);
        } else {
            // для картинки курсов
            $element = ElementTable::getRow([
                'select' => [
                    'ID',
                    'IBLOCK_ID',
                    'PREVIEW_PICTURE',
                    'DETAIL_PICTURE',
                ],
                'filter' => [
                    '=ID' => $basketItem->getProductId(),
                    // '=ACTIVE' => 'Y', // при необходимости
                ],
            ]);

            $img = (int)($element['PREVIEW_PICTURE'] ?: $element['DETAIL_PICTURE']);
            if ($img) {
                $fileRepository = new File();
                $basketItemDTO->image = $fileRepository->getPathByFileId($img);
            } else {
                $basketItemDTO->image = '';
            }
        }

        $basketItemDTO->name = $basketItem->getField('NAME');
        $basketItemDTO->maxquantity = 1000000;

        $basketItemDTO->available = $productRepository->getQuantityProductByProductId($basketItem->getProductId()) > 0;
        $basketItemDTO->article = $productRepository->getArticleByProductId($basketItem->getProductId());
        $basketItemDTO->skutext = '';
        $basketItemDTO->checked = !$basketItem->isDelay();

        $specialPriceString = ($productRepository->isProductWithSpecialPriceByProductId($basketItem->getProductId())) ? $productRepository->getSpecialPriceByProdyctId($basketItem->getProductId()) : '';
        $specialPrice = (float)(str_replace(' ', '', $specialPriceString));
        if (!empty($specialPriceString)) {
            $basketOldPrice = (float)($specialPrice * $basketItem->getQuantity());
        } else {
            $basketDiscountPrice = 0;
        }

        $basketPrice = $basketItem->getFinalPrice();
        $basketCurrency = $basketItem->getCurrency();
        $currencySymbolList = CurrencyManager::getSymbolList();
        $basketPercentDiscount = 0;

        $baseOnePrice = (!empty($specialPrice)) ? $specialPrice : $basketItem->getBasePrice();
        $onePrice = (!empty($specialPrice)) ? $specialPrice : $basketItem->getPrice();

        if ($basketOldPrice > $basketPrice && $basketOldPrice > 0) {
            $basketPercentDiscount = roundEx(($basketPrice / $basketOldPrice - 1) * -100, 0);
            $basketItemDTO->price = [
                'base' => $basketOldPrice,
                'discount' => $basketPrice,
                'percent' => $basketPercentDiscount,
                'currency' => $currencySymbolList[$basketCurrency],
                'price' => $onePrice,
                'basePrice' => $baseOnePrice
            ];
        } else {
            $basketOldPrice = $basketItem->getBasePrice() * $basketItem->getQuantity();
            if ($basketOldPrice > $basketPrice && $basketOldPrice > 0) {
                $basketPercentDiscount = roundEx(($basketPrice / $basketOldPrice - 1) * -100, 0);
                $basketItemDTO->price = [
                    'base' => $basketOldPrice,
                    'discount' => $basketPrice,
                    'percent' => $basketPercentDiscount,
                    'currency' => $currencySymbolList[$basketCurrency],
                    'price' => $onePrice,
                    'basePrice' => $baseOnePrice
                ];
            } else {
                $basketOldPrice = 0;
                $basketItemDTO->price = [
                    'base' => $basketPrice,
                    'discount' => $basketOldPrice,
                    'percent' => $basketPercentDiscount,
                    'currency' => $currencySymbolList[$basketCurrency],
                    'price' => $onePrice,
                    'basePrice' => $baseOnePrice
                ];
            }
        }

        return $basketItemDTO;
    }
}
