<? require_once($_SERVER["DOCUMENT_ROOT"].'/bitrix/modules/main/include/prolog_before.php');

//pref($arResult);

/*$arOrder = array(
  'SITE_ID' => SITE_ID,
  'USER_ID' => $GLOBALS["USER"]->GetID(),
  'ORDER_PRICE' => $arResult['ORDER_DATA']['ORDER_PRICE'],
  'ORDER_WEIGHT' => $arResult['ORDER_DATA']['ORDER_WEIGHT'],
  'BASKET_ITEMS' => $arResult['BASKET_ITEMS']
);

//pref($arOrder);

$arOptions = array(
  'COUNT_DISCOUNT_4_ALL_QUANTITY' => 'Y',
);

$arErrors = array();

CSaleDiscount::DoProcessOrder($arOrder, $arOptions, $arErrors);

//pref($arOrder);

if($USER->IsAdmin()){
	$arResult['BASKET_ITEMS'] = $arOrder['BASKET_ITEMS'];
}*/

/*
$item = end($arResult["ORDER_PROP"]["USER_PROFILES"]);
if($item['PERSON_TYPE_ID']){
	foreach ($arResult["PERSON_TYPE"] as $key => $value) {
		$arResult["PERSON_TYPE"][$key]['CHECKED'] = '';
		if($value['ID'] == $item['PERSON_TYPE_ID']) $arResult["PERSON_TYPE"][$key]['CHECKED']= 'Y';
	}
	
}*/


/*

$arOrder = array("DATE_UPDATE" => "DESC");
$dbUserProps = CSaleOrderUserProps::GetList(
  $arOrder,
  array("USER_ID" => $USER->GetID()),
  false,
  array("nTopCount" => 1)
);

$arResult["ORDER_PROPS"] = Array();
if($arUserProps = $dbUserProps->GetNext())
{
  $arResult["LAST_PROFILE_ID"] = $arUserProps["ID"];
}*/

?>


