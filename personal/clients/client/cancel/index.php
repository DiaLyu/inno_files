<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Отмена заказа");
?>   <?$APPLICATION->IncludeComponent(
	"bitrix:sale.personal.order.cancel",
	"",
	Array(
		"PATH_TO_LIST" => "/personal/order/",
		"PATH_TO_DETAIL" => "/personal/order/detail/?ID={$_REQUEST['ID']}",
		"ID" => $_REQUEST["ID"],
		"SET_TITLE" => "Y"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>