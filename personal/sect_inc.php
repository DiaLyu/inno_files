<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?if($USER->isAuthorized()){?>
<div class="left-sidebar">
	<?$APPLICATION->IncludeComponent(
		"bitrix:menu",
		"left_menu",
		Array(
			"ROOT_MENU_TYPE" => "personal",
			"MAX_LEVEL" => "1",
			"CHILD_MENU_TYPE" => "personal",
			"USE_EXT" => "Y",
			"DELAY" => "N",
			"ALLOW_MULTI_SELECT" => "N",
			"MENU_CACHE_TYPE" => "N",
			"MENU_CACHE_TIME" => "3600",
			"MENU_CACHE_USE_GROUPS" => "Y",
			"MENU_CACHE_GET_VARS" => array(),
			"TITLE" => "Личный кабинет",
	    "TITLE_LINK" => "/personal/",
		)
	);?>
</div>
<?}?>