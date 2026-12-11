<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Детали заказа");
\CModule::IncludeModule("sale");
\CModule::IncludeModule("catalog");
?><?$APPLICATION->IncludeComponent(
	"bitrix:sale.personal.order.detail",
	".default",
	Array(
		"PATH_TO_LIST" => "/personal/order/",
		"PATH_TO_CANCEL" => "/personal/order/cancel/?ID={$_REQUEST['ID']}",
		"PATH_TO_PAYMENT" => "payment.php",
		"ID" => $_REQUEST['ID'],
		"SET_TITLE" => "Y",
		"PROP_1" => array(),
		"PROP_2" => array()
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>