<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
CModule::IncludeModule("iblock");
CModule::IncludeModule("highloadblock");
use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;
use Bitrix\Main\Loader;
$IBLOCK_REL_ID = 6;

foreach($arResult["ORDERS"] as $key => &$item){
  if(isUserByDistributor()) {
    $hlblock  = HL\HighloadBlockTable::getById(1)->fetch();
    $entity = HL\HighloadBlockTable::compileEntity($hlblock);
    $obj = $entity->getDataClass();
    $res = $obj::getList(array(
      "select" => array("*"),
      "filter" => array('UF_ORDER_ID' => $item['ORDER']['ID'])
    ));
    $continue = false;
    $orderPrice = $item['ORDER']['PRICE_DELIVERY'];
    $count = $res->getSelectedRowsCount();
    if($count == 0) {
      unset($arResult["ORDERS"][$key]);
      /*$item['NOT_SHOW'] = true;
      continue;*/
    }
    while($row = $res->fetch()) {
      $orderPrice += $row['UF_ITEM_PRICE']*$row['UF_QUANTITY']; 
      $item['ORDER']['PRICE'] = $orderPrice;
    }
  }
  if(isDistributor()) {
    if($item['ORDER']['PERSON_TYPE_ID'] == 1) {
      $propID = 59;
    }
    elseif($item['ORDER']['PERSON_TYPE_ID'] == 2) {
      $propID = 58;
    }
    $isPartnerOrder = CSaleOrderPropsValue::GetList(array(), array('ORDER_ID' => $item['ORDER']['ID'], 'ORDER_PROPS_ID' => $propID))->fetch();
    if($isPartnerOrder) {
      $item['ORDER']['IS_PARTNER'] = 'Y';
    }
  }
  $item["ORDER"]["FORMATED_PRICE_NEW"] = number_format($item["ORDER"]["PRICE"], 2, '.', ' ');
	
  $arFilter = array(
    "IBLOCK_ID" => $IBLOCK_REL_ID,
    "PROPERTY_ORDER_ID" => $item["ORDER"]["ID"]
  );
  $arFields = array(
    "IBLOCK_ID",
    "ID",
    "NAME",
    "CODE",
    "IBLOCK_SECTION_ID",
    "DETAIL_PAGE_URL",
    "CREATED_BY",
    "PROPERTY_BLOG_POST_ID",
    "PROPERTY_BLOG_COMMENTS_CNT",
    "PROPERTY_FORUM_TOPIC_ID",
    "PROPERTY_FORUM_MESSAGE_CNT",
  );
  $res2 = CIBlockElement::GetList(array(), $arFilter, false, false, $arFields);
  $founded_relation = $res2->Fetch();
  if($founded_relation){
    /*if($founded_relation["PROPERTY_BLOG_COMMENTS_CNT_VALUE"] == ""){
      $founded_relation["PROPERTY_BLOG_COMMENTS_CNT_VALUE"] = 0;
    }
    $item["COMMENTS"] = array("URL" => 'comments/?ID='.$founded_relation["ID"],
                               "COUNT" => $founded_relation["PROPERTY_BLOG_COMMENTS_CNT_VALUE"]);*/
    if($founded_relation["PROPERTY_FORUM_MESSAGE_CNT_VALUE"] == ""){
      $founded_relation["PROPERTY_FORUM_MESSAGE_CNT_VALUE"] = 0;
    }
    $item["COMMENTS"] = array("URL" => 'comments/?ID='.$founded_relation["ID"],
                               "COUNT" => $founded_relation["PROPERTY_FORUM_MESSAGE_CNT_VALUE"]);
  }
  $item["ORDER"]["BILL_URL"] = 'bill/?ORDER_ID='.$item["ORDER"]["ID"] . '&pdf';
}
?>