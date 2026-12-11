<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Детали заказа");
?><?$APPLICATION->IncludeComponent(
    "bitrix:sale.personal.order.detail",
    "order_for_dealer_new",
    Array(
        "PATH_TO_LIST" => "/personal/porder/",
        "PATH_TO_CANCEL" => "/personal/porder/cancel/?ID={$_REQUEST['ID']}",
        "PATH_TO_PAYMENT" => "payment.php",
        "ID" => $_REQUEST['ID'],
        "SET_TITLE" => "Y",
        "PATH_TO_COPY" => "",

        "PROP_1" => array(),
        "PROP_2" => array()
    )
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
