<?
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");

$l_basket_open = isset($_POST["BASKET_OPEN"]) ? intval($_POST["BASKET_OPEN"]) : 0;

$APPLICATION->RestartBuffer();
$APPLICATION->IncludeComponent("bitrix:sale.basket.basket","top.small",Array(
                "OFFERS_PROPS" => array("COLOR_REF"),
                "PATH_TO_ORDER" => "/personal/order.php",
                "HIDE_COUPON" => "N",
                "COLUMNS_LIST" => Array("NAME", "DELETE"),
                "PRICE_VAT_SHOW_VALUE" => "Y",
                "COUNT_DISCOUNT_4_ALL_QUANTITY" => "N",
                "USE_PREPAYMENT" => "N",
                "SET_TITLE" => "N",
                "SHOW_DELAY" => "N"
            )
        );
die();