<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Статус заказа");
?>
<p>   <?$APPLICATION->IncludeComponent(
	"bitrix:sale.personal.order.detail",
	"ajax_status",
	Array(
		"PROP_1" => array(),
		"PROP_2" => array(),
		"PATH_TO_LIST" => "",
		"PATH_TO_CANCEL" => "",
		"PATH_TO_PAYMENT" => "payment.php",
		"SET_TITLE" => "Y",
		"ID" => [ID]
	)
);?></p>

<p>По всем вопросам Вы можете связаться с вашим менеджером</p>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>