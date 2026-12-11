<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if(!empty($arResult["SECTION"])){?>
<div class="anonce-description">
  <?=$arResult["SECTION"]["PATH"][0]["DESCRIPTION"];?>
</div>
<?}?>

<?if(!empty($arResult["ITEMS"])){?>
  <div class="announcement-list">
  <?foreach($arResult["ITEMS"] as $arItem){?>
    <?
    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    ?>
    <div class="announcement-item clearfix" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
      <?if($arParams["DISPLAY_PICTURE"]!="N" && is_array($arItem["PREVIEW_PICTURE"])){?>
       
        <a href="<?=$arItem["DETAIL_PAGE_URL"]?>" class="announcement-img<?=($arItem["PROPERTIES"]["USER_OFFER"]["VALUE"] == "Y" ? ' act' : '')?>"><img src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>" alt="<?=htmlspecialcharsex($arItem["NAME"])?>" title="<?=htmlspecialcharsex($arItem["NAME"])?>" /></a>
        
      <?}else{?>
      <a href="<?=$arItem["DETAIL_PAGE_URL"]?>" class="announcement-img"></a>
      <?}?>
        <div class="announcement-item-body">
          <strong class="date"><?=$arItem["DISPLAY_ACTIVE_FROM"]?></strong>
         
          <a href="<?=$arItem["DETAIL_PAGE_URL"]?>" class="announcement-title"><?=$arItem["NAME"]?></a>
         
          <p><?=$arItem["PREVIEW_TEXT"]?></p>
        </div>
    </div>
  <?}?>
  </div>

  <?=$arResult["NAV_STRING"]?>
<?}else{?>
  <div><?=GetMessage('NO_ELEMENTS')?></div>
<?}?>