<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div class="user-info">
  <div class="current-info">
<?foreach($arResult["ORDER_PROPS"] as $item_prop){
    if(!in_array($item_prop["ORDER_PROPS_ID"], array(8, 12, 13, 14))){
      continue;
    }
?>
    <div><?=$item_prop["NAME"]?>: <?=$item_prop["VALUE"]?></div>
<?}?>
  </div>
</div>