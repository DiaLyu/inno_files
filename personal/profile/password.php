<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");



?>
<?	$APPLICATION->IncludeComponent(
    "bitrix:main.profile",
    ".default",
    Array(
        "SET_TITLE" => "N",
        "AJAX_MODE" => "N",
        "USER_PROPERTY" => array("UF_SPECIALIZATION", "UF_INN", "UF_LEGAL_NAME", "UF_KPP", "UF_BIK", "UF_RS_NUM", "UF_BANK", "UF_OGRN", "UF_JUR_TYPE", "UF_FILES"),
        "SEND_INFO" => "N",
        "CHECK_RIGHTS" => "Y",
        "AJAX_OPTION_JUMP" => "N",
        "AJAX_OPTION_STYLE" => "Y",
        "AJAX_OPTION_HISTORY" => "N",
        "DONT_SHOW_PERSONAL" => "Y",

    )
);?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>