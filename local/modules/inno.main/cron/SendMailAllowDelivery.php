<?php

use Inno\Main\Entity\OrderCheckDeliveryQueueTable;

$_SERVER['DOCUMENT_ROOT'] = dirname(__FILE__)."/../../../../";
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

echo "<pre>";
ini_set('display_errors',true);
error_reporting(E_ALL);

\Bitrix\Main\Loader::includeModule('inno.main');

try {
    $checkOrdersGetListResult = OrderCheckDeliveryQueueTable::getList([]);

    if ($checkOrdersGetListResult->getSelectedRowsCount() > 0) {
        while ($checkOrder = $checkOrdersGetListResult->fetchObject()) {
            $ordersIdList[] = $checkOrder->get('order_id');
        }
        print_r($ordersIdList);

        $shipmentGetListResult = \Bitrix\Sale\Internals\ShipmentTable::getList([
            "filter" => [
                "!=DELIVERY_DOC_NUM" => "",
                "=ORDER_ID" => $ordersIdList
            ]
        ]);

        print("-------------------1-------------------\n");
        if ($shipmentGetListResult->getSelectedRowsCount() > 0) {
	    print("-------------------2-------------------\n");
            while ($shipment = $shipmentGetListResult->fetchObject()) {
                $date = '';
                if (!is_null($shipment->getDeliveryDocDate())) {
                    $date = $shipment->getDeliveryDocDate()->format('d.m.Y');
                    print("-------------------3-------------------\n");

                    $order = \Bitrix\Sale\Order::load($shipment->getOrderId());
                    $propertyCollection = $order->getPropertyCollection();
                    $propertyCompany = $propertyCollection->getItemByOrderPropertyCode('COMPANY');
                    if (!is_null($propertyCompany)) {
                        $propertyCompanyValue = $propertyCompany->getValue();
                    }
                    $propertyNAME_FOR_1CValue = '';
                    if (empty($propertyCompanyValue)) {
                        $propertyNAME_FOR_1C = $propertyCollection->getItemByOrderPropertyCode('NAME_FOR_1C');
                        if (!is_null($propertyNAME_FOR_1C)) {
                            $propertyNAME_FOR_1CValue = $propertyNAME_FOR_1C->getValue();
                        }
                    }

                    $propertyNUM_ONE_CValue = '';
                    $propertyNUM_ONE_C = $propertyCollection->getItemByOrderPropertyCode('NUM_ONE_C');
                    if (!is_null($propertyNUM_ONE_C)) {
                        $propertyNUM_ONE_CValue = $propertyNUM_ONE_C->getValue();
                    }

                    $propertyDATE_ONE_CValue = '';
                    $propertyDATE_ONE_C = $propertyCollection->getItemByOrderPropertyCode('DATE_ONE_C');
                    if (!is_null($propertyDATE_ONE_C)) {
                        $propertyDATE_ONE_CValue = $propertyDATE_ONE_C->getValue();
                    }

                    $arMailFields = array(
                        'ORDER_ID' => $shipment->getOrderId(),
                        'DELIVERY_DOC_NUM' => $shipment->getDeliveryDocNum(),
                        'DATE' => date('d.m.Y', strtotime($order->getDateInsert())),
                        'DELIVERY_DOC_DATE' => $date,
                        'COMPANY' => empty($propertyCompanyValue) ? $propertyNAME_FOR_1CValue : $propertyCompanyValue,
                        'NUM_ONE_C' => $propertyNUM_ONE_CValue,
                        'DATE_ONE_C' => date('d.m.Y', strtotime($propertyDATE_ONE_CValue))
                    );

                    if (!(empty($arMailFields['NUM_ONE_C'])) && !empty($arMailFields['DATE_ONE_C'])) {
                        $arMailFields['INFO_1C'] = ' (Счет №' . $arMailFields['NUM_ONE_C'] . ' от ' . $arMailFields['DATE_ONE_C'] . ')';
                    }
                    CEvent::Send("MAIL_ALL", 's1', $arMailFields, 'N', '97');

                    $orderCheckDeliveryQueueGetListResult = OrderCheckDeliveryQueueTable::getList(['filter' => ['order_id' => $shipment->getOrderId()]]);

                    if ($orderCheckDeliveryQueueGetListResult->getSelectedRowsCount() > 0) {
                        while ($orderCheck = $orderCheckDeliveryQueueGetListResult->fetchObject()) {
                            OrderCheckDeliveryQueueTable::delete($orderCheck->getId());
                        }
                    }
                }
            }
        }

    }

} catch (\Bitrix\Main\ArgumentException|\Bitrix\Main\SystemException $e) {
    print_r($e);
    \Bitrix\Main\Diag\Debug::dumpToFile($e->getMessage(), '', 'SendMailAllowDeliveryException.log');
}

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_after.php");
