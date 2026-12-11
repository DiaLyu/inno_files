<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Заявки");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
?><?$APPLICATION->IncludeComponent(
	"dextra:manager.requests",
	"",
	Array(
		"IBLOCK_TYPE" => "services",
		"IBLOCK_ID" => "20",
		"IBLOCK2_TYPE" => "services",
		"IBLOCK2_ID" => "21",
		"IBLOCK3_TYPE" => "services",
		"IBLOCK3_ID" => "22",
		"REQUESTS_PER_PAGE" => "20",
		"MANAGERS_GROUP" => "9",
		"HEAD_MANAGERS_GROUP" => "11",
		"CLIENTS_GROUP_LIST" => array("5"),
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