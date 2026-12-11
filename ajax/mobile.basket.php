<?
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");

$APPLICATION->RestartBuffer();
$APPLICATION->IncludeComponent("bitrix:sale.basket.basket.line","top.small",Array(
    "HIDE_ON_BASKET_PAGES" => "N",
    "PATH_TO_BASKET" => SITE_DIR."personal/cart/",
    "PATH_TO_ORDER" => SITE_DIR."personal/cart/order/",
    "PATH_TO_PERSONAL" => SITE_DIR."personal/",
    "PATH_TO_PROFILE" => SITE_DIR."personal/",
    "PATH_TO_REGISTER" => SITE_DIR."auth/?register=yes",
  )
);?>