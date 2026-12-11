<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
//Make all properties present in order
//to prevent html table corruption

foreach($arResult["ITEMS"] as $key => $arElement){
	$arResult["ITEMS"][$key]["SECTION_NAME"] = "";
	if($arElement["IBLOCK_SECTION_ID"]){
    $dbSections = CIBlockSection::GetByID($arElement["IBLOCK_SECTION_ID"]);
    if($arSection = $dbSections->Fetch())
    {
      $arResult["ITEMS"][$key]["SECTION_NAME"] = $arSection["NAME"];
    }
	}
	
	$arRes = array();
	foreach($arParams["PROPERTY_CODE"] as $pid){
		$arRes[$pid] = CIBlockFormatProperties::GetDisplayValue($arElement, $arElement["PROPERTIES"][$pid], "catalog_out");
	}
	$arResult["ITEMS"][$key]["DISPLAY_PROPERTIES"] = $arRes;
}
?>