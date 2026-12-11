<?php

namespace Inno\Main\Repository;

use Bitrix\Catalog\EO_Product;
use Bitrix\Catalog\ProductTable;
use Bitrix\Iblock\Elements\ElementCatalogTable;
use Bitrix\Iblock\Elements\ElementOffersTable;
use Bitrix\Iblock\Elements\EO_ElementCatalog;
use Bitrix\Iblock\Elements\EO_ElementOffers;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Entity\ExpressionField;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;

class Product
{
    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getDetailPictureByProductId(int $productId): ?int
    {
        $result = \Bitrix\Catalog\ProductTable::getById($productId);
        if ($result->getSelectedRowsCount() > 0) {
            $product = $result->fetchObject();
            if ($product->getType() == ProductTable::TYPE_OFFER) {
                $iblockElement = $this->getLinkedIblockElementByOffer($product);
            } else {
                $iblockElement = $this->getIblockElementByProduct($product);
            }
            if (!is_null($iblockElement)) {
                return $iblockElement->getPreviewPicture();
            }
        }
        return null;
    }

    /**
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentException
     */
    public function getIblockElementByOffer(EO_Product $product): ?EO_ElementOffers
    {
        $elementOffer = $this->getIblockElementByOfferId($product->getId());
        if (!is_null($elementOffer)) {
            return $elementOffer;
        }

        return null;
    }

    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getIblockElementByOfferId(int $offerId): ?EO_ElementOffers
    {
        $elementOfferResult = ElementOffersTable::getById($offerId);
        if ($elementOfferResult->getSelectedRowsCount() > 0) {
            return $elementOfferResult->fetchObject();
        }

        return null;
    }

    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getLinkedIblockElementByOffer(EO_Product $product): ?EO_ElementCatalog
    {

        $elementOffer = $this->getLinkedIblockElementByOfferId($product->getId());
        if (!is_null($elementOffer)) {
            return $elementOffer;
        }

        return null;
    }

    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getLinkedIblockElementByOfferId(int $offerId): ?EO_ElementCatalog
    {
        $elementOfferResult = ElementOffersTable::getById($offerId);
        if ($elementOfferResult->getSelectedRowsCount() > 0) {
            $elementOffer = $elementOfferResult->fetchObject();
            $linkElementProduct = $elementOffer->fillCml2Link()->getValue();
            return $this->getIblockElementByProductId($linkElementProduct);
        }
        return null;
    }

    /**
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentException
     */
    public function getIblockElementByProduct(EO_Product $product): ?EO_ElementCatalog
    {
        /** @var EO_ElementCatalog $product */
        $elementProduct = $this->getIblockElementByProductId($product->getId());
        if (!is_null($elementProduct)) {
            return $elementProduct;
        }
        return null;
    }

    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getIblockElementByProductId(int $productId): ?EO_ElementCatalog
    {
        $elementCatalogTableEntity = ElementCatalogTable::getEntity();
        $elementCatalogTableEntity->addField(
            new ExpressionField(
                'SECTION_CODE_PATH',
                'CONCAT(
                    COALESCE(%s,""), "/",
                    COALESCE(%s,""), "/",
                    COALESCE(%s,""), "/",
                    COALESCE(%s,""), "/",
                    COALESCE(%s,""), "/"
                )',
                [
                    'IBLOCK_SECTION.PARENT_SECTION.PARENT_SECTION.PARENT_SECTION.PARENT_SECTION.CODE',
                    'IBLOCK_SECTION.PARENT_SECTION.PARENT_SECTION.PARENT_SECTION.CODE',
                    'IBLOCK_SECTION.PARENT_SECTION.PARENT_SECTION.CODE',
                    'IBLOCK_SECTION.PARENT_SECTION.CODE',
                    'IBLOCK_SECTION.CODE',
                ]
            )
        );

        $elementCatalogTableEntity->addField(
            new ExpressionField(
                'DETAIL_PAGE_URL',
                'REPLACE(
                    REPLACE(
                        REPLACE(
                            REPLACE(
                                REPLACE(
                                    REPLACE(
                                        REPLACE(
                                            REPLACE(
                                                %s, "#ID#", %s
                                            ), "#ELEMENT_CODE#", %s
                                        ), "#SECTION_CODE_PATH#", %s
                                    ), "#SITE_DIR#", ""
                                ), "//", "/"
                            ), "//", "/"
                        ), "//", "/"
                    ), "//", "/"
                )',
                ['IBLOCK.DETAIL_PAGE_URL', 'ID', 'CODE', 'SECTION_CODE_PATH']
            )
        );

        $elementProductResult = ElementCatalogTable::getById($productId);
        if ($elementProductResult->getSelectedRowsCount() > 0) {
            return $elementProductResult->fetchObject();
        }
        return null;
    }

    /**
     * @throws ObjectPropertyException
     * @throws ArgumentException
     * @throws SystemException
     */
    public function getArticleByProductId(int $productId): string
    {
        $result = \Bitrix\Catalog\ProductTable::getById($productId);
        if ($result->getSelectedRowsCount() > 0) {
            $product = $result->fetchObject();
            if ($product->getType() == ProductTable::TYPE_OFFER) {
                $iblockElement = $this->getIblockElementByOffer($product);
            } else {
                $iblockElement = $this->getIblockElementByProduct($product);
            }
            if (!is_null($iblockElement)) {
                $property = $iblockElement->fillCml2Article();
                if (!is_null($property)) {
                    return $property->getValue();
                }
            }
        }
        return '';
    }

    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getQuantityProductByProductId(int $productId): int
    {
        $result = \Bitrix\Catalog\ProductTable::getById($productId);
        if ($result->getSelectedRowsCount() > 0) {
            $product = $result->fetchObject();
            return $product->getQuantity();
        }
        return 0;
    }

    /**
     * @throws ObjectPropertyException
     * @throws ArgumentException
     * @throws SystemException
     */
    public function isProductWithSpecialPriceByProductId(int $productId): float
    {
        $result = \Bitrix\Catalog\ProductTable::getById($productId);
        if ($result->getSelectedRowsCount() > 0) {
            $product = $result->fetchObject();
            if ($product->getType() == ProductTable::TYPE_OFFER) {
                $iblockElement = $this->getIblockElementByOffer($product);
            } else {
                $iblockElement = $this->getIblockElementByProduct($product);
            }
            if (!is_null($iblockElement)) {
                $property = $iblockElement->fillTovarYavlyaetsyaSpetspredlozheniem();
                if (!is_null($property)) {
                    if ($property->getValue() == 'Да') {
                        return true;
                    }
                }
            }
        }
        return false;
    }

    /**
     * @throws ObjectPropertyException
     * @throws ArgumentException
     * @throws SystemException
     */
    public function getSpecialPriceByProdyctId(int $productId): string
    {
        $result = \Bitrix\Catalog\ProductTable::getById($productId);
        if ($result->getSelectedRowsCount() > 0) {
            $product = $result->fetchObject();
            if ($product->getType() == ProductTable::TYPE_OFFER) {
                $iblockElement = $this->getIblockElementByOffer($product);
            } else {
                $iblockElement = $this->getIblockElementByProduct($product);
            }
            if (!is_null($iblockElement)) {
                $property = $iblockElement->fillStarayaTsenaDlyaSpetsPredlozheniy();
                if (!is_null($property)) {
                    return $property->getValue();
                }
            }
        }
        return '';
    }
}