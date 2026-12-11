<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?$APPLICATION->SetPageProperty("container_class", "full-width");?>
<?$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");?>
<?$APPLICATION->SetPageProperty("title", GetMessage("PAGE_TITLE"));?>
<?$APPLICATION->AddChainItem(GetMessage("PAGE_TITLE"), "");?>


<?//if($_SERVER["REMOTE_ADDR"] == '5.228.247.183') $tmp = 'dev'; else $tmp = '.default';?>

<?$APPLICATION->IncludeComponent("bitrix:main.register", $tmp, array(
	"SHOW_FIELDS" => array(
		"NAME", "SECOND_NAME", "LAST_NAME", "PERSONAL_PHONE",
		"PERSONAL_CITY", "PERSONAL_STREET", "WORK_COMPANY",
		"WORK_STREET", "WORK_CITY", "WORK_PHONE", "WORK_PROFILE",
		"WORK_LOGO", "UF_SPECIALIZATION", "UF_INN",
		"UF_LEGAL_NAME", "UF_KPP", "UF_BIK", "UF_RS_NUM",
		"UF_BANK", "UF_OGRN", "UF_JUR_TYPE", "UF_FILES"
	),
	"REQUIRED_FIELDS" => array(
		"NAME", "SECOND_NAME", "LAST_NAME",
		"UF_INN",
	),
	"AUTH" => "Y",
	"USE_BACKURL" => "Y",
	"SUCCESS_PAGE" => "/auth/",
	"SET_TITLE" => "Y",
	"USER_PROPERTY" => array(
    "UF_SPECIALIZATION", "UF_INN", "UF_LEGAL_NAME",
    "UF_KPP", "UF_BIK", "UF_RS_NUM", "UF_BANK",
    "UF_OGRN", "UF_JUR_TYPE", "UF_FILES"
  ),
	"USE_CAPTCHA" => "Y",
	"FILE_LINK" => "/upload/docs/document.docx"
	),
	false
);?>