<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="sr-catalog">
    <?/*?><a href="#" class="all-results"><?=GetMessage("CATALOG_ALL_RESULTS")?></a><?*/?>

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

<?
if($arParams["DISPLAY_BOTTOM_PAGER"] == "Y"){
  echo $arResult["NAV_STRING"];
}
?>