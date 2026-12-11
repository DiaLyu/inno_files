<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Отчет менеджера");
?><?$APPLICATION->IncludeComponent(
	"dextra:manager.report.order.list",
	"",
	Array(
		"IBLOCK_TYPE" => "services",
		"IBLOCK_ID" => "10",
		"PATH_TO_DETAIL" => "/personal/clients/client/detail/?ID=#ID#",
		"ORDERS_PER_PAGE" => "20",
		"SAVE_IN_SESSION" => "N",
		"PAGER_TEMPLATE" => ".default",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Новости",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "Y"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>