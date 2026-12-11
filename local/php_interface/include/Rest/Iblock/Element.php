<?php namespace Rest\Iblock;
/**
 * Класс для работы с элементами ИБ
 */
class Element{
    public static function AfterIBlockElementUpdateHandler(&$_arFields) {
        $IBLOCK_CURRENCY_ID = 15; // block of currency
        $CURRENCY = "USD";

        if($_arFields["RESULT"] && $_arFields["IBLOCK_ID"] == $IBLOCK_CURRENCY_ID){
            $arFields = array(
                "IBLOCK_ID",
                "ID",
                "PROPERTY_USD_CURRENCY",
                "PROPERTY_USD_COEFFICIENT",
            );
            $dbItem = \CIBlockElement::GetList(array(), array("ID" => $_arFields["ID"]), false, false, $arFields);
            if($curItem  = $dbItem->Fetch()){
                //change site USD currency
                $new_currency_amount = $curItem["PROPERTY_USD_CURRENCY_VALUE"] * (100 + $curItem["PROPERTY_USD_COEFFICIENT_VALUE"]) / 100;
                $arFields = array(
                    "CURRENCY" => $CURRENCY,
                    "AMOUNT_CNT" => 1,
                    "AMOUNT" => $new_currency_amount,
                );
                $res = \CCurrency::Update($CURRENCY, $arFields);
            }
        }
    }

    // Копируем картинки при копировании инфоблоков
    public static function OnBeforeIBlockElementAddHandler(&$arFields)
    {
        if (!empty($_REQUEST['copyID']) and ($copy_ID = (int)$_REQUEST['copyID']))
        {
            if ($_REQUEST['IBLOCK_ID'] == 56){
                \CModule::IncludeModule('iblock');
                $product = \CIBlockElement::GetByID($copy_ID)->fetch();
                if(!empty($product['DETAIL_PICTURE']))
                    $arFields['DETAIL_PICTURE'] = \CFile::MakeFileArray(\CFile::GetPath($product['DETAIL_PICTURE']));

                if(!empty($product['PREVIEW_PICTURE']))
                    $arFields['PREVIEW_PICTURE'] = \CFile::MakeFileArray(\CFile::GetPath($product['PREVIEW_PICTURE']));

                $res = \CIBlockElement::GetProperty(23, $copy_ID, ['ID' => 'ASC'], ['CODE' => 'FILES']);
                while ($ob = $res->GetNext())
                    $arFields['PROPERTY_VALUES']['FILES'][] = ['VALUE' => \CFile::MakeFileArray(\CFile::GetPath($ob['VALUE'])), 'DESCRIPTION' => ''];

                if(!empty($arFields['PROPERTY_VALUES']['FILES']))
                    \CIblockElement::SetPropertyValues($arFields['ID'], 23, $arFields['PROPERTY_VALUES']['FILES'], 'FILES');

                $res = \CIBlockElement::GetProperty(23, $copy_ID, ['ID' => 'ASC'], ['CODE' => 'CATALOG']);
                if ($ob = $res->GetNext())
                {
                    $arFields['PROPERTY_VALUES']['CATALOG'] = ['VALUE' => \CFile::MakeFileArray(\CFile::GetPath($ob['VALUE'])), 'DESCRIPTION' => ''];
                    \CIblockElement::SetPropertyValues($arFields['ID'], 23, $arFields['PROPERTY_VALUES']['CATALOG'], 'CATALOG');
                }

                $res = \CIBlockElement::GetProperty($_REQUEST['IBLOCK_ID'], $copy_ID, ['ID' => 'ASC'], ['PROPERTY_TYPE' => 'F']);
                while($prop = $res->getNext()){
                    $arFields['PROPERTY_VALUES'][$prop['ID']] = \CFile::MakeFileArray($prop['VALUE']);
                }
            }
        }
    }
}