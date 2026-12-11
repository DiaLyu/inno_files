<?php declare(strict_types = 1);

namespace Rest\Catalog;

use Settings;

/**
 * Класс для работы с обменом
 */
class DevInSight {
    public static function finish1C($arParams,$name){
        //copy($name,$_SERVER['DOCUMENT_ROOT']."/upload/1c_files_log/".date("YmdHis").".xml");
        $elSection = new \CIBlockSection();
        $arFilter = [
            'IBLOCK_ID' => 4,
            'ACTIVE' => 'Y',
            '!UF_ACTIVE_BLOCK'=>false,
        ];
        $rsSect = \CIBlockSection::GetList([],$arFilter);
        while ($item = $rsSect->GetNext())
        {
            $elSection->Update($item['ID'], ['ACTIVE'=>'N']);
        }
    }

    public static function exchangeIblockElementLogic(&$arFields)
    {
        if (@$_REQUEST['mode']=='import')
        {
            //Глюки обновления
            if(!(empty($product['DETAIL_TEXT'])) || empty($product)){
                unset ($arFields['DETAIL_TEXT']); // Не перезаписывать детальное описание элементов из 1С
                unset ($arFields['DETAIL_TEXT_TYPE']); // Не перезаписывать детальное описание элементов из 1С
            }
            if(!(empty($product['PREVIEW_TEXT'])) || empty($product)){
                unset ($arFields['PREVIEW_TEXT']); // Не перезаписывать краткое описание элементов из 1С
                unset ($arFields['PREVIEW_TEXT_TYPE']); // Не перезаписывать краткое описание элементов из 1С
            }
            if(!(empty($product['IBLOCK_SECTION_ID'])) || empty($product)){
                unset($arFields['IBLOCK_SECTION']);
                unset($arFields['IBLOCK_SECTION_ID']);
            }
        }
    }

    public static function updElemFields(&$arFields) {
        if (!empty($arFields["XML_ID"]) && !empty($arFields["NAME"])) {
            $elemInfo = \CIBlockElement::GetByID($arFields["ID"]) -> Fetch();
            if ($elemInfo["NAME"] != $arFields["NAME"]) {
                $el = new \CIBlockElement;
                $el->Update($arFields["ID"], ["NAME" => $arFields["NAME"]]);
            }
        }
    }

    public static function setNumOneProp($path)
    {
        $xml = simplexml_load_file($path);

        for ($i=0; $i < count($xml->Документ); $i++)
        {
            $doc = $xml->Документ[$i];
            if($arOrder = \CSaleOrder::GetByID((string)$doc->Номер))
            {
                foreach ($doc->ЗначенияРеквизитов->ЗначениеРеквизита as $key => $value) {
                    if($value->Наименование == 'Номер по 1С')
                    {
                        //\Rest\Log\Log::uLog($value->Значение, 'num::' . date('Y-m-d'));

                        $db_propVals = \CSaleOrderPropsValue::GetList(
                            array("ID" => "DESC"),
                            array("VALUE" =>(string)$value->Значение,'CODE'=>'NUM_ONE_C','ORDER_ID'=>$arOrder['ID'])
                        );
                        if(!$db_propVals->Fetch()){
                            \CSaleOrderPropsValue::Add(array(
                                'NAME' =>'Номер по 1С',
                                'CODE' => 'NUM_ONE_C',
                                'ORDER_PROPS_ID'=> $arOrder['PERSON_TYPE_ID'] == 2 ?'49':'48',
                                'ORDER_ID' => (string)$doc->Номер,
                                'VALUE' => (string)$value->Значение,
                            ));
                        }
                    }

                    if($value->Наименование == 'Дата по 1С')
                    {
                        $val = (string)$value->Значение;
                        //\Rest\Log\Log::uLog($val, 'date::' . date('Y-m-d'));

                        if (!$val && !\Rest\Helper\Date::isIso8601($val))
                            continue;

                        $db_propVals = \CSaleOrderPropsValue::GetList(
                            array("ID" => "DESC"),
                            array("VALUE" =>$val,'CODE'=>'ONE_C_DATE')
                        );
                        if(!$db_propVals->Fetch()){
                            \CSaleOrderPropsValue::Add(array(
                                'NAME' =>'Дата по 1С',
                                'CODE' => 'DATE_ONE_C',
                                'ORDER_PROPS_ID'=> $arOrder['PERSON_TYPE_ID'] == 2 ? '54' : '55',
                                'ORDER_ID' => (string)$doc->Номер,
                                'VALUE' => date('d.m.Y',strtotime($val)),
                            ));
                        }
                    }

                }
            }
        }
    }

    public static function syncOffersToSku()
    {
        $fakeOffersIblockId = Settings::IBLOCK_ID_CATALOG; // основной каталог
        $realOffersIblockId = Settings::IBLOCK_ID_OFFERS; // инфоблок предложений

        self::logWrite("==============================");
        self::logWrite("START: " . date('Y-m-d H:i:s'));

        $startTime = microtime(true);

        // получаем только разделы ТП
        $sectionRes = \CIBlockSection::GetList(
            [],
            [
                'IBLOCK_ID' => $fakeOffersIblockId,
                // '!UF_ACTIVE_BLOCK' => false
            ],
            false,
            ['ID']
        );

        while ($section = $sectionRes->Fetch())
        {
            self::processSection(
                $section['ID'],
                $fakeOffersIblockId,
                $realOffersIblockId
            );
        }

        $time = round(microtime(true) - $startTime, 2);

        self::logWrite("");
        self::logWrite("END: " . date('Y-m-d H:i:s'));
        self::logWrite("DURATION: {$time} sec");
        self::logWrite("==============================");
    }

    private static function processSection(
        $sectionId,
        $fakeOffersIblockId,
        $realOffersIblockId
    )
    {
        self::logWrite("");
        self::logWrite("SECTION ID: " . $sectionId);
        self::logWrite("UPDATED OFFERS:");

        $updated = [];

        $elementRes = \CIBlockElement::GetList(
            [],
            [
                'IBLOCK_ID' => $fakeOffersIblockId,
                'SECTION_ID' => $sectionId,
                'INCLUDE_SUBSECTIONS' => 'Y'
            ],
            false,
            false,
            [
                'ID',
                'XML_ID'
            ]
        );

        while ($fakeOffer = $elementRes->Fetch())
        {
            $xmlId = $fakeOffer['XML_ID'];

            if (!$xmlId)
                continue;

            // ищем реальное ТП
            $realRes = \CIBlockElement::GetList(
                [],
                [
                    'IBLOCK_ID' => $realOffersIblockId,
                    'XML_ID' => $xmlId
                ],
                false,
                false,
                ['ID']
            );

            if (!$realOffer = $realRes->Fetch())
                continue;

            $fakeId = $fakeOffer['ID'];
            $realId = $realOffer['ID'];

            self::syncQuantity($fakeId, $realId);
            self::syncStores($fakeId, $realId);
            self::syncPrice($fakeId, $realId);
            self::syncElementFields($fakeId, $realId);

            // собираем обновлённые ТП
            $updated[] = "Fake {$fakeId} → Real {$realId}";
        }

        if (!empty($updated))
        {
            self::logWrite(
                implode(' || ', $updated)
            );
            self::logWrite(
                "TOTAL UPDATED: " . count($updated)
            );
        }
        else
        {
            self::logWrite("No offers updated");
        }
    }

    // количество и НДС
    private static function syncQuantity($fakeId, $realId)
    {
        $product = \CCatalogProduct::GetByID($fakeId);

        if (!$product)
            return;

        \CCatalogProduct::Update(
            $realId,
            [
                'QUANTITY' => $product['QUANTITY'],
                'VAT_ID' => $product['VAT_ID'],
                'VAT_INCLUDED' => $product['VAT_INCLUDED'],
            ]
        );
    }

    // поля
    private static function syncElementFields($fakeId, $realId)
    {
        $fakeOffer = \CIBlockElement::GetByID($fakeId)->GetNext();

        if (!$fakeOffer)
            return;

        $el = new \CIBlockElement();

        $el->Update(
            $realId,
            [
                'NAME' => $fakeOffer['NAME']
            ]
        );
    }

    // склады
    private static function syncStores($fakeId, $realId)
    {
        $stores = \CCatalogStoreProduct::GetList(
            [],
            [
                'PRODUCT_ID' => $fakeId
            ],
            false,
            false,
            [
                'STORE_ID',
                'AMOUNT'
            ]
        );

        while ($store = $stores->Fetch())
        {
            $storeRes = \CCatalogStoreProduct::GetList(
                [],
                [
                    'PRODUCT_ID' => $realId,
                    'STORE_ID' => $store['STORE_ID']
                ]
            );

            if ($existing = $storeRes->Fetch())
            {
                \CCatalogStoreProduct::Update(
                    $existing['ID'],
                    [
                        'AMOUNT' => $store['AMOUNT']
                    ]
                );
            }
            else
            {
                \CCatalogStoreProduct::Add(
                    [
                        'PRODUCT_ID' => $realId,
                        'STORE_ID' => $store['STORE_ID'],
                        'AMOUNT' => $store['AMOUNT']
                    ]
                );
            }
        }
    }

    // цены
    private static function syncPrice($fakeId, $realId)
    {
        $prices = \CPrice::GetList(
            [],
            [
                'PRODUCT_ID' => $fakeId
            ]
        );

        while ($price = $prices->Fetch())
        {
            $priceRes = \CPrice::GetList(
                [],
                [
                    'PRODUCT_ID' => $realId,
                    'CATALOG_GROUP_ID' => $price['CATALOG_GROUP_ID']
                ]
            );

            if ($existing = $priceRes->Fetch())
            {
                \CPrice::Update(
                    $existing['ID'],
                    [
                        'PRICE' => $price['PRICE'],
                        'CURRENCY' => $price['CURRENCY']
                    ]
                );
            }
            else
            {
                \CPrice::Add(
                    [
                        'PRODUCT_ID' => $realId,
                        'CATALOG_GROUP_ID' => $price['CATALOG_GROUP_ID'],
                        'PRICE' => $price['PRICE'],
                        'CURRENCY' => $price['CURRENCY']
                    ]
                );
            }
        }
    }

    private static function logWrite($text)
    {
        $logFile = $_SERVER['DOCUMENT_ROOT'] . '/upload/sync_log.txt';

        file_put_contents(
            $logFile,
            $text . PHP_EOL,
            FILE_APPEND
        );
    }
}