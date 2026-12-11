<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->RestartBuffer();
if (CModule::IncludeModule("sale") && CModule::IncludeModule("catalog") && CModule::IncludeModule('iblock')){
if (isset($_REQUEST["id"]) && intval($_REQUEST['id']) > 0 &&
    isset($_REQUEST["quantity"]) && intval($_REQUEST['quantity']) > 0){
    $arFields = array(
        "QUANTITY" => $_REQUEST["quantity"]
    );
    CSaleBasket::Update($_REQUEST["id"], $arFields);
    }
}
die();