<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div class="coming-out">
  <?if($arResult["DELIVERY"]["ID"] == 2){?>
  <p><strong>Вы выбрали самовывоз.</strong></p>
  <strong>
    <?$APPLICATION->IncludeComponent("bitrix:main.include","",Array(
        "AREA_FILE_SHOW" => "file",
        "PATH" => SITE_DIR . "includes/basket_pickup.php",
      )
    );?>                   
  </strong>
  <?}else{?>
  <?/*
  <strong>Доставка</strong>
  <ul class="coming-out-addr">
    <?foreach($arResult["ORDER_PROPS"] as $item_prop){
        if(!in_array($item_prop["ORDER_PROPS_ID"], array(33, 30, 31, 32))){
          continue;
        }
    ?>
        <li><?=$item_prop["NAME"]?>: <strong><?=$item_prop["VALUE"]?></strong></li>
    <?}?>
  </ul>
  <div class="info-block">
    <p>
      Вам необходимо <a href="/upload/docs/delivery.doc" target="_blank">распечатать бланк заявки на доставку</a>
      , заполнить его и предоставить его нам по факсу 8 (351) 259-91-26 (46), 259-92-04 (09)
    </p>
  </div>*/?>
  <?}?>
</div>