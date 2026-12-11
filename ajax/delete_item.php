<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->RestartBuffer();
if (isset($_REQUEST["id"]) && intval($_REQUEST["id"]) > 0){
    if (!CModule::IncludeModule("sale"))
    {
        ShowError(GetMessage("SALE_MODULE_NOT_INSTALL"));
        return;
    }

    CSaleBasket::Delete(intval($_REQUEST["id"]));
}
die();