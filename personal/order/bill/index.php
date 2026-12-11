<?
define("NEED_AUTH", true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Форма счета");
\CModule::IncludeModule("sale");
\CModule::IncludeModule("catalog");
?><?$APPLICATION->IncludeComponent(
	"dextra:sale.order.payform",
	"",
	Array(
		"ID" => $_REQUEST['ORDER_ID']
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>