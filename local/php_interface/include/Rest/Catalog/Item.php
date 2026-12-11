<?php namespace Rest\Catalog;

use Bitrix\Sale;

/**
 * Класс для работы с корзиной
 */
class Item {
    /**
     * Получаем html для вывода кнопки
     * @return string
     */
    public static function getToBasketHTML($arItem, $fastbuy = false) {
        $html = '';

        if(!$GLOBALS['USER']->IsAuthorized())
            return $html;

        $quantity = $arItem['QUANTITY'] ?: $arItem['PRODUCT']['QUANTITY'];

        $isPartner = $arItem['PROPERTIES']['PartnerGoods']['VALUE'] == 'Да' || $arItem['PartnerGoods'] == 298197 ? true : false;

        if($quantity > 0 && !$isPartner){
            /*$html .= '<div class="basket--box"><div class="basket--btn js--data" data-type="basket">
                                <svg width="16" height="16" class="to"><use xlink:href="#basket" x="0" y="0"></use></svg>
                                <svg width="16" height="16" class="in"><use xlink:href="#basket--in" x="0" y="0"></use></svg>
                                <span class="to">Добавить в корзину</span>
                                <span class="in">В корзине</span>
                            </div></div>';*/
            $html .= '<div class="basket--box"><div class="basket--btn js--data" data-type="basket" data-max="' . $quantity . '">
                <svg width="16" height="16" class="to"><use xlink:href="#basket" x="0" y="0"></use></svg>
                <span class="to"><span class="desktop">Добавить в</span><span class="mobile">В</span> корзину</span>
                <div class="in item--quantity">
                    <div class="quantity--minus"><svg width="15" height="2"><use xlink:href="#minus" x="0" y="0"></use></svg></div>
                    <input type="text" class="item--quantity-input" value="1" readonly/>
                    <div class="quantity--plus"><svg width="15" height="14"><use xlink:href="#plus" x="0" y="0"></use></svg></div>
                </div>
            </div></div>';
        }else{
            $html .= '<div class="basket--box basket--box-full"><div class="basket--btns-zakaz">';
                if($isPartner) {
                    $html .= '<div class="basket--btn d--show" data-form="podzakaz" data-id="' . $arItem['ID'] . '"><span>Под заказ</span></div>';
                }else{
                    $html .= '<div class="btn--gray js--subcribe" data-id="' . ($arItem['PARENT_ID'] ?: $arItem['ID']) . '" data-name="' . $arItem['NAME'] . '"><svg width="22" height="20"><use xlink:href="#mail" x="0" y="0"></use></svg><span class="to">Сообщить о наличии</span><span class="in">Уже подписаны</span></div>';
                }
            $html .= '</div></div>';
        }

        if($fastbuy && $quantity > 0){
            $html .= '<div class="btn--light --ripple d--show" data-form="one_click"><span>Купить в один клик</span></div>';
        }

        return $html;
    }

    /**
     * Получаем html для вывода цен
     * $standart используется при вызове из стандартных компонентов
     * Не стандарт из кастомных самописных
     * @return string
     */
    public static function getPriceHTML($arItem, $standart = false, $notNeedOt = false) {
        $html = '';

        $quantity = $arItem['QUANTITY'] ?: $arItem['PRODUCT']['QUANTITY'];

        if($GLOBALS['USER']->IsAuthorized()){
            $html = '<div class="item--price">';

                if(!$standart){
                    $price = !empty($arItem['PRICE']) ? $arItem['PRICE']['DISCOUNT_PRICE'] : $arItem['ORIGINAL_PRICE']['BASE']['PRICE'];
                    $oldprice = $arItem['PRICE']['DISCOUNT_PRICE'] != $arItem['PRICE']['RESULT_PRICE']['BASE_PRICE'] ? $arItem['PRICE']['RESULT_PRICE']['BASE_PRICE'] : null;
                    $oldprice = $oldprice ?: $arItem['OLDPRICE'];
                    $oldprice = $oldprice ?: $arItem['PROPERTIES']['OLDPRICE']['VALUE'];

                    if($arItem['MIN_PRICE']['DISCOUNT_VALUE_VAT'] && empty($arItem["PROPERTIES"]["HIDE_PRICE"]["VALUE"]))
                        $price = $arItem['MIN_PRICE']['DISCOUNT_VALUE_VAT'];
                }else{
                    /*foreach ($arItem['ITEM_PRICES'] as $PRICE){
                        if($PRICE['PRICE_ID'] == 3){
                            $price = $PRICE['PRICE'];

                            if($PRICE['PRICE'] != $PRICE['BASE_PRICE']){
                                $oldprice = $PRICE['BASE_PRICE'];
                            }

                            $old = $arItem['OLDPRICE'] ?: $arItem['PROPERTIES']['OLDPRICE']['VALUE'];
                            if($PRICE['PRICE'] == $PRICE['BASE_PRICE'] && $old){
                                $oldprice = $old;
                            }
                        }
                    }*/

                    $oldprice = $arItem['MIN_PRICE']['DISCOUNT_VALUE'] != $arItem['MIN_PRICE']['VALUE'] ? $arItem['MIN_PRICE']['VALUE'] : null;

                    if($arItem['MIN_PRICE']['DISCOUNT_VALUE_VAT'] && empty($arItem["PROPERTIES"]["HIDE_PRICE"]["VALUE"]))
                        $price = $arItem['MIN_PRICE']['DISCOUNT_VALUE_VAT'];
                }

                $html .= '<div class="item--price-bottom">' . (!$notNeedOt ? 'от ' : '') .  \CurrencyFormat($price, 'RUB') . '</div>';

                if($oldprice){
                    $percent = \Rest\Helper\Number::difInPercentBetweenNums($price, $oldprice);
                    $percent = str_replace('-','',$percent);

                    $html .= '<div class="item--price-top"><div class="item--price-old">' . \CurrencyFormat($oldprice, 'RUB') . '</div><div class="item--price-percent">' . $percent . '%</div></div>';
                }

            $html .= '</div>';

            if($oldprice && $price){
                $html .= '<div class="item--price-economy">Экономия: ' . \CurrencyFormat($oldprice - $price, 'RUB') . '</div>';
            }
        }

        return $html;
    }

    /**
     * Получаем html для вывода стикеров
     * @return string
     */
    public static function getStickersHTML($arItem) {
        if(empty($arItem['PROPERTIES']['STICKERS']['VALUE'])) return '';

        $html = '<div class="item--stickers">';

        foreach ($arItem['PROPERTIES']['STICKERS']['VALUE'] as $sticker){
            $code = \Cutil::translit((string)$sticker,"ru",["replace_space"=>"-","replace_other"=>"-"]);

            $svg = '';
            if($code == 'novinka')
                $svg = '<svg width="14" height="15"><use xlink:href="#novinka" x="0" y="0"></use></svg>';

            if($code == 'vybor-pokupateley')
                $svg = '<svg width="16" height="15"><use xlink:href="#vybor-pokupateley" x="0" y="0"></use></svg>';

            $html .= '<div class="item--sticker" data-item="' . $code . '">' . $svg . '<span>' . $sticker . '</span></div>';
        }

        $html .= '</div>';

        return $html;
    }

    /**
     * Получаем html для вывода количества
     * @return string
     */
    public static function getQuantityHTML($arItem, $needQuantity = false) {
        $strQ = '';
        $quantity = $arItem['QUANTITY'] ?: $arItem['PRODUCT']['QUANTITY'];

        if($needQuantity)
            $strQ = ': <span>' . $quantity . ' шт</span>';

        if($quantity > 1){
            $html = '<div class="item--status --green"><span>В наличии' . $strQ . '</span></div>';
        }

        if($quantity == 1){
            $html = '<div class="item--status --yellow"><span>Под заказ' . $strQ . '</span></div>';
        }

        if($quantity < 1){
            $html = '<div class="item--status --red"><span>Нет в наличии' . $strQ . '</span></div>';
        }

        return $html;
    }

    public static function searchSection($section){
        $SECTION_ID = 0;

        $db = \CIBlockSection::GetList(array(), [
            'IBLOCK_ID' => 34,
            '=DEPTH_LEVEL' => $section['DEPTH_LEVEL'] + 1,
            '=NAME' => $section['NAME'],
            '=CODE' => 'aktsiya_' . $section['CODE'],
            //'!IBLOCK_SECTION_ID' => $section['IBLOCK_SECTION_ID'],
            //'SECTION_ID' => [$GLOBALS['STOCK_SECTION']],
        ], false,[
            'CODE',
            'NAME',
            'ID',
            'DEPTH_LEVEL',
            'PICTURE',
            'DETAIL_PICTURE',
            'DESCRIPTION',
        ]);

        while ($sect = $db->Fetch()) {
            $SECTION_ID = $sect['ID'];
        }

        return $SECTION_ID;
    }

    /* Получаем все разделы в которых лежит товар */
    public static function getItemSections($ID): array
    {
        $arResult = [];

        $elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('catalog');

        $query = new \Bitrix\Main\Entity\Query($elementsEntity);

        $query
            ->setFilter([
                'ID' => $ID,
            ])
            ->setSelect([
                'ID',
                'TIMESTAMP_X',
                'IBLOCK_SECTION_ID',
                'CODE',
                'NAME',
                'IBLOCK_ID',
                'DETAIL_PAGE_URL' => 'IBLOCK.DETAIL_PAGE_URL',

                //Список привязанных разделов
                'SECTION_ELEMENT_ID' => 'SECTION_ELEMENT.IBLOCK_SECTION_ID',
            ]);

        //Список привязанных разделов
        $query->registerRuntimeField("SECTION_ELEMENT",[
            "data_type" => "\Bitrix\Iblock\SectionElementTable",
            'reference' => [
                'this.ID' => 'ref.IBLOCK_ELEMENT_ID'
            ],
        ]);

        $result = $query->exec();

        while ($el = $result->fetch()) {
            $ID = $el['ID'];

            $arResult[$ID]['SECTION_ELEMENT_ID'][] = $el['SECTION_ELEMENT_ID'];
        }

        return $arResult;
    }

    /* Получаем изображения товара */
    public static function getItemImages($ID): int
    {
        $arResult = [];

        $elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('catalog');

        $query = new \Bitrix\Main\Entity\Query($elementsEntity);

        $query
            ->setFilter([
                'ID' => $ID,
            ])
            ->setSelect([
                'ID',
                'PREVIEW_PICTURE',
                'DETAIL_PICTURE',
            ]);
        $result = $query->exec();

        while ($el = $result->fetch()) {
            return $el['DETAIL_PICTURE'] ?: $el['PREVIEW_PICTURE'];
        }

        return 0;
    }

    /* Получаем изображения товара */
    public static function getColorHeader($ID): string
    {
        $arResult = [];

        $elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('catalog');

        $query = new \Bitrix\Main\Entity\Query($elementsEntity);

        $query
            ->setFilter([
                'ID' => $ID,
            ])
            ->setSelect([
                'ID',

                'TP_' => 'COLOR_HEADER',
            ]);
        $result = $query->exec();

        while ($el = $result->fetch()) {
            if($el['TP_VALUE'])
                return $el['TP_VALUE'];
        }

        return '';
    }
}