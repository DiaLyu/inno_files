<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->RestartBuffer();
if (isset($_REQUEST["id"]) && intval($_REQUEST["id"]) > 0){
    $quantity = (isset($_REQUEST["quantity"]) && intval($_REQUEST["quantity"]) > 0) ? intval($_REQUEST["quantity"]) : 1;
    $productID = intval($_REQUEST["id"]);
    if (CModule::IncludeModule("sale") && CModule::IncludeModule("catalog") && CModule::IncludeModule('iblock')){
        $rsItems = CIBlockElement::GetList(array(), array('ID' => $productID), false, false, array("ID", "IBLOCK_ID", "PROPERTY_BONUS"));
        if ($arItem = $rsItems->Fetch()){
            var_dump(Add2BasketByProductID($arItem["ID"], $quantity, false));
        }
    }
}
die();