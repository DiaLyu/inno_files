<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Клиент");
?><?$APPLICATION->IncludeComponent(
	"dextra:manager.client.order.list",
	"",
	Array(
		"IBLOCK_TYPE" => "services",
		"IBLOCK_ID" => "10",
		"IBLOCK2_TYPE" => "services",
		"IBLOCK2_ID" => "9",
		"MANAGERS_GROUP" => "9",
		"HEAD_MANAGERS_GROUP" => "11",
		"PATH_TO_DETAIL" => "/personal/clients/client/detail/?ID=#ID#",
		"PATH_TO_COPY" => "",
		"PATH_TO_PRINT" => "/personal/order/bill/?ORDER_ID=#ID#",
		"PATH_TO_BASKET" => "/personal/cart/",
		"ORDERS_PER_PAGE" => "20",
		"CLIENT_ID" => $_REQUEST['CLIENT_ID'],
		"ID" => $_REQUEST['ID'],
		"NAV_TEMPLATE" => ""
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>