<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<table class="full-cart-table" style="width: 100%;">
    <thead>
        <tr>
            <th class="col-1">№ пп</th>
            <th class="col-3">Наименование</th>
            <th class="col-4">Кол-во</th>
            <th class="col-5">Цена<br />с НДС, руб.</th>
            <th class="col-6">Скидка</th>
            <th class="col-7">Цена со скидкой<br />(с НДС), руб.</th>
            <th class="col-9">
                Стоимость ИТОГО<br />(с НДС), руб.
            </th>
        </tr>
    </thead>
    <tfoot>
      <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td class="col-9" colspan="3">
  
              <strong>Итого: <?=$arResult["PRICE"] - $arResult["PRICE_DELIVERY"]?> руб.</strong>
              <?if(!empty($arResult["PRICE_DELIVERY_FORMATED"])):?>
              <br>
              <strong>Доставка: <?=$arResult["PRICE_DELIVERY_FORMATED"]?></strong>
              <br>
              <strong>Итого с учётом доставки: <?=$arResult["PRICE_FORMATED"]?></strong>
              <?endif;?>
          


          </td>
      </tr>
    </tfoot>
    <tbody>
		<?
      $i = 1;

      foreach($arResult["BASKET"] as $item){?>
      <?
      $res = CIBlockElement::GetList(array(),array('ID'=>$item["PRODUCT_ID"],'IBLOCK_ID'=>$item["IBLOCK_ID"]),false,false,array('*','PROPERTY_CML2_ARTICLE'));
      $ar_res = $res->GetNext();
      ?>
			<tr>
	            <td><?=$i?><?$i++?></td>
	            <td class="col-3"><a href="<?=$item["DETAIL_PAGE_URL"]?>"><?=$item["NAME"]?> <?=$ar_res["PROPERTY_CML2_ARTICLE_VALUE"]?></a></td>
	            <td>
	                <div class="controls clearfix">
	                    <?=$item["QUANTITY"]?>
	                </div>
	            </td>
	            <td><?=$item["PRICE_FULL_FORMATED_SHORT"]?></td>
	            <td><?=$item["DISCOUNT_PRICE_PERCENT_FORMATED"]?></td>
	            <td><?=$item["PRICE_FORMATED_SHORT"]?></td>
	            <td><?=$item["PRICE_TOTAL_FORMATED_SHORT"]?></td>
            </tr>
		<?}?>
    </tbody>
</table>

<?
$l_items = array();
foreach($arResult["BASKET"] as $item){
  $l_items[] = '{
    id: "'.$item["ID"].'", 
    name: "'.$item["NAME"].' '.$item["PRODUCT_XML_ID"].'", 
    price: '.(isset($item["DELIVERY_PRICE"]) ? $item["PRICE_WITH_DELIVERY"] : $item["PRICE"]).',
    quantity: '.$item["QUANTITY"].'
  }';
}?>

<?$this->SetViewTarget('order_yandex');?>
order_id: "<?=$arResult["ACCOUNT_NUMBER"]?>-И",
order_price: <?=$arResult["PRICE"]?>, 
currency: "RUR",
exchange_rate: 1,
goods: [<?=implode(',',$l_items)?>]
<?$this->EndViewTarget();?>