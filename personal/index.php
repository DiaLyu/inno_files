<?
define("NEED_AUTH", true);
$FLAG_APP_CUSTOM_PAGE_HEADER = 1;
$FLAG_APP_CUSTOM_PAGE_AUTHORIZE = 1;
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "Личный кабинет");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "show");
$APPLICATION->SetTitle("Личный кабинет");

?>
<?
global $USER;
if(!MOBILE_APPLICATION) {
    $APPLICATION->IncludeComponent(
        "bitrix:main.include",
        "",
        Array(
            "AREA_FILE_SHOW" => "file",
            "PATH" => SITE_DIR . "includes/personal_client_index.php",
            "EDIT_TEMPLATE" => ""
        )
    );

    ?><br/><h3>ПДН и безопасность</h3>
    <div class="d--policy d--privacy d--privacy-row">
        <p>Обработка персональных данных — по <a href="/legal/inno_privacy_policy.pdf" target="_blank">Политике конфиденциальности</a></p>
    </div><?php
}else{
    require_once($_SERVER['DOCUMENT_ROOT']."/app/profile/main/index.php");

}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
