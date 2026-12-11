<?
define("NEED_AUTH", true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Настройки пользователя");

if(MOBILE_APPLICATION):
	$APPLICATION->IncludeComponent(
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
			"DONT_SHOW_PASSWORD" => "Y",
		)
	);
else:
	$APPLICATION->IncludeComponent(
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
			"AJAX_OPTION_HISTORY" => "N"
		)
	);
endif;
?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>