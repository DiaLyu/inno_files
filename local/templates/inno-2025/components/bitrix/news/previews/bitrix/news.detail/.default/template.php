<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div class="center-content-wrapper">
  <div class="announcement-wrapper">
      <?if(is_array($arResult["DETAIL_PICTURE"])){?>
      <img class="announcement-img" src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" alt="<?=$arResult["NAME"]?>"  title="<?=$arResult["NAME"]?>" />
      <?}?>
      <?=$arResult["DETAIL_TEXT"]?>
      <?=$arResult["PROPERTIES"]["OTHER_TEXT"]["VALUE"]?>

      <?if(count($arResult["DISPLAY_PROPERTIES"]["OTHER_IMAGES"]["FILE_VALUE"])){?>
      <div class="announcement-gallery clearfix">
          <?foreach($arResult["DISPLAY_PROPERTIES"]["OTHER_IMAGES"]["FILE_VALUE"] as $arImage){?>
          <div><a href="<?=$arImage["SRC"]?>" target="_blank"><img title="" src="<?=$arImage["SRC"]?>" alt="" style="max-height: 122px; max-width: 164px;" /></a></div>
          <?}?>
      </div>
      <?}?>

      <a href="<?=$arResult["LIST_PAGE_URL"]?>" class="goback"><?=GetMessage("T_DETAIL_BACK")?></a>
  </div>
</div>
