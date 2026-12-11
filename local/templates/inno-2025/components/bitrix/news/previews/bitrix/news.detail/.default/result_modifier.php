<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
if($arParams['ADD_SECTIONS_CHAIN'] && !empty($arResult['NAME'])){
    $arResult['SECTION']['PATH'][] = array(
        'NAME' => $arResult['NAME'],
        'PATH' => ''
    );
}
if(count($arResult["DISPLAY_PROPERTIES"]["OTHER_IMAGES"]["VALUE"]) == 1){
  $arResult["DISPLAY_PROPERTIES"]["OTHER_IMAGES"]["FILE_VALUE"] = array($arResult["DISPLAY_PROPERTIES"]["OTHER_IMAGES"]["FILE_VALUE"]);
}
?>