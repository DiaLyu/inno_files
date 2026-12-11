<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
global $lastModified;
$sectionId = (int)$arResult["VARIABLES"]["SECTION_ID"];
$sectionCode = $arResult["VARIABLES"]["SECTION_CODE"];?>

<div class=" row catalog">
	<div class="col-md-3 catalog__main-col">
		<?require_once($_SERVER['DOCUMENT_ROOT']."/includes/func/leftMenu.php");?>
	</div>

<?//if(CUser::IsAdmin()) $tmp = "dev"; ?>

<?
if ($sectionId <= 0){
	$dir = explode('/', $APPLICATION->GetCurDir());
	$code = false;
	if (isset($dir[2]) && strlen($dir[2])){
		$code = $dir[2];
	}
	if ($code){
    $element = CIBlockElement::GetList(array("SORT"=>"ASC"), array("IBLOCK_ID" => 4, "CODE" => $code,'ACTIVE'=>'Y','SECTION_GLOBAL_ACTIVE'=>'Y'))->GetNext();
    if ($element){
      CHTTP::SetStatus("200 OK");
      $ElementID = $APPLICATION->IncludeComponent(
        "bitrix:catalog.element",
        "",
        array(
          "IBLOCK_TYPE" => $element["IBLOCK_TYPE"],
          "IBLOCK_ID" => $element["IBLOCK_ID"],
          "PROPERTY_CODE" => $arParams["DETAIL_PROPERTY_CODE"],
          "META_KEYWORDS" => $arParams["DETAIL_META_KEYWORDS"],
          "META_DESCRIPTION" => $arParams["DETAIL_META_DESCRIPTION"],
          "BROWSER_TITLE" => $arParams["DETAIL_BROWSER_TITLE"],
          "BASKET_URL" => $arParams["BASKET_URL"],
          "ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
          "PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
          "SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
          "PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
          "PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
          "CACHE_TYPE" => $arParams["CACHE_TYPE"],
          "CACHE_TIME" => $arParams["CACHE_TIME"],
          "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
          "SET_TITLE" => $arParams["SET_TITLE"],
          "SET_STATUS_404" => $arParams["SET_STATUS_404"],
          "PRICE_CODE" => $arParams["PRICE_CODE"],
          "USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
          "SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
          "PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
          "PRICE_VAT_SHOW_VALUE" => $arParams["PRICE_VAT_SHOW_VALUE"],
          "USE_PRODUCT_QUANTITY" => $arParams['USE_PRODUCT_QUANTITY'],
          "PRODUCT_PROPERTIES" => $arParams["PRODUCT_PROPERTIES"],
          "LINK_IBLOCK_TYPE" => $arParams["LINK_IBLOCK_TYPE"],
          "LINK_IBLOCK_ID" => $arParams["LINK_IBLOCK_ID"],
          "LINK_PROPERTY_SID" => $arParams["LINK_PROPERTY_SID"],
          "LINK_ELEMENTS_URL" => $arParams["LINK_ELEMENTS_URL"],

          "OFFERS_CART_PROPERTIES" => $arParams["OFFERS_CART_PROPERTIES"],
          "OFFERS_FIELD_CODE" => $arParams["DETAIL_OFFERS_FIELD_CODE"],
          "OFFERS_PROPERTY_CODE" => $arParams["DETAIL_OFFERS_PROPERTY_CODE"],
          "OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
          "OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
          "OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
          "OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],

          "ELEMENT_ID" => $element["ID"],
          "ELEMENT_CODE" => $element["CODE"],
          "SECTION_ID" => 0,
          "SECTION_CODE" => "",
          "SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
          "DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["element"],
          'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
          'CURRENCY_ID' => $arParams['CURRENCY_ID'],
          'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
          'USE_ELEMENT_COUNTER' => $arParams['USE_ELEMENT_COUNTER'],

          'LABEL_PROP' => $arParams['LABEL_PROP'],
          'OFFER_ADD_PICT_PROP' => $arParams['OFFER_ADD_PICT_PROP'],
          'OFFER_TREE_PROPS' => $arParams['OFFER_TREE_PROPS'],
          'PRODUCT_SUBSCRIPTION' => $arParams['PRODUCT_SUBSCRIPTION'],
          'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'],
          'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'],
          'SHOW_MAX_QUANTITY' => $arParams['DETAIL_SHOW_MAX_QUANTITY'],
          'MESS_BTN_BUY' => $arParams['MESS_BTN_BUY'],
          'MESS_BTN_ADD_TO_BASKET' => $arParams['MESS_BTN_ADD_TO_BASKET'],
          'MESS_BTN_SUBSCRIBE' => $arParams['MESS_BTN_SUBSCRIBE'],
          'MESS_BTN_COMPARE' => $arParams['MESS_BTN_COMPARE'],
          'MESS_NOT_AVAILABLE' => $arParams['MESS_NOT_AVAILABLE'],
          'USE_VOTE_RATING' => $arParams['DETAIL_USE_VOTE_RATING'],
          'VOTE_DISPLAY_AS_RATING' => (isset($arParams['DETAIL_VOTE_DISPLAY_AS_RATING']) ? $arParams['DETAIL_VOTE_DISPLAY_AS_RATING'] : ''),
          'USE_COMMENTS' => $arParams['DETAIL_USE_COMMENTS'],
          'BLOG_USE' => (isset($arParams['DETAIL_BLOG_USE']) ? $arParams['DETAIL_BLOG_USE'] : ''),
          'VK_USE' => (isset($arParams['DETAIL_VK_USE']) ? $arParams['DETAIL_VK_USE'] : ''),
          'VK_API_ID' => (isset($arParams['DETAIL_VK_API_ID']) ? $arParams['DETAIL_VK_API_ID'] : 'API_ID'),
          'FB_USE' => (isset($arParams['DETAIL_FB_USE']) ? $arParams['DETAIL_FB_USE'] : ''),
          'FB_APP_ID' => (isset($arParams['DETAIL_FB_APP_ID']) ? $arParams['DETAIL_FB_APP_ID'] : ''),
          'BRAND_USE' => $arParams['DETAIL_BRAND_USE'],
          'BRAND_PROP_CODE' => $arParams['DETAIL_BRAND_PROP_CODE']
        ),
        $component
      );

      if(isset($GLOBALS["LAST_CHAIN_ITEM"])){
        $APPLICATION->AddChainItem($GLOBALS["LAST_CHAIN_ITEM"]);
      }
    }
	}
} else {?>
	<?$rsSections = CIBlockSection::GetList(
		["SORT" => "ASC"],
		[
			"IBLOCK_ID" => $arParams["IBLOCK_ID"],
			"ACTIVE" => "Y",
			"GLOBAL_ACTIVE" => "Y",
			[
				"LOGIC" => "OR",
				["ID" => $sectionId],           // сам раздел
				["SECTION_ID" => $sectionId]    // его подразделы
			]
		],
		false,
		["ID", "NAME", "SECTION_PAGE_URL", "TIMESTAMP_X", "DATE_CREATE", "IBLOCK_SECTION_ID"]
	);

	$arSection = null;          // текущий раздел
	$arSubsections = [];        // подразделы нужны???

	while ($arItem = $rsSections->GetNext()) {
		if ((int)$arItem["ID"] === $sectionId) {
			$sect = $arItem;               
		} else {
			$arSubsections[] = $arItem;         
		}
	}

	if (!$sect) {
		\CHTTP::SetStatus("404 Not Found");
		@define("ERROR_404", "Y");
		$APPLICATION->RestartBuffer();
		require $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/header.php';
		require $_SERVER['DOCUMENT_ROOT'] . '/404.php';
		require $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/footer.php';
		die();
	}

  // если есть хотя бы один элемент в категории - выводим товары
  // $subsectionsRes = CIBlockSection::GetList(array(), array("SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],'ACTIVE'=>'Y'), false, array("ID", "NAME", "SECTION_PAGE_URL", "TIMESTAMP_X", "DATE_CREATE"));
  $subsectionsItem = CIBlockElement::GetList(array(), array("SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],'ACTIVE'=>'Y'), false, array("ID", "NAME", "SECTION_PAGE_URL"))->GetNext();

  // $sect = $subsectionsRes->GetNext();

  $thisDate = $sect["TIMESTAMP_X"] ? $sect["TIMESTAMP_X"] : $sect["DATE_CREATE"];
 
  if ($thisDate){
      $lastModified = MakeTimeStamp($thisDate);
  }

  if(empty($subsectionsItem) && $sect)
  {
    $APPLICATION->IncludeComponent(
      "bitrix:catalog.section.list",
      "top",
      array(
        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
        "CACHE_TYPE" => $arParams["CACHE_TYPE"],
        "CACHE_TIME" => $arParams["CACHE_TIME"],
        "SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
        "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
        "COUNT_ELEMENTS" => $arParams["SECTION_COUNT_ELEMENTS"],
        "SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
        "VIEW_MODE" => $arParams["SECTIONS_VIEW_MODE"],
        "SHOW_PARENT_NAME" => $arParams["SECTIONS_SHOW_PARENT_NAME"],
        'ADD_SECTIONS_CHAIN'=>'N',
        "TOP_DEPTH" => 1,
        "SET_TITLE" => 'Y',
        "ADD_SECTIONS_CHAIN" => "Y",
      ),
      $component
    );
	echo '</div>';
  }
  else
  {
    $section = CIBlockSection::GetList(array(), array("ID" => $arResult["VARIABLES"]["SECTION_ID"],'ACTIVE'=>'Y'), false, array("ID", "NAME", "TIMESTAMP_X", "DATE_CREATE"));
    $sect = $section->GetNext();

    $thisDate = $sect["TIMESTAMP_X"] ? $sect["TIMESTAMP_X"] : $sect["DATE_CREATE"];
  
    if ($thisDate){
        $lastModified = MakeTimeStamp($thisDate);
    }
    $APPLICATION->IncludeComponent(
  		"bitrix:catalog.section.list",
  		"",
  		array(
  			"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
  			"IBLOCK_ID" => $arParams["IBLOCK_ID"],
        "ACTIVE" => 'Y',
  			"SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
  			"SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
  			"CACHE_TYPE" => $arParams["CACHE_TYPE"],
  			"CACHE_TIME" => $arParams["CACHE_TIME"],
  			"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
  			"COUNT_ELEMENTS" => $arParams["SECTION_COUNT_ELEMENTS"],
  			"TOP_DEPTH" => $arParams["SECTION_TOP_DEPTH"],
  			"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
  			"VIEW_MODE" => $arParams["SECTIONS_VIEW_MODE"],
  			"SHOW_PARENT_NAME" => $arParams["SECTIONS_SHOW_PARENT_NAME"],
  			"PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
        "SET_TITLE" => 'Y',
        "ADD_SECTIONS_CHAIN" => "Y",
  		),
  		$component
  	);
  }?>
<?}?>

</div>
