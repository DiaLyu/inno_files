<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Контактные лица");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
?><?$APPLICATION->IncludeComponent(
	"dextra:main.contacts",
	"fancy",
	Array(
		"IBLOCK_TYPE" => "services",
		"IBLOCK_ID" => "17",
		"MANAGERS_GROUP" => "9",
		"HEAD_MANAGERS_GROUP" => "11",
		"USER_ID" => "0"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>