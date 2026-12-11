<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>



    <?foreach($arResult["ITEMS"] as $item){
    if($item['IBLOCK_SECTION_ID'] || $item["IBLOCK_ID"] == 36)
    {

        if($item["IBLOCK_ID"] == 36){
          $tmp = CIBlockElement::GetProperty($item["IBLOCK_ID"], $item["ID"], array("sort" => "asc"), Array("CODE"=>"CML2_LINK"))->Fetch();
          $item['IBLOCK_ID'] = 4;
          $item['ID'] = $tmp['VALUE'];

          $tmp = CIBlockElement::GetByID($item['ID'])->GetNext();
          if(empty($tmp['IBLOCK_SECTION_ID'])) continue;
        }

        $result[$item['ID']] = array('ID'=>$item['ID'],'IBLOCK_ID'=>$item['IBLOCK_ID']);
      }
    }

    foreach ($result as $key => $item) {
      $APPLICATION->IncludeComponent(
        "bitrix:catalog.element",
        $tmp,
        array(
          "IBLOCK_TYPE" => $item["IBLOCK_TYPE"],
          "IBLOCK_ID" => $item["IBLOCK_ID"],
          "PROPERTY_CODE" => $arParams["DETAIL_PROPERTY_CODE"],
         // "META_KEYWORDS" => $arParams["DETAIL_META_KEYWORDS"],
         // "META_DESCRIPTION" => $arParams["DETAIL_META_DESCRIPTION"],
         // "BROWSER_TITLE" => $arParams["DETAIL_BROWSER_TITLE"],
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
          'ADD_SECTIONS_CHAIN'=>'N',
         
          "PRODUCT_PROPERTIES" => $arParams["PRODUCT_PROPERTIES"],
          "LINK_IBLOCK_TYPE" => $arParams["LINK_IBLOCK_TYPE"],
          "LINK_IBLOCK_ID" => $arParams["LINK_IBLOCK_ID"],
          "LINK_PROPERTY_SID" => $arParams["LINK_PROPERTY_SID"],
          "LINK_ELEMENTS_URL" => $arParams["LINK_ELEMENTS_URL"],
          "OFFERS_FIELD_CODE" => array('NAME','CODE'),
          "PRICE_CODE" => array(
            0 => "usd",
          ),
          "USE_PRICE_COUNT" => "N",
          "SHOW_PRICE_COUNT" => "1",
          "PRICE_VAT_INCLUDE" => "Y",
          "PRICE_VAT_SHOW_VALUE" => "N",
          "PRODUCT_PROPERTIES" => array(
          ),
          "CONVERT_CURRENCY" => "Y",
          "CURRENCY_ID" => "RUB",


          "ELEMENT_ID" => $item["ID"],
         /* "ELEMENT_CODE" => $item["CODE"],
          "SECTION_ID" => $item["SECTION_ID"],
          "SECTION_CODE" => $item["SECTION_CODE"],*/
          //"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
          //"DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["element"],

        ),
        $component
      );
    }
       
    ?>

        <?/*
<div class="sr-catalog">
   

    <div class="sr-catalog-wrapper">
        <?foreach($arResult["ITEMS"] as $item){?>
        <div class="sr-catalog-item">
            <div class="col-1">
              <?if($item["PREVIEW_PICTURE"]){?>
              <a href="<?=$item["DETAIL_PAGE_URL"]?>" class="srimg"><img src="<?=$item["PREVIEW_PICTURE"]["SRC"]?>" style="max-width: 100px; max-height: 100px;" alt="<?=$item["NAME"]?>"/></a>
              <?}?>
              <a href="<?=$item["DETAIL_PAGE_URL"]?>"><?if($item["SECTION_NAME"]){?><?=$item["SECTION_NAME"]?> / <?}?><?=$item["NAME"]?></a>
              <?if($item["PROPERTIES"]["USER_DISCOUNT"]["VALUE"] == "Y"){?>
              <span class="action"><?=GetMessage("CATALOG_DISCOUNT")?></span>
              <?}?>
              <?if($item["PROPERTIES"]["USER_OFFER"]["VALUE"] == "Y"){?>
              <span class="action"><?=GetMessage("CATALOG_OFFER")?></span>
              <?}?>
              <div class="desc"><?=$item["PREVIEW_TEXT"]?></div>
            </div>
            
        </div>
        <?}?>
    </div>
</div>
*/?>
<?
if($arParams["DISPLAY_BOTTOM_PAGER"] == "Y"){
  echo $arResult["NAV_STRING"];
}
?>