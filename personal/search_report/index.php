<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Отчет по статистике поиска");
?><?$APPLICATION->IncludeComponent(
	"dextra:head.manager.statistic.table",
	"",
	Array(
		"PHRASES_COUNT" => "20"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>