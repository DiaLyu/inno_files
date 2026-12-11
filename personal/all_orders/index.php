<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Общая статистика по заказам и покупателям, оплатам (минимальная)");
?><?$APPLICATION->IncludeComponent(
	"dextra:manager.all_orders",
	"",
	Array(
		"IBLOCK_TYPE" => "services",
		"IBLOCK_ID" => "10",
		"PATH_TO_DETAIL" => "/personal/clients/client/detail/?ID=#ID#",
		"ORDERS_PER_PAGE" => "20",
		"MANAGERS_GROUP" => "9",
		"HEAD_MANAGERS_GROUP" => "11",
		"SAVE_IN_SESSION" => "N",
		"PAGER_TEMPLATE" => ".default",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Заказы",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "Y"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>