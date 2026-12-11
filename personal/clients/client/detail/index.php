<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Детали заказа");
?><?$APPLICATION->IncludeComponent(
	"dextra:manager.client.order.detail",
	"",
	Array(
		"PATH_TO_LIST" => "/personal/order/",
		"PATH_TO_CANCEL" => "/personal/order/cancel/?ID={$_REQUEST['ID']}",
		"PATH_TO_PAYMENT" => "payment.php",
		"ID" => $_REQUEST['ID'],
		"SET_TITLE" => "Y",
		"PROP_1" => "",
		"PROP_2" => ""
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>