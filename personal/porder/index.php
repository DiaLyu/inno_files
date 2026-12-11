<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Заказы дистрибьютору");
if($_GET['status'] == 'Z') $_REQUEST['filter_history'] = 'Y';

if($_GET['date']) $_REQUEST["filter_date_to"] = $_REQUEST["filter_date_from"] = $_GET['date'];
//выводим даже отмененные заказы
$_REQUEST['show_all']='Y';
$APPLICATION->IncludeComponent(
    "bitrix:sale.personal.order.list",
    "order_for_dealer",
    Array(
        "ACTIVE_DATE_FORMAT" => "d.m.Y",
        "CACHE_GROUPS" => "Y",
        "CACHE_TIME" => "3600",
        "CACHE_TYPE" => "A",
        "COMPONENT_TEMPLATE" => ".default",
        "HISTORIC_STATUSES" => array(''),
        "ID" => $ID,
        "NAV_TEMPLATE" => "",
        "ORDERS_PER_PAGE" => "100",
        "PATH_TO_CANCEL" => "",
        "PATH_TO_COPY" => "",
        "PATH_TO_DETAIL" => "/personal/porder/detail/?ID=#ID#",
        "SAVE_IN_SESSION" => "Y",
        "SET_TITLE" => "N",
        //"arFilter"=>array('STATUS'=>$_GET['status']),
        "DEALER" => $USER->GetID(),
        "PATH_TO_BASKET" => "/personal/cart/",

    )
);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
