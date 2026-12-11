<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (!array_key_exists('SHOW_PARENT_NAME', $arParams))
	$arParams['SHOW_PARENT_NAME'] = 'Y';
if ('N' != $arParams['SHOW_PARENT_NAME'])
	$arParams['SHOW_PARENT_NAME'] = 'Y';

if (isset($arResult["SECTION"]) && count($arResult["SECTION"])){
	if (isset($arResult["SECTION"]["PICTURE"]) && intval($arResult["SECTION"]["PICTURE"]) > 0){
		//$arResult["SECTION"]["PICTURE"] = CFile::GetFileArray($arResult["SECTION"]["PICTURE"]);
		$arResult["SECTION"]["PICTURE"] = CFile::ResizeImageGet($arResult["SECTION"]["PICTURE"], array('width'=>135, 'height'=>135), BX_RESIZE_IMAGE_PROPORTIONAL, true);
	}
	$currentSectionList = CIBlockSection::GetList(array('SORT'=>'ASC'), array("IBLOCK_ID" => $arResult["SECTION"]["IBLOCK_ID"],"ID" => $arResult["SECTION"]["ID"]), false, array("ID", "UF_DESC", "UF_TILE", "UF_TITLE", "UF_ADDITIONAL_TEXT"));
	if($currentSection = $currentSectionList->Fetch()){
    $arResult["SECTION"]["UF_DESC"] = $currentSection["UF_DESC"];
    $arResult["SECTION"]["UF_TITLE"] = $currentSection["UF_TITLE"];
    $arResult["SECTION"]["UF_TILE"] = $currentSection["UF_TILE"];
    $arResult["SECTION"]["UF_ADDITIONAL_TEXT"] = $currentSection["UF_ADDITIONAL_TEXT"];
	}
}
foreach ($arResult['SECTIONS'] as $key => &$arSection){
	if (isset($arSection["DETAIL_PICTURE"]) && intval($arSection["DETAIL_PICTURE"]) > 0){
		$arSection["DETAIL_PICTURE"] = CFile::GetFileArray($arSection["DETAIL_PICTURE"]);
	}

	if (isset($arSection["PICTURE"]) && is_array($arSection["PICTURE"])){
		$arSection["PICTURE"] = CFile::ResizeImageGet($arSection["PICTURE"]["ID"], array('width'=>275, 'height'=>200), BX_RESIZE_IMAGE_PROPORTIONAL, true);
		//$arSection["PICTURE"] = CFile::GetFileArray($arSection["PICTURE"]);
	}

	$subsectionsRes = CIBlockSection::GetList(array('SORT'=>'ASC'), array("SECTION_ID" => $arSection["ID"],'ACTIVE'=>'Y'), false, array("ID", "NAME", "SECTION_PAGE_URL"));
	$arSection["SUBSECTIONS"] = array();
	while($sect = $subsectionsRes->GetNext()){
		$arSection["SUBSECTIONS"][] = $sect;
	}
    /*
	$subitemsRes = CIBlockElement::GetList(array(), array("SECTION_ID" => $arSection["ID"],'ACTIVE'=>'Y'), false, array("nTopCount"=>30), array("ID", "NAME", "DETAIL_PAGE_URL", "XML_ID"));
	$arSection["SUBITEMS"] = array();
	while($it = $subitemsRes->GetNext()){
		$arSection["SUBITEMS"][] = $it;
	}
*/
}

$arResult["USE_SEСTIONS"] = "Y";
if (0 < $arResult['SECTIONS_COUNT'] ){

} else {
	global $catalogElementSelect;
	$catalogElementSelect = array(
					"ID",
					"IBLOCK_ID",
					"CODE",
					"XML_ID",
					"NAME",
					"ACTIVE",
					"SORT",
					"TAGS",
					"IBLOCK_SECTION_ID",
					"DETAIL_PAGE_URL",
					"LIST_PAGE_URL",
					"PREVIEW_PICTURE",
					"DETAIL_PICTURE",
					"PROPERTY_DESIGNATION",
					"PROPERTY_ASSEMBLY_QUANTITY",
					"PROPERTY_WEIGHT",
					"PROPERTY_QUANTITY",
					"PROPERTY_SCHEME",
					"PROPERTY_USER_OFFER",
					"PROPERTY_USER_DISCOUNT",
					"PROPERTY_BONUS",
				);
	global $arResultPrices;
	$arResultPrices = CIBlockPriceTools::GetCatalogPrices($data["IBLOCK_ID"], array("BASE", "DISCOUNT"));
	foreach($arResultPrices as &$value){
		if (!$value['CAN_VIEW'] && !$value['CAN_BUY'])
			continue;
		$catalogElementSelect[] = $value["SELECT"];
	}

	$arBasketItems = array();
  $dbBasketItems = CSaleBasket::GetList(
          array("ID" => "ASC"),
          array(
                  "FUSER_ID" => CSaleBasket::GetBasketUserID(),
                  "LID" => SITE_ID,
                  "ORDER_ID" => "NULL"
          ),
          false,
          false,
          array("ID", "PRODUCT_ID")
  );
  while($arItem = $dbBasketItems->Fetch()){
      $arBasketItemIDs[] = $arItem["PRODUCT_ID"];
  }

	$arResult["USE_SEСTIONS"] = "N";
	$arResult["ITEMS"] = array();
	$itemsRes = CIBlockElement::GetList(array("SORT" => "ASC"), array("IBLOCK_ID" => $arResult["SECTION"]["IBLOCK_ID"],
													   "SECTION_ID" => $arResult["SECTION"]["ID"],'ACTIVE'=>'Y'), false, false, $catalogElementSelect);

	while($data = $itemsRes->GetNext()){
		$data["LEVEL"] = 0;
		$data["PRICES"] = CIBlockPriceTools::GetItemPrices($arResult["SECTION"]["IBLOCK_ID"], $arResultPrices, $data, $arParams['PRICE_VAT_INCLUDE'], array());
		$data["PREVIEW_PICTURE"] = array();
		if($data["DETAIL_PICTURE"]){
      $thumb = CFile::ResizeImageGet($data["DETAIL_PICTURE"], array('width'=>100, 'height'=>100), BX_RESIZE_IMAGE_EXACT, true);
      $data["PREVIEW_PICTURE"] = array("SRC" => $thumb["src"]);
      $data["DETAIL_PICTURE"] = CFile::GetFileArray($data["DETAIL_PICTURE"]);
		}
		$arResult["ITEMS"][] = $data;
	}
	foreach($arResult["ITEMS"] as &$item){
    $item["ACTUAL_PRICE"] = intval($item["CATALOG_PRICE_2"]) > 0 ? $item["CATALOG_PRICE_2"] : $item["PRICES"]["BASE"]["DISCOUNT_VALUE"];
    $item["ACTUAL_PRICE_FORMATED"] = number_format($item["ACTUAL_PRICE"], 2, '.', ' ');
    $item["IN_BASKET"] = false;
    if(in_array($item["ID"], $arBasketItemIDs)){
      $item["IN_BASKET"] = true;
    }
	}
}

if($arParams['EXCLUDED_ID']){
    foreach($arResult['SECTIONS'] as $k=>$v){
        if(in_array($v['ID'],$arParams['EXCLUDED_ID'])){
            unset($arResult['SECTIONS'][$k]);
        }
    }
}

$rootLevel = $arParams["DEPTH_LEVEL"] + 1;
$childLevel = $rootLevel + 1;
$arSections = array();

foreach( $arResult["SECTIONS"] as $arItem ) {
    if( $arItem["DEPTH_LEVEL"] == $rootLevel ) {
        $arSections[$arItem["ID"]] = $arItem;
    } elseif( $arItem["DEPTH_LEVEL"] == $childLevel ) {
        $arSections[$arItem["IBLOCK_SECTION_ID"]]["SECTIONS"][$arItem["ID"]] = $arItem;
    }
}

$arResult["SECTIONS"] = $arSections;
