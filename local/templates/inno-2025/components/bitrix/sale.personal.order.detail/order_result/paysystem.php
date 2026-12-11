<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div class="coming-out">
  <strong>Способ оплаты</strong>
  <div><?=$arResult["PAY_SYSTEM"]["NAME"]?></div>
  <?if($arResult["PAY_SYSTEM"]["ID"] == 7){?>
  <div class="print_bill"><a href="<?=$arParams["PATH_TO_ORDER_BILL"]?>?ORDER_ID=<?=$arResult["ID"]?>&pdf">Распечатать счет</a> для оплаты.</div>
  <?}?>
</div>