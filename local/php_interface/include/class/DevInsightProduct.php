<?php
class DevInsightProduct
{
    public static function getBasketProductItems($arResult){
        $productIDS = [];
        $basketIDS = [];
        $basketItems = [];

        foreach($arResult['ORDERS'] as $order){
            foreach($order['BASKET_ITEMS'] as $item){
                $productIDS[$item['PRODUCT_ID']][] = $item['ID'];
                $basketIDS[$item['ID']] = $item['PRODUCT_ID'];
            }
        }

        $res = CIBlockElement::GetList([],
            [
                'IBLOCK_ID' => Settings::IBLOCK_ID_OFFERS,
                "ID" => array_values($basketIDS)
            ]
            , 0, 0, [
                'ID',
                'PROPERTY_CML2_ARTICLE',
                'PROPERTY_CML2_LINK.PREVIEW_PICTURE',
            ]);
        while($item = $res->Fetch()){
            $product = [
                'ARTICLE' => $item['PROPERTY_CML2_ARTICLE_VALUE'],
            ];
            if(!empty($item['PREVIEW_PICTURE'])){
                $product['PICTURE'] = CFile::GetPath($item['PREVIEW_PICTURE']);
            }else{
                $product['PICTURE'] = CFile::GetPath($item['PROPERTY_CML2_LINK_PREVIEW_PICTURE']);
            }
            foreach($productIDS[$item['ID']] as $basketID){
                $basketItems[$basketID] = $product;
            }
        }
        $res = CIBlockElement::GetList([],
            [
                'IBLOCK_ID' => Settings::IBLOCK_ID_CATALOG,
                "ID" => array_values($basketIDS)
            ], 0, 0,
            [
                'ID',
                'PROPERTY_CML2_ARTICLE',
                'PREVIEW_PICTURE'
            ]);
        while($item = $res->Fetch()){
            $product = [
                'ARTICLE' => $item['PROPERTY_CML2_ARTICLE_VALUE'],
            ];
            if(!empty($item['PREVIEW_PICTURE'])){
                $product['PICTURE'] = CFile::GetPath($item['PREVIEW_PICTURE']);
            }else{
                $product['PICTURE'] = CFile::GetPath($item['PROPERTY_CML2_LINK_PREVIEW_PICTURE']);
            }
            foreach($productIDS[$item['ID']] as $basketID){
                $basketItems[$basketID] = $product;
            }
        }
        return $basketItems;
    }
}
