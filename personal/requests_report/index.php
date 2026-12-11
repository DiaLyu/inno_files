<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Отчет по заявкам");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
?><?$APPLICATION->IncludeComponent(
	"dextra:manager.requests.report",
	"",
	Array(
		"IBLOCK_TYPE" => "services",
		"IBLOCK_ID" => "20",
		"IBLOCK2_TYPE" => "services",
		"IBLOCK2_ID" => "21",
		"REQUESTS_PER_PAGE" => "20",
		"MANAGERS_GROUP" => "9",
		"HEAD_MANAGERS_GROUP" => "11",
		"PAGER_TEMPLATE" => ".default",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Заказы",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>