<?php
class DevInsightOrder
{
    public static function getProperties($ORDER_ID)
    {
        $orderProps = [];
        $propsRes = CSaleOrderPropsValue::GetOrderProps($ORDER_ID);
        while($i = $propsRes->Fetch()){
            $orderProps[$i['CODE']] = $i['VALUE'];
        }
        return $orderProps;
    }
}
