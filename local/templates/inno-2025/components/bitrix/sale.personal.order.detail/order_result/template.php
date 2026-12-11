<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?$APPLICATION->SetPageProperty('left-sidebar_class','hide');?>
<style>
  .container.full-width .content-holder h1{
    margin-left:0px;
  }
</style>
<?if(strlen($arResult["ERROR_MESSAGE"])<=0){?>
<div class="full-cart-wrapper">
		<div id="order_form_content">
      <div class="user-info-wrapper">

            <h2>Ваш заказ №<?=$arResult["ACCOUNT_NUMBER"]?>-И от <?=$arResult["DATE_INSERT"]?></h2>
            <?include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/props.php");?>
      </div>
      
      <div id="order_form_div" class="order-checkout">

        <div class="bx_order_make">
          <div class="order-wrapper">
            <?include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/summary.php");?>
          </div>
          <?include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/delivery.php");?>
          <?include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/paysystem.php");?>
          <div class="delivery-method">
            <div class="price">
              <strong>Итого к оплате:</strong>
               <?=$arResult["PRICE_FORMATED"]?> в т.ч. НДС <?=$arResult["TAX_VALUE_FORMATED"]?>
            </div>
          </div>
        </div>
      </div>
			<?/*if($arResult["ORDER"]["PAY_SYSTEM_ID"] == 7){?>
			<div><a href="<?=$arParams["PATH_TO_ORDER_BILL"]?>?ORDER_ID=<?=$arResult["ORDER"]["ACCOUNT_NUMBER"]?>">Распечатать счет</a> для оплаты.</div>
			<?}*/?>
		</div>
</div>
<?}else{?>
	<?=ShowError($arResult["ERROR_MESSAGE"]);?>
<?}?>