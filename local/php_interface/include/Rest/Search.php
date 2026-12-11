<?php namespace Rest;

/**
 * Действия при поисковой оптимизации
 */
class Search{

    //При индексации исключаю из индекса товары ищ корня
    public static function BeforeIndexHandler($arFields)
    {
        $clearIndex = 0;

         if($arFields["MODULE_ID"] == 'iblock' && $arFields["TITLE"] != '' && IntVal($arFields["ITEM_ID"]) && ($arFields['PARAM2'] == 36 || $arFields['PARAM2'] == 4))
        {
            if(\CModule::IncludeModule("iblock")){
                $res = \CIBlockElement::GetList(Array(), array("ID"=>$arFields["ITEM_ID"]), false, Array("nPageSize"=>1), array("ID", "NAME", "IBLOCK_SECTION_ID"));
                while($fields = $res->Fetch())
                {
                    if(!$fields["IBLOCK_SECTION_ID"]){
                        $clearIndex = 1;
                    }
                }
            }
        }

        //Добавляем в индексацию название ТП
        if($arFields["MODULE_ID"] == "iblock" && substr($arFields["ITEM_ID"], 0, 1) != "S" && $arFields['PARAM2'] == 4)
        {
            \Bitrix\Main\Loader::includeModule('catalog');

            $ID = $arFields["ITEM_ID"];
            $res = \CCatalogSKU::getOffersList($ID, 4, ['ACTIVE' => 'Y'], ['NAME', 'PROPERTY_CML2_ARTICLE']);

            if(!empty($res[$ID])){
                $str = '';

                foreach ($res[$ID] as $r){
                    if($str)
                        $str.= ' ';

                    $str .= $r['NAME'];

                    if ($r['PROPERTY_CML2_ARTICLE_VALUE']){
                        if($str)
                            $str.= ' ';

                        $str .= $r['PROPERTY_CML2_ARTICLE_VALUE'];
                    }
                }

                $arFields["TITLE"] .= $str;
            }
        }

        if($clearIndex)
        {
            $arFields["TITLE"] = '';
            $arFields["BODY"] = '';
            $arFields["TAGS"] = '';
        }

        return $arFields;
    }
}