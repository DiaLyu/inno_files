<?php namespace Rest\Helper;

use Bitrix\Main\Loader;

/**
 * Класс помощник
 */
class Helper{
    /**
     * Делаем ресортировку по ключу
     * @param $data array
     * @return array
     */
    public static function resort($array,$key)
    {
	    $result = [];

        foreach ($array as $k => $v){
	        $result[$v[$key]] = $v;
        }

        return $result;
    }

    /**
     * Исключаем все кроме цифр
     * @param $str string
     * @return string
     */
    public static function fNumbers($str)
    {
        return preg_replace("/[^0-9]/", '', $str);
    }



    /**
     * Строим древовидную структуру разделов
     * @param $arResult array
     * @return array
     */
    public static function buildTree($arResult)
    {
        if (!empty($arResult)) {
            $parentID = $subParentID = $subsubParentID = $subsubsubParentID = false;

            foreach ($arResult as $i => $arItem) {
                if ($arItem['PARAMS']['DEPTH_LEVEL'] == 1) {
                    $parentID = $i;
                    $arResult[$i]['ITEMS'] = array();
                } elseif ($arItem['PARAMS']['DEPTH_LEVEL'] == 2 && $parentID !== false) {
                    $arResult[$parentID]['ITEMS'][$i] = $arItem;
                    $subParentID = $i;
                    unset($arResult[$i]);
                } elseif ($arItem['PARAMS']['DEPTH_LEVEL'] == 3 && isset($arResult[$parentID]['ITEMS'][$subParentID])) {
                    $arResult[$parentID]['ITEMS'][$subParentID]['ITEMS'][$i] = $arItem;
                    $subsubParentID = $i;
                    unset($arResult[$i]);
                } elseif ($arItem['PARAMS']['DEPTH_LEVEL'] == 4) {
                    $arResult[$parentID]['ITEMS'][$subParentID]['ITEMS'][$subsubParentID]['ITEMS'][$i] = $arItem;
                    $subsubsubParentID = $i;
                    unset($arResult[$i]);
                } elseif ($arItem['PARAMS']['DEPTH_LEVEL'] == 5) {
                    $arResult[$parentID]['ITEMS'][$subParentID]['ITEMS'][$subsubParentID]['ITEMS'][$subsubsubParentID]['ITEMS'][$i] = $arItem;
                    unset($arResult[$i]);
                }
            }

            $result = array_values($arResult);
        }

        return $result;
    }
}