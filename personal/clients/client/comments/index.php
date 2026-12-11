<?
define("NEED_AUTH", true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");-
$APPLICATION->SetTitle("Комментарии");
?> <?$APPLICATION->IncludeComponent(
	"bitrix:forum.topic.reviews",
	"manager_comments",
	Array(
		"SHOW_LINK_TO_FORUM" => "N",
		"FILES_COUNT" => "2",
		"AJAX_POST" => "N",
		"FORUM_ID" => "2",
		"IBLOCK_TYPE" => "services",
		"IBLOCK_ID" => "6",
		"ELEMENT_ID" => $_REQUEST["ID"],
		"POST_FIRST_MESSAGE" => "Y",
		"POST_FIRST_MESSAGE_TEMPLATE" => "#IMAGE#
[url=#LINK#]#TITLE#[/url]
#BODY#",
		"URL_TEMPLATES_READ" => "",
		"URL_TEMPLATES_DETAIL" => "",
		"URL_TEMPLATES_PROFILE_VIEW" => "",
		"MESSAGES_PER_PAGE" => "10",
		"PAGE_NAVIGATION_TEMPLATE" => "",
		"DATE_TIME_FORMAT" => "d.m.Y H:i:s",
		"PATH_TO_SMILE" => "/bitrix/images/forum/smile/",
		"EDITOR_CODE_DEFAULT" => "N",
		"SHOW_AVATAR" => "N",
		"SHOW_RATING" => "N",
		"SHOW_MINIMIZED" => "Y",
		"USE_CAPTCHA" => "N",
		"PREORDER" => "Y",
		"CACHE_TYPE" => "N",
		"CACHE_TIME" => "0"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>