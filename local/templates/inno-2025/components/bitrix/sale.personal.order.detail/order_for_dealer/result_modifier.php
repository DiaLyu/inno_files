<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();
CModule::IncludeModule("highloadblock");
use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;
use Bitrix\Main\Loader;
if(isUserByDistributor()) {
	$hlblock  = HL\HighloadBlockTable::getById(1)->fetch();
  $entity = HL\HighloadBlockTable::compileEntity($hlblock);
  $obj = $entity->getDataClass();

  $res = $obj::getList(array(
        "order" => ["ID"=>"ASC"],
		"select" => array("*"),
		"filter" => array('UF_ORDER_ID' => $arResult['ID'])
	));
  $arResult["BASKET"] = array();
  $orderPrice = $arResult['PRICE_DELIVERY'];
  while($row = $res->fetch()){
  	$arResult["BASKET"][$row['UF_ITEM_ID']]['ID'] = $row['UF_ITEM_ID'];
  	$arResult["BASKET"][$row['UF_ITEM_ID']]['DETAIL_PAGE_URL'] = $row['UF_ITEM_URL'];
  	$arResult["BASKET"][$row['UF_ITEM_ID']]['PRICE_FORMATED'] = round($row['UF_ITEM_PRICE'], 0).' руб.';
  	$arResult["BASKET"][$row['UF_ITEM_ID']]['QUANTITY'] = round($row['UF_QUANTITY'], 0);
  	$arResult["BASKET"][$row['UF_ITEM_ID']]['NAME'] = $row['UF_ITEM_NAME'];
  	if($row['UF_ITEM_PRICE'] < $row['UF_BASE_PRICE']) {
  		$discount = (($row['UF_BASE_PRICE'] - $row['UF_ITEM_PRICE'])/$row['UF_ITEM_PRICE'])*100;
  		$arResult["BASKET"][$row['UF_ITEM_ID']]['DISCOUNT_PRICE_PERCENT_FORMATED'] = round($discount, 0).'%';
  	}
  	$orderPrice += $row['UF_ITEM_PRICE']*$row['UF_QUANTITY'];
  }
	$arResult['PRICE_FORMATED'] = $orderPrice.' руб.';
  if($arResult['PERSON_TYPE_ID'] == 1) {
    $propID = 59;
  }
  elseif($arResult['PERSON_TYPE_ID'] == 2) {
    $propID = 58;
  }
  $arPartnerID = CSaleOrderPropsValue::GetList(array(), array('ORDER_ID' => $arResult['ID'], 'ORDER_PROPS_ID' => $propID))->fetch();
  $arPartner = CUser::GetByID($arPartnerID['VALUE'])->fetch();
  $arResult['USER'] = $arPartner;
}
if(isDistributor()) {
  if($arResult['PERSON_TYPE_ID'] == 1) {
    $propID = 59;
  }
  elseif($arResult['PERSON_TYPE_ID'] == 2) {
    $propID = 58;
  }
  $arPartnerID = CSaleOrderPropsValue::GetList(array(), array('ORDER_ID' => $arResult['ID'], 'ORDER_PROPS_ID' => $propID))->fetch();
  $arPartner = CUser::GetByID($arPartnerID['VALUE'])->fetch();
  $arResult['PARTNER'] = $arPartner['NAME'].' '.$arPartner['LAST_NAME'];
  foreach ($arResult['ORDER_PROPS'] as $arProp) {
    if($arProp['CODE'] == 'COMPANY') {
      $arResult['PARTNER'] .= ' ('.$arProp['VALUE'].')';
    }
  }
}
foreach ($arResult['BASKET'] as $item) {
    $arResult['REPEAT_ORDER'][$item['PRODUCT_ID']]['ID'] = $item['PRODUCT_ID'];
    $arResult['REPEAT_ORDER'][$item['PRODUCT_ID']]['QUANTITY'] = $item['QUANTITY'];
}
