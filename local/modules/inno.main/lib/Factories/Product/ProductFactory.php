<?php

namespace Inno\Main\Factories\Product;

use Bitrix\Catalog\EO_Product;
use Bitrix\Currency\CurrencyManager;
use Bitrix\Iblock\Elements\ElementOffersTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use CCatalogProduct;
use Inno\Main\DTO\Product\Product;
use Inno\Main\Repository\File;
use Inno\Main\Repository\Product as ProductRepository;

class ProductFactory
{
    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function build(EO_Product $product): Product
    {
        $fileRepository = new File();
        $productRepository = new ProductRepository();
        $productDTO = new Product();

        $iblockElement = $productRepository->getIblockElementByProduct($product);

        $productDTO->type = $product->fillType();
        $productDTO->name = $iblockElement->getName();
        $productDTO->id = $product->getId();
        $productDTO->skutext = '';
        $productDTO->article = ($iblockElement->fillCml2Article()?->getValue()) ?: '';
        $productDTO->image = ($fileRepository->getPathByFileId($iblockElement->fillDetailPicture())) ?: '';
        $iblockElement->fill(['DETAIL_PAGE_URL']);
        $productDTO->link = $iblockElement->get('DETAIL_PAGE_URL');

        $specialPriceString = ($productRepository->isProductWithSpecialPriceByProductId($product->getId())) ? $productRepository->getSpecialPriceByProdyctId($product->getId()) : '';
        if (!empty($specialPriceString)) {
            $productOldPrice = (float)str_replace(' ', '', $specialPriceString);
        } else {
            $productOldPrice = 0;
        }

        $resultProductOptimalPrice = CCatalogProduct::GetOptimalPrice($product->getId())['RESULT_PRICE'];
        $productOptimalPrice = $resultProductOptimalPrice['BASE_PRICE'];
        if (!empty($productOptimalPrice['RESULT_PRICE']['DISCOUNT_PRICE'])) {
            $productPrice = $resultProductOptimalPrice['DISCOUNT_PRICE'];
        } else {
            $productPrice = $resultProductOptimalPrice['BASE_PRICE'];
        }

        $currencySymbolList = CurrencyManager::getSymbolList();

        $productPercentDiscount = 0;
        if ($productOldPrice > $productPrice && $productPrice > 0) {
            $productPercentDiscount = roundEx(($productPrice / $productOldPrice - 1) * -100, 2);
        }

        if ($productOldPrice > 0) {
            $productDTO->price = [
                'base' => $productOldPrice,
                'discount' => $productPrice,
                'percent' => $productPercentDiscount,
                'currency' => $currencySymbolList[$resultProductOptimalPrice['CURRENCY']],
            ];
        } else {
            $productDTO->price = [
                'base' => $productPrice,
                'discount' => $productOldPrice,
                'percent' => $productPercentDiscount,
                'currency' => $currencySymbolList[$resultProductOptimalPrice['CURRENCY']],
            ];
        }

        return $productDTO;
    }

    /**
     * @throws ObjectPropertyException
     * @throws ArgumentException
     * @throws SystemException
     */
    public static function buildFromOffer(EO_Product $product): Product
    {
        $fileRepository = new File();
        $productRepository = new ProductRepository();
        $productDTO = new Product();

        $iblockElement = $productRepository->getIblockElementByOffer($product);
        $iblockLinkElement = $productRepository->getLinkedIblockElementByOffer($product);
        $image = $fileRepository->getPathByFileId($iblockElement->fillDetailPicture());
        if (is_null($image)) {
            $image = $fileRepository->getPathByFileId($iblockLinkElement->fillDetailPicture());
        }

        $productDTO->type = $product->fillType();
        $productDTO->name = $iblockElement->getName();
        $productDTO->id = $product->getId();
        $productDTO->skutext = '';
        $productDTO->article = ($iblockElement->fillCml2Article()?->getValue()) ?: '';
        $productDTO->image = $image;

        $iblockLinkElement->fill(['DETAIL_PAGE_URL']);
        $link = $iblockLinkElement->get('DETAIL_PAGE_URL');
        if (!is_null($link)) {
            $productDTO->link = $link;
        }

        /**
         * MIN PRICE BY OFFER
         */

        $elementOffersGetListResult = ElementOffersTable::getList([
            'select' => ['ID', 'IBLOCK_ID', 'CML2_LINK'],
            'filter' => [
                'CML2_LINK.VALUE' => $iblockLinkElement->getId()
            ]
        ]);

        $productOptimalPrice = CCatalogProduct::GetOptimalPrice($product->getId())['RESULT_PRICE']['BASE_PRICE'];
        $productOptimalCurrency = '';
        if ($elementOffersGetListResult->getSelectedRowsCount() > 0) {
            while ($elementOffer = $elementOffersGetListResult->fetchObject()) {
                $elementOfferOptimalPrice = CCatalogProduct::GetOptimalPrice($elementOffer->getId());
                if (!empty($elementOfferOptimalPrice['RESULT_PRICE']['DISCOUNT_PRICE']) && $productOptimalPrice > $elementOfferOptimalPrice['RESULT_PRICE']['DISCOUNT_PRICE']) {
                    $productOptimalPrice = $elementOfferOptimalPrice['RESULT_PRICE']['DISCOUNT_PRICE'];
                    $productOptimalCurrency = $elementOfferOptimalPrice['RESULT_PRICE']['CURRENCY'];
                } else {
                    $productOptimalPrice = $elementOfferOptimalPrice['RESULT_PRICE']['BASE_PRICE'];
                    $productOptimalCurrency = $elementOfferOptimalPrice['RESULT_PRICE']['CURRENCY'];
                }
            }
        }

        $currencySymbolList = CurrencyManager::getSymbolList();
        $productPercentDiscount = 0;
        $productOldPrice = 0;

        $productDTO->price = [
            'base' => $productOptimalPrice,
            'discount' => $productOldPrice,
            'percent' => $productPercentDiscount,
            'currency' => $currencySymbolList[$productOptimalCurrency],
        ];

        return $productDTO;
    }

    public static function buildFromSKU(EO_Product $product)
    {
        $fileRepository = new File();
        $productRepository = new ProductRepository();
        $productDTO = new Product();

        $iblockElement = $productRepository->getIblockElementByProduct($product);

        $productDTO->type = $product->fillType();
        $productDTO->name = $iblockElement->getName();
        $productDTO->id = $product->getId();
        $productDTO->skutext = '';
        $productDTO->article = ($iblockElement->fillCml2Article()?->getValue()) ?: '';
        $productDTO->image = ($fileRepository->getPathByFileId($iblockElement->fillDetailPicture())) ?: '';
        $iblockElement->fill(['DETAIL_PAGE_URL']);
        $productDTO->link = $iblockElement->get('DETAIL_PAGE_URL');

        $specialPriceString = ($productRepository->isProductWithSpecialPriceByProductId($product->getId())) ? $productRepository->getSpecialPriceByProdyctId($product->getId()) : '';
        if (!empty($specialPriceString)) {
            $productOldPrice = (float)str_replace(' ', '', $specialPriceString);
        } else {
            $productOldPrice = 0;
        }

        $resultProductOptimalPrice = CCatalogProduct::GetOptimalPrice($product->getId())['RESULT_PRICE'];
        $productOptimalPrice = $resultProductOptimalPrice['BASE_PRICE'];
        $productOptimalCurrency = $resultProductOptimalPrice['CURRENCY'];
        if (is_null($productOptimalPrice)) {
            $productOptimalPrice = 0;
            $offersList = \CCatalogSKU::getOffersList($product->getId());
            foreach ($offersList[$product->getId()] as $offer) {
                $elementOfferOptimalPrice = CCatalogProduct::GetOptimalPrice($offer['ID'])['RESULT_PRICE'];
                if (!empty($elementOfferOptimalPrice['DISCOUNT_PRICE']) && $productOptimalPrice > $elementOfferOptimalPrice['DISCOUNT_PRICE']) {
                    $productOptimalPrice = $elementOfferOptimalPrice['DISCOUNT_PRICE'];
                    $productOptimalCurrency = $elementOfferOptimalPrice['CURRENCY'];
                } else {
                    $productOptimalPrice = $elementOfferOptimalPrice['BASE_PRICE'];
                    $productOptimalCurrency = $elementOfferOptimalPrice['CURRENCY'];
                }
            }
        }

        $currencySymbolList = CurrencyManager::getSymbolList();
        $productPercentDiscount = 0;
        $productOldPrice = 0;

        $productDTO->price = [
            'base' => $productOptimalPrice,
            'discount' => $productOldPrice,
            'percent' => $productPercentDiscount,
            'currency' => $currencySymbolList[$productOptimalCurrency],
        ];

        return $productDTO;
    }
}