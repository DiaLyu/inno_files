<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Новые комментарии");
?>  <?$APPLICATION->IncludeComponent(
	"dextra:manager.last.comments",
	"",
	Array(
		"IBLOCK_TYPE" => "services",
		"IBLOCK_ID" => "10",
		"IBLOCK_TYPE2" => "services",
		"IBLOCK_ID2" => "6",
		"MESSAGES_COUNT" => "20",
		"PAGER_TEMPLATE" => ".default",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Комментарии",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>