<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if(count($arResult["ITEMS"])){?>
<div class="news-wrapper inside clearfix">
  <ul>
    <?foreach($arResult["ITEMS"] as $arItem){
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    ?>
    <li id="<?=$this->GetEditAreaId($arItem['ID']);?>">
      <?if(is_array($arItem["PREVIEW_PICTURE"])){?>
      <a href="<?=$arItem["DETAIL_PICTURE"]["SRC"]?>" class="fancybox"><img src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>" alt="<?=$arItem["PREVIEW_PICTURE"]["ALT"]?>"></a>
      <?}?>
      <div class="text">
        <span class="date"><?=$arItem["DISPLAY_ACTIVE_FROM"]?></span>
        <div class="title"><a href="<?=$arItem["DETAIL_PAGE_URL"]?>"><?=$arItem["NAME"]?></a></div>
        <p><?=$arItem["PREVIEW_TEXT"]?></p>  
      </div>      
    </li>
    <?}?>
  </ul>
</div>
  <?=$arResult["NAV_STRING"]?>
<?}else{?>
<div><?=GetMessage('NO_ELEMENTS')?></div>
<?}?>