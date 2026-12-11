<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("История заказов");
?><?$APPLICATION->IncludeComponent(
	"dextra:manager.history.order.list",
	"",
	Array(
		"IBLOCK_TYPE" => "services",
		"IBLOCK_ID" => "10",
		"PATH_TO_DETAIL" => "/personal/clients/client/detail/?ID=#ID#",
		"PATH_TO_COPY" => "",
		"PATH_TO_EDIT" => "/bitrix/admin/sale_order_new.php?ID=#ID#",
		"PATH_TO_PRINT" => "/personal/order/bill/?ORDER_ID=#ID#",
		"PATH_TO_BASKET" => "/personal/cart/",
		"ORDERS_PER_PAGE" => "20",
		"ID" => $ID,
		"SAVE_IN_SESSION" => "N",
		"PAGER_TEMPLATE" => ".default",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Новости",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>