<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();
$most_price_key = -1;
$arResult["ORDER_BONUS"] = 0;
foreach($arResult["BASKET"] as $key => &$arItem){
  $arItem["PRICE_FORMATED_SHORT"] = number_format($arItem["PRICE"], 2, '.', ' ');
  $arItem["PRICE_FULL"] = roundEx($arItem["PRICE"] + $arItem["DISCOUNT_PRICE"], SALE_VALUE_PRECISION);
  $arItem["PRICE_FULL_FORMATED_SHORT"] = number_format($arItem["PRICE_FULL"], 2, '.', ' ');
  $arItem["PRICE_TOTAL"] = roundEx($arItem["PRICE"] * $arItem["QUANTITY"], SALE_VALUE_PRECISION);
  $arItem["PRICE_TOTAL_FORMATED_SHORT"] = number_format($arItem["PRICE_TOTAL"], 2, '.', ' ');
  if($most_price_key == -1){
    $most_price_key = $key;
  }
  if($arResult["BASKET"][$most_price_key]["PRICE"] < $arItem["PRICE"]){
    $most_price_key = $key;
  }
  $arItem["BONUS"] = 0;
  foreach($arItem["PROPS"] as $arProp){
    if($arProp["CODE"] == "BONUS"){
      $arItem["BONUS"] = intval($arProp["VALUE"]);
    }
  }
  $arResult["ORDER_BONUS"] += $arItem["BONUS"]*$arItem["QUANTITY"];
}
if($most_price_key != -1){
  $arResult["BASKET"][$most_price_key]["DELIVERY_PRICE"] = $arResult["PRICE_DELIVERY"];
  $arResult["BASKET"][$most_price_key]["DELIVERY_PRICE_FORMATED"] = $arResult["PRICE_DELIVERY_FORMATED"];
  $arResult["BASKET"][$most_price_key]["DELIVERY_PRICE_FORMATED_SHORT"] = number_format($arResult["BASKET"][$most_price_key]["DELIVERY_PRICE"], 2, '.', ' ');
  $arResult["BASKET"][$most_price_key]["PRICE_TOTAL_WITH_DELIVERY"] = $arResult["BASKET"][$most_price_key]["DELIVERY_PRICE"] + $arResult["BASKET"][$most_price_key]["PRICE_TOTAL"];
  $arResult["BASKET"][$most_price_key]["PRICE_TOTAL_WITH_DELIVERY_FORMATED"] = SaleFormatCurrency($arResult["BASKET"][$most_price_key]["PRICE_TOTAL_WITH_DELIVERY"], $arResult["CURRENCY"]);
  $arResult["BASKET"][$most_price_key]["PRICE_TOTAL_WITH_DELIVERY_FORMATED_SHORT"] = number_format($arResult["BASKET"][$most_price_key]["PRICE_TOTAL_WITH_DELIVERY"], 2, '.', ' ');
  $arResult["BASKET"][$most_price_key]["PRICE_WITH_DELIVERY"] = roundEx($arResult["BASKET"][$most_price_key]["PRICE"] + $arResult["PRICE_DELIVERY"]/$arResult["BASKET"][$most_price_key]["QUANTITY"], SALE_VALUE_PRECISION);
}
$vat_list = reset($arResult["TAX_LIST"]);
$vat_value = $vat_list["VALUE"];
$arResult["PRICE_DELIVERY_VAT"] = $arResult["PRICE_DELIVERY"] * $vat_value / (100 + $vat_value);
$arResult["TAX_VALUE"] += $arResult["PRICE_DELIVERY_VAT"];
$arResult["TAX_VALUE_FORMATED"] = SaleFormatCurrency($arResult["TAX_VALUE"], $arResult["CURRENCY"]);
$arResult["ORDER_VOLUME"] = 0;
foreach($arResult["ORDER_PROPS"] as $arProp){
  if($arProp["ORDER_PROPS_ID"] == 26){
    $arResult["ORDER_VOLUME"] = $arProp["VALUE"];
    break;
  }
}
?>
