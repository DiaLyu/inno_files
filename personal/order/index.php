<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("История заказов");
\CModule::IncludeModule("sale");
\CModule::IncludeModule("catalog");
?><?$APPLICATION->IncludeComponent(
	"bitrix:sale.personal.order",
	".default",
	array(
		"PATH_TO_DETAIL" => "detail/?ID=#ID#",
		"PATH_TO_COPY" => "",
		"PATH_TO_CANCEL" => "",
		"PATH_TO_BASKET" => "/personal/cart/",
		"ORDERS_PER_PAGE" => "50",
		"ID" => $ID,
		"SET_TITLE" => "N",
		"SAVE_IN_SESSION" => "Y",
		"NAV_TEMPLATE" => "bootstrap_v4",
		"COMPONENT_TEMPLATE" => ".default",
		"PROP_1" => array(
		),
		"PROP_2" => array(
		),
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"SEF_MODE" => "N",
		"CACHE_TYPE" => "N",
		"CACHE_TIME" => "180",
		"CACHE_GROUPS" => "Y",
		"PATH_TO_PAYMENT" => "/personal/order/payment/index.php",
		"CUSTOM_SELECT_PROPS" => array(
		),
		"HISTORIC_STATUSES" => array(
			0 => "F",
		),
		"STATUS_COLOR_N" => "green",
		"STATUS_COLOR_M" => "gray",
		"STATUS_COLOR_A" => "gray",
		"STATUS_COLOR_P" => "yellow",
		"STATUS_COLOR_C" => "gray",
		"STATUS_COLOR_S" => "gray",
		"STATUS_COLOR_F" => "gray",
		"STATUS_COLOR_PSEUDO_CANCELLED" => "red",
		"PATH_TO_LIST" => "/personal/order/",
	),
	false
);?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
