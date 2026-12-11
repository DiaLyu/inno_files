<?php declare(strict_types = 1);

namespace Rest\Catalog;

/**
 * Класс для работы с ценами
 */
class Price {
    public static function OnGetOptimalPriceResultHandler(&$arResult) {
        if( $GLOBALS['OFFER_ROUND'][$arResult['PRODUCT_ID']])
        {
            $arResult['RESULT_PRICE']['DISCOUNT_PRICE'] = $arResult['DISCOUNT_PRICE'] = $arResult['RESULT_PRICE']['BASE_PRICE'] = round($arResult["RESULT_PRICE"]["DISCOUNT_PRICE"]);
        }
    }
}