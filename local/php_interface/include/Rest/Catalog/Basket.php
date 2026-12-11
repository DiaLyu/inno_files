<?php namespace Rest\Catalog;

use Bitrix\Sale;

/**
 * Класс для работы с корзиной
 */
class Basket {
    /**
     * Получаем кол-во товаров в корзине и полную стоимость
     * Speed 0.018
     * @return array
     */
    public static function getBasket() {
        \Bitrix\Main\Loader::includeModule("sale");
        \Bitrix\Main\Loader::includeModule("catalog");

        $arBasketItems = $IDS = [];
        $price = $baseprice = $quantity = 0;

        $rsBaskets = \CSaleBasket::GetList(
            array("ID" => "ASC"),
            array("FUSER_ID" => \Bitrix\Sale\Fuser::getId(), "LID" => SITE_ID, "ORDER_ID" => "NULL"),
            false,
            false,
            array(
                "ID", "NAME", "PRODUCT_ID", "QUANTITY", "DELAY", "CAN_BUY", "CURRENCY", "PRODUCT_PRICE_ID", 'BASE_PRICE'
            )
        );

        while ($arItem = $rsBaskets->GetNext()){
            $arItem['OPTIMAL_PRICE']    = \CCatalogProduct::GetOptimalPrice($arItem['PRODUCT_ID']);
            $arBasketItems[]            = $arItem;
            $price                      += $arItem['OPTIMAL_PRICE']['DISCOUNT_PRICE'] * $arItem['QUANTITY'];
            $baseprice                  += $arItem['OPTIMAL_PRICE']['PRICE']['PRICE'] * $arItem['QUANTITY'];
            $quantity                   += 1;
            $IDS[]                      = $arItem['PRODUCT_ID'];
        }

        // --- Получаем картинки ---
        $pictures = [];
        if (!empty($IDS)) {
            $res = \CIBlockElement::GetList(
                [],
                ['ID' => $IDS],
                false,
                false,
                ['ID', 'PREVIEW_PICTURE', 'DETAIL_PICTURE']
            );

            while ($el = $res->Fetch()) {
                $picId = $el['PREVIEW_PICTURE'] ?: $el['DETAIL_PICTURE'];
                if ($picId) {
                    $file = \CFile::GetFileArray($picId);
                    $pictures[$el['ID']] = [
                        'ID'     => $picId,
                        'SRC'    => $file['SRC'],
                        'WIDTH'  => $file['WIDTH'],
                        'HEIGHT' => $file['HEIGHT'],
                    ];
                }
            }
        }

        // Прикрепляем картинку к каждому товару
        foreach ($arBasketItems as &$item) {
            $item['PICTURE'] = $pictures[$item['PRODUCT_ID']] ?? null;
            // или просто путь:
            // $item['PICTURE_SRC'] = $pictures[$item['PRODUCT_ID']]['SRC'] ?? '';
        }
        unset($item);

        return [
            'BASE_PRICE'                => $baseprice,
            'BASE_PRICE_FORMATTED'      => \CCurrencyLang::CurrencyFormat($baseprice, 'RUB', true),
            'PRICE'                     => $price,
            'PRICE_FORMATTED'           => \CCurrencyLang::CurrencyFormat($price, 'RUB', true),
            'QUANTITY'                  => (int)$quantity,
            'BASKET_COUNT'              => (int)$quantity,
            'ITEMS'                     => $arBasketItems,
            'IDS'                       => $IDS,
        ];
    }

    /**
     * Добавляем товар в корзину через апи модуля Catalog
     * @return mixed
     */
    public static function Add($data) {
        \Bitrix\Main\Loader::includeModule("sale");
        \Bitrix\Main\Loader::includeModule("catalog");
        /*
        Если вы хотите добавить товар с произвольной ценой, нужно сделать так:
        $item->setFields(array(
            'QUANTITY' => $quantity,
            'CURRENCY' => Bitrix\Currency\CurrencyManager::getBaseCurrency(),
            'LID' => Bitrix\Main\Context::getCurrent()->getSite(),
            'PRICE' => $customPrice,
            'CUSTOM_PRICE' => 'Y',
       ));
       */

        $fields = [
            'PRODUCT_ID' => $data['ID'], // ID товара, обязательно
            'QUANTITY' => $data['QUANTITY'] ? $data['QUANTITY'] : 1, // количество, обязательно
        ];

        $r = \Bitrix\Catalog\Product\Basket::addProduct($fields);

        if (!$r->isSuccess()) {
            return $r->getErrorMessages();
        }else{
            return true;
        }

    }

    /**
     * Очищаем корзину
     * @return boolean
     */
    public static function basketClean(): ?bool {
        \Bitrix\Main\Loader::includeModule("sale");

        $basket = new \CSaleBasket();
        $basketResultSet = $basket->GetList(
            ['NAME' => 'ASC'],
            ['FUSER_ID' => \Bitrix\Sale\Fuser::getId(), 'LID' => SITE_ID, 'ORDER_ID' => false,]
        );

        while (($basketItem = $basketResultSet->fetch())) {
            \Bitrix\Sale\Internals\BasketTable::delete($basketItem['ID']);
        }

        return true;
    }

    public static function OnBeforeBasketAddHandler(&$arFields)
    {
        // Здесь устанавливается св-во Бренд
        $exchange = $arFields['MODULE'] == '1c_exchange';

        if ($exchange)
            return true;

        global $USER;

        $res = \CIBlockElement::GetList(array(), array("ID" => $arFields['PRODUCT_ID']), false, false, array(
            'ID',
            'IBLOCK_ID',
            'IBLOCK_SECTION_ID',
            'PROPERTY_CML2_LINK',
        ));
        $product = $res->Fetch();
        if (empty($product)) {
            throw new \Exception('Товарное предложение не найдено');
        }

        if (!empty($product['PROPERTY_CML2_LINK_VALUE'])) {
            $res = \CIBlockElement::GetByID($product['PROPERTY_CML2_LINK_VALUE']);
            $product = $res->Fetch();
            if (empty($product)) {
                throw new \Exception('Товар не найден');
            }
        }

        $res = \CIBlockSection::GetNavChain($product['IBLOCK_ID'], $product['IBLOCK_SECTION_ID']);
        if ($row = $res->Fetch()) {
            $root_section_id = $row['ID'];
        }

        if (!empty($root_section_id)) {
            $arFields['PROPS'][] = array(
                "NAME" => "Бренд",
                "CODE" => "brand",
                "VALUE" => $root_section_id
            );
        }
    }
}