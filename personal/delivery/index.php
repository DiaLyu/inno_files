<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Адрес доставки");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
?><?$APPLICATION->IncludeComponent(
	"dextra:main.profile.address",
	"",
	Array(
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>