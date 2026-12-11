<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use \Bitrix\Main\Page\Asset;
?>

<div class="col-md-9 catalog__main-col catalog-detail">

<?

/*if(in_array('50558',$arResult['SPECIAL_OFFERS'])){
    pref($arResult["MIN_PRICE"]);
    pref('ol');
}*/

if (!function_exists('array_key_first')) {
    function array_key_first(array $arr) {
        foreach($arr as $key => $unused) {
            return $key;
        }
        return NULL;
    }
}

$flagEnablePutInBasket = true;
if($arResult['SECTION']['PATH'][0]['ID'] == 408 && !isInDistributorGroup()){ // Нет возможности купить для botiss
    $flagEnablePutInBasket = false;
}
global $USER;

if(!$USER->IsAuthorized()){
    $flagEnablePutInBasket = false;
}

$APPLICATION->SetPageProperty("container_class", "container_catalog");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "show");

$rsUser = $USER->GetByID($USER->GetID());
$arUser = $rsUser->Fetch();
$arFav = $arUser["UF_FAVOURITE_OFFERS"];
if(!empty($arResult['PROPERTIES']['COLOR_HEADER']['VALUE'])){
  $color = "#".$arResult['PROPERTIES']['COLOR_HEADER']['VALUE'];
}
if(empty($color)){
    $color = "#1cb4b5;";
}

$isComplect = $arResult["PROPERTIES"]['IS_COMPLECT']['VALUE'] && $arResult["PROPERTIES"]['IS_COMPLECT']['VALUE'] == 'YES';
Asset::getInstance()->addString("
<style>
  .js-set-sku-0.active {
    color: #FFF;
    background-color: " . $color . ";
  }
  .mobile .sku-filter UL LI A:HOVER{
    background-color: " . $color . ";
    color: #fff;
  }
  .mobile .js-set-sku-0.active {
    color: #FFF;
    background-color: " . $color . ";
  }
</style>");
?>

<div class="catalog-element">
<div class="wrpr">
    <?if(MOBILE_APPLICATION):?>
    <div class="catalog-element__appImages">
        <script>
            function initDetailSlider(){
                if($(".catalog-element__appImages .swiper-slide").length > 1) {
                    const swiper = new Swiper('.js-swiper-catalog-detail', {
                        // Optional parameters
                        direction: 'horizontal',
                        centeredSlides: true,
                        slidesPerView: 1,

                        // If we need pagination
                        pagination: {
                            el: '.js-swiper-catalog-detail-pagination',
                            clickable: true
                        },
                        autoplay: {
                            delay: 5000,
                        },

                    });
                }
            }
            $(function(){
                initDetailSlider();
            });
            $(document).on('turbo:render', function () {
                initDetailSlider();
            });
        </script>
        <div class="swiper js-swiper-catalog-detail">
            <!-- Additional required wrapper -->
            <div class="swiper-wrapper">
                <!-- Slides -->
                <?if(!empty($arResult['DETAIL_PICTURE']['SRC'])):?>
                <div class="swiper-slide">
                    <img src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" alt="<?=$arResult['NAME']?>"/>
                </div>
                <?else:?>
                    <img src="<?=SITE_TEMPLATE_PATH.'/images/nophoto_135x120.jpg'?>" alt="" />
                <?endif;?>
                <?if(is_array($arResult['PROPERTIES']['PHOTOS']['VALUE']) && count($arResult['PROPERTIES']['PHOTOS']['VALUE']) > 0):?>
                    <?foreach($arResult['PROPERTIES']['PHOTOS']['VALUE'] as $photo):
                        $photo = CFile::GetPath($photo);
                        ?>
                        <div class="swiper-slide">
                            <img src="<?=MakeImage($photo,['h'=>300])?>"/>
                        </div>
                    <?endforeach;?>
                <?endif;?>
            </div>
            <!-- If we need pagination -->
            <div class="swiper-pagination swiper-page js-swiper-catalog-detail-pagination"></div>
        </div>
    </div>
    <?else:?>
  <div class="catalog-element-img">
    <?if(!empty($arResult['DETAIL_PICTURE']['SRC'])):?>
      <a href="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" class="fancybox js-element-picture" data-fancybox="gallery">
        <div class="icon-wrapper"><div class="icon">
                <i class="fa-solid fa-magnifying-glass"></i>
        </div></div>
        <img src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" alt="<?=$arResult['NAME']?>" class="js-element-image">
      </a>
    <?else:?>
       <img src="<?=SITE_TEMPLATE_PATH.'/images/nophoto_135x120.jpg'?>" alt="" />
    <?endif;?>
      <?if(is_array($arResult['PROPERTIES']['PHOTOS']['VALUE']) && count($arResult['PROPERTIES']['PHOTOS']['VALUE']) > 0):?>
      <div class="catalog-element-img__photos">
          <?foreach($arResult['PROPERTIES']['PHOTOS']['VALUE'] as $photo):
              $photo = CFile::GetPath($photo);
              ?>
            <a href="<?=MakeImage($photo,['h'=>1200]);?>" class="fancybox" data-fancybox="gallery" data-fancybox-group="gallery"><img alt="fancybox-img" src="<?=MakeImage($photo,['h'=>120]);?>"/></a>
          <?endforeach;?>
      </div>
      <?endif;?>
  </div>
    <?endif;?>

  <div class="catalog-element-body">
    <h1 class="catalog__title"><?=$arResult['NAME']?></h1>
    <div class="catalog-list__item-descr-title2"><?=$arResult['PROPERTIES']['LIST_TITLE2']['VALUE']?></div>
	<?if(!isUserByLaboratory() /*&& !$arResult['MORE_PRICE']*/):?>
      <?if(isBuy() || $arResult["PROPERTIES"]["SHOW_PRICE"]["VALUE"]):?>
       <div class="catalog-price">
          <?$showPrice = (!empty($arResult["MIN_PRICE"]["VALUE"]));
          ?>
          <?if($showPrice){?>
              <div class="mr10 js-price-title">
                  Цена:
              </div>
              <div>
                <?if ($isComplect) { ?>
                  <span class="sku-price">от <?=$arResult["MIN_PRICE"]["PRINT_DISCOUNT_VALUE_NOVAT"]?></span>
                  <? if ($arResult["MIN_PRICE"]["DISCOUNT_VALUE_NOVAT"] !== $arResult["MIN_PRICE"]["VALUE_NOVAT"]) { ?>
                    <span class="search-price-old"><?=$arResult["MIN_PRICE"]["PRINT_VALUE_NOVAT"]?></span>
                  <? } ?>
                <? } else { ?>
                  <span class="sku-price <?
                      // Для простых товаров, которые являются спецпредложениями
                      if(is_array($arResult['SPECIAL_OFFERS']) && count($arResult['SPECIAL_OFFERS']) == 1 && count($arResult['OFFERS']) == 1){
                          print("new-price");
                      }
                  ?>">
                    <?=$arResult["MIN_PRICE"]["PRINT_DISCOUNT_VALUE_VAT"]?>
                  </span>

                  <?if(!$arResult['MORE_PRICE'] && $arResult['OFFERS'][0]['PROPERTIES']['STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY']['VALUE']):?>
                    <br>
                    <span class="td-line-through"><?=$arResult['OFFERS'][0]['PROPERTIES']['STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY']['VALUE']?> руб.</span>
                  <?else:?>
                    <? if ($arResult["MIN_PRICE"]["DISCOUNT_VALUE_VAT"] !== $arResult["MIN_PRICE"]["VALUE_VAT"]) { ?>
                      <span class="search-price-old"><?=$arResult["MIN_PRICE"]["PRINT_VALUE_VAT"]?></span>
                    <? } ?>
                  <?endif;?>
                <? } ?>
              </div>
          <?}?>
        </div>
      <?else :?>
        <?if (!$flagEnablePutInBasket && !$arResult['SKU_STRUCTURE']) { ?>
              <a
                  data-bs-toggle="tooltip"
                  title="Цена товара доступна после <a class='tooltip-register-link' href='/auth/?register=yes'>регистрации</a> на сайте."
                  class="btn btn-blue catalog-element-button noborder"
                  style="background: linear-gradient(90deg, #B0C4DE 0%, #8a92a6 100%);"
              >
                  <span class="d-sm-inline">Узнать цену</span>
              </a>
          <? } ?>
      <?endif;?>
    <?endif?>
<script>
  document.querySelectorAll('.catalog-element-body [data-bs-toggle="tooltip"]').forEach(el => {
    const tooltip = new bootstrap.Tooltip(el, {
      html: true,
      trigger: 'manual',
      container: 'body',
      customClass: 'tooltip-custom-back'
    });

    el.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();

      // Закрываем остальные
      document.querySelectorAll('.catalog-element-body [data-bs-toggle="tooltip"]').forEach(other => {
        if (other !== el) {
          const instance = bootstrap.Tooltip.getInstance(other);
          if (instance) instance.hide();
        }
      });

      tooltip.toggle();
    });
  });

  // Закрытие при клике вне
  document.addEventListener('click', function (e) {
    if (!e.target.closest('[data-bs-toggle="tooltip"], .tooltip')) {
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        const instance = bootstrap.Tooltip.getInstance(el);
        if (instance) instance.hide();
      });
    }
  });
</script>
<?
if($arResult['SKU_STRUCTURE']):?>
    <div class="sku-filter">
       <span class="sku-filter-title"><?=$arResult['PROPERTY_LABELS'][array_key_first($arResult['PROPERTY_STRUCTURE'])];?></span>

        <?
        $sku_counter = 0; $max_depth = 0;

        if(array_key_exists('Octa',$arResult['SKU_STRUCTURE'])){
            krsort($arResult['SKU_STRUCTURE']);
        }
        ?>
        <ul>
            <? filter_options($arResult, $arResult['SKU_STRUCTURE'], $sku_counter, $max_depth);?>
        </ul>
        <?for ($i = 0; $i < ($max_depth+1); $i++) {?>
                <script>
                    $(document).on("click",".js-set-sku-<?=$i?>", function(){

                        if($(this).data('spec-price') == 'yes') {
                            $(".sku-price").addClass("new-price");
                            $(".js-price-title").addClass("new-price");
                        } else {
                            $(".sku-price").removeClass("new-price");
                            $(".js-price-title").removeClass("new-price");
                        }

                        $(".sku-filter-bottom-<?=$i?>")
                            .show();

                        $('.js-set-sku-<?=$i?>')
                            .not($(this))
                            .removeClass('active');

                        $(this)
                            .addClass('active');

                        $(".sku-filter-buy-form")
                            .html('');

                        <?if ($i === 0) {
                            for ($j = $i; $j < $max_depth; $j++) {?>
                                $(".sku-filter-bottom-content-<?=$j?>")
                                    .html('');
                                <?if ($j > $i) {?>
                                    $(".sku-filter-bottom-<?=$j?>")
                                        .hide();
                                <?}
                            }?>

                        <?} else {
                            for ($j = $i; $j < $max_depth; $j++) {?>
                                $(".sku-filter-bottom-content-<?=$i?>")
                                    .html('');
                                <?if ($j > $i) {?>
                                    $(".sku-filter-bottom-<?=$j?>")
                                        .hide();
                                 <?}
                            }

                        }?>

                        $('.catalog-element-table')
                            .find('.catalog-element-row-active')
                            .removeClass("catalog-element-row-active");

                        var id = $(this)
                            .attr('data-sku-id');

                        $('.catalog-element-table')
                            .find('.catalog-element-row[data-row="'+id+'"]')
                            .addClass('catalog-element-row-active');

                        $('.catalog-element-table')
                            .find('.catalog-element-row[data-row="'+id+'"]')
                            .children('.js-article')
                            .clone()
                            .appendTo(".sku-filter-buy-form");

                        $('.catalog-element-table')
                            .find('.catalog-element-row[data-row="'+id+'"]')
                            .children('.catalog-element-order-cell')
                            .clone()
                            .appendTo(".sku-filter-buy-form");

                        $('.sku-filter-buy-form')
                            .find('.js-article')
                            .prepend('Артикул: ');

                        <?if (!$flagEnablePutInBasket) { ?>
                          if (($('.catalog-element-table').find('.catalog-element-row[data-row="'+id+'"]')).length) {
                            $('.sku-filter-buy-form').append(`
                                <tr>
                                    <td class="catalog-element-order-cell" style="text-align:right">
                                        <a
                                            data-toggle="tooltip"
                                            data-bs-custom-class="tooltip-custom-back"
                                            title="Цена товара доступна после <a class='tooltip-register-link' href='/auth/?register=yes'>регистрации</a> на сайте."
                                            class="btn btn-blue catalog-element-button noborder"
                                            style="background: linear-gradient(90deg, #B0C4DE 0%, #8a92a6 100%);"
                                        >
                                            <span class="d-sm-inline">Узнать цену</span>
                                        </a>
                                    </td>
                                </tr>
                            `);
                          }
                        <? } ?>

                        $('.sku-filter-buy-form')
                            .find('.put_in_basket_control')
                            .addClass('js-filter-sku')
                            .attr('onClick', 'yaCounter94943930.reachGoal("add2basket-filter"); return true;');

                        $(".sku-filter-buy-form")
                            .show()
                            .children(".put_in_basket")
                            .attr('data-id',$(this).attr('data-sku-id'))
                            .children("A.put_in_basket_control")
                            .attr('data-id',$(this).attr('data-sku-id'));

                        $(this)
                            .parent()
                            .children("ul")
                            .clone()
                            .appendTo(".sku-filter-bottom-content-<?=$i?>");

                        if(!$("a").is(".js-set-sku-<?=$i+1?>")) {

                            $('.sku-price')
                                .text($(this).attr('data-price'));

                            $(".js-element-image")
                                .attr("src", $(this).attr('data-img-url'));

                            $(".js-element-picture")
                                .attr("href", $(this).attr('data-img-url'));
                        }

                        // $('.sku-filter-buy-form').find('[data-toggle="tooltip"]').tooltip();
                        $('.sku-filter-buy-form').find('[data-toggle="tooltip"]').tooltip({
                            html: true,
                            trigger: 'manual'
                        }).on('click', function(e) {
                            e.preventDefault();

                            const $this = $(this);

                            $('.sku-filter-buy-form')
                                .find('[data-toggle="tooltip"]')
                                .not(this)
                                .tooltip('hide');

                            $this.tooltip('toggle');
                        });
                        return false;
                    });
                </script>
            <?
				Asset::getInstance()->addString("
					<style>
						.js-set-sku-" . $i . ".active {
							color: #FFF;
							background-color: " . $color . ";
						}
						a.js-set-sku-" . $i . " {
							color: " . $color . ";
						}
						.mobile a.js-set-sku-" . $i . " {
							color: " . $color . ";
						}
						.sku-filter-bottom-" . $i . "{
							clear: left;
							display: none;
						}
						.mobile .js-set-sku-" . $i . ".active{
							color: #fff;
						}
					</style>
				");
			}?>

    <?
    /**
     * Блоки, в которые копируются части фильтра
     */
      $z = -2;

      foreach($arResult['PROPERTY_STRUCTURE'] as $propertyCode => $arProperty){
        $z++;
        if ($z === -1) {
            continue;
        }
        ?>
      <div class="sku-filter-bottom-<?=$z?> sku--filter-box">
        <span class="sku-filter-title">
          <?=$arResult['PROPERTY_LABELS'][$propertyCode]?>
        </span>
        <div class="sku-filter-bottom-content-<?=$z?>">
        </div>
      </div>
        <?
      }
    ?>
    </div>
    <div class="sku-filter-buy-form" style="display: flex;gap: 20px;align-items: center;">
    </div>

<?endif;?>
    <h2 class="catalog-list__sub-title">Общие характеристики</h2>
	<?if(!empty($arResult['~DETAIL_TEXT'])):?>
      <div class="detail--text"><?=$arResult['~DETAIL_TEXT']?></div>
    <?endif;?>
<? $i = 0; $flag = true; click_single_filter_element($arResult['SKU_STRUCTURE'], $i, $flag); ?>
   <div class="catalog-links">
      <?if(!empty($arResult['RECOMMENDED_ITEMS'])):?><a href="#recommended">Рекомендуемые товары</a><?endif?>
      <?if(!empty($arResult['PROPERTIES']['CERTIFICATIONS']['VALUE'])):?><a href="#sert">Сертификаты</a><?endif;?>
      <?if(!empty($arResult['PROPERTIES']['VIDEO_TEXT']['VALUE'])):?><a href="#video">Видео</a><?endif?>
    </div>

    <?if ($arResult['PROPERTIES']['REGISTRATSIONNYY_NOMER_RZN']['VALUE']) { ?>
      <a href="<?= $arResult['PROPERTIES']['SSYLKA_NA_RU']['VALUE'] ?? ""?>" target="_blank">
        Регистрационное удостоверение № <?= $arResult['PROPERTIES']['REGISTRATSIONNYY_NOMER_RZN']['VALUE']?>
      </a>
    <? } ?>

  </div>
  <div class="clearfix"></div>
  </div>

  <?if(!empty($arResult['OFFERS'])):?>
    <table class="catalog-element-table">
      <tr <?if(!empty($color)):?>style="background:<?=$color?>"<?endif;?>>
        <th>Артикул</th>
        <th>Наименование</th>
        <?if(!isUserByLaboratory() && $arResult['MORE_PRICE'] && $flagEnablePutInBasket):?>
            <th colspan="2"><span class="<?=$flagEnablePutInBasket?"catalog-element-row-price":""?>">Цена</span></th>
        <?else:?>
            <?/*?><th></th><?*/?>
        <?endif?>
      </tr>
      <?php
      usort($arResult['OFFERS'],function ($a, $b) {
        if ($a['SORT']==$b['SORT']){
                if($a['PROPERTIES']['CML2_ARTICLE']['VALUE']==$b['PROPERTIES']['CML2_ARTICLE']['VALUE']){
                        return 0;
                }elseif($a['PROPERTIES']['CML2_ARTICLE']['VALUE']>$b['PROPERTIES']['CML2_ARTICLE']['VALUE']){
                        return 1;
                }else{
                        return -1;
                }

        }elseif($a['SORT']>$b['SORT']){
                return 1;
        }else{
                return -1;
        }
      });


      foreach($arResult['OFFERS'] as $key => $offer):
        // наличие
        $avaliable = true;
	      $manyavaliable = false;
        if(!($arResult["CATALOG_QUANTITY"] > 0) && !($offer["CATALOG_QUANTITY"] > 0) && $USER->IsAuthorized()){
          $avaliable = false;
        }elseif($arResult["CATALOG_QUANTITY"] > 5 || $offer["CATALOG_QUANTITY"] > 5){
          $manyavaliable = true;
        }

        if(!empty($offer['PROPERTIES']['GROUP']['~VALUE']) && $last_group != $offer['PROPERTIES']['GROUP']['~VALUE']):?>
          <tr>
            <td>
              <div class="product-item-wrapper">
                <div class="product-list-item clearfix wrapper-item-layer">
                  <div><?=strtoupper($offer['PROPERTIES']['GROUP']['~VALUE'])?></div>
                </div>
               </div>
             </td>
          </tr>
        <?
        $last_group = $offer['PROPERTIES']['GROUP']['~VALUE'];
        endif;
        //echo '<pre>'; print_r($offer['PROPERTIES']);
        if(!empty($offer['PROPERTIES']['HTML']['VALUE'])):?>
          <tr class="no-hover">
            <?=$offer['PROPERTIES']['HTML']['VALUE']?>
          </tr>
        <?endif;?>

        <tr class="catalog-element-row <?=strstr($offer['PROPERTIES']['CML2_ARTICLE']['VALUE'], $_GET['number']) !== false ? 'catalog-element-row-active' : ''?><?
        if(!is_array($arResult['SPECIAL_OFFERS'])){$arResult['SPECIAL_OFFERS'] = [];}
        if(in_array($offer['ID'],$arResult['SPECIAL_OFFERS'])) echo 'special-offer';
        ?>" data-row='<?=$offer['ID']?>'>
          <td class="js-article"><?=$offer['PROPERTIES']['CML2_ARTICLE']['VALUE']?>
              <?if(
                      !isUserByLaboratory()
                      && $arResult['MORE_PRICE']
                      && $flagEnablePutInBasket
              ): // Цены для адаптивной версии?>
            <div class="catalog-element-row-price-article">
                <?if ($arResult['SPECIAL_OFFERS'][$offer['ID']]):?>
                    <div>
                        <span class="new-price"><?=$offer['MIN_PRICE']['PRINT_DISCOUNT_VALUE_VAT']?></span>
                        <br>
                        <span class="td-line-through">
                            <?=$arResult['SPECIAL_OFFERS'][$offer['ID']]?>
                            <?if($offer['MIN_PRICE']['CURRENCY'] == 'RUB'):?>
                                <span>руб.</span>
                            <?endif;?>
                        </span>
                    </div>
                <?else:?>
                    <?='<div class="nowrap">'.$offer['MIN_PRICE']['PRINT_DISCOUNT_VALUE_VAT'].'</div>'?>
                     <? if ($offer["MIN_PRICE"]["DISCOUNT_VALUE_VAT"] !== $offer["MIN_PRICE"]["VALUE_VAT"]) { ?>
                      <?='<div class="nowrap search-price-old">'.$offer['MIN_PRICE']['PRINT_VALUE_VAT'].'</div>'?>
                    <? } ?>
                <?endif;?>
            </div>
            <?endif?>
          </td>
          <td><?=$offer['NAME']?></td>
          <? if(!isUserByLaboratory() && $arResult['MORE_PRICE'] && $flagEnablePutInBasket){?>
            <td class="<?=$flagEnablePutInBasket?"catalog-element-row-price":""?> row--price">
                <?
                if ($arResult['SPECIAL_OFFERS'][$offer['ID']]):
                    ?>
                    <div>
                        <span class="new-price"><?=$offer['MIN_PRICE']['PRINT_DISCOUNT_VALUE_VAT']?></span>
                        <br>
                        <span class="td-line-through">
                            <?=$arResult['SPECIAL_OFFERS'][$offer['ID']]?>
                            <?if($offer['MIN_PRICE']['CURRENCY'] == 'RUB'):?>
                                <span>руб.</span>
                            <?endif;?>
                        </span>
                    </div>
                <?else:?>
                    <?='<div class="nowrap">'.$offer['MIN_PRICE']['PRINT_DISCOUNT_VALUE_VAT'].'</div>'?>
                    <? if ($offer["MIN_PRICE"]["DISCOUNT_VALUE_VAT"] !== $offer["MIN_PRICE"]["VALUE_VAT"]) { ?>
                      <?='<div class="nowrap search-price-old">'.$offer['MIN_PRICE']['PRINT_VALUE_VAT'].'</div>'?>
                    <? } ?>
                <?endif;?>
            </td>
          <?}?>
          <?if($flagEnablePutInBasket):?>
            <td class="catalog-element-order-cell" style="text-align:right">
              <div class="qnt-wrapper">
                  <?php
                  if(MOBILE_APPLICATION):
                      $max = 200;
                  ?>
                      <select
                              rel="quantity" class="js-quantity-select"
                      >

                          <?for($i=1;$i<=$max;$i++):?>
                              <option <?
                              if($arItem["QUANTITY"]==$i){
                                  print("selected");
                              }
                              ?> value="<?=$i?>"><?=$i?> шт</option>
                          <?endfor;?>

                      </select>
                  <?else:?>
                      <i class="qnt__control fa-solid fa-chevron-left js-minus"></i>
                      <input
                              class="int maxvalue qnt__input js-quantity"
                              type="text"
                              size="2"
                              value="<?=$arResult['CATALOG_MEASURE_RATIO']?>"
                              rel="quantity"
                              placeholder="0"
                              data-max=""
                              data-step="<?=$arResult['CATALOG_MEASURE_RATIO']?>"
                      />
                      <i class="qnt__control fa-solid fa-chevron-right js-plus"></i>
                  <?endif;?>

              </div>
              <?if($avaliable):?>
                <span class="put_in_basket in_basket" data-id="<?=$offer['ID']?>">
                  <a <?php if($manyavaliable==false){ ?> data-toggle="tooltip" title="Этот товар скоро закончится!" <?php } ?>href="#" data-id="<?=$offer['ID']?>" class="btn btn-blue catalog-element-button into-cart put_in_basket_control in_basket" onclick="yaCounter94943930.reachGoal('add2basket-table'); return true;" <?php if($manyavaliable==false){ ?>style="background: #ffc107;"<?php }elseif(!empty($color)){?>style="background:'.$color.'"<?php } ?>>
                      <span class="d-none d-sm-inline">Заказать</span>
                      <span class="d-inline d-sm-none"><i class="fa-solid fa-basket-shopping"></i></span>
                  </a>
                </span>
              <?else:?>
                <a data-toggle="tooltip" title="Товар временно отсутствует на складе. Вы можете оформить предварительную заявку." class="btn btn-transparent catalog-element-button  in_basket put_in_basket" data-id="<?=$offer['ID']?>">
                    <span class="d-none d-sm-inline">Сделать заявку</span>
                    <span class="d-inline d-sm-none"><i class="fa-solid fa-notes-medical"></i></span>

                </a>
              <?endif;?>
            </td>
          <?else:?>
            <?/*?><td class="catalog-element-order-cell" style="text-align:right"></td><?*/?>
          <?endif;?>
        </tr>
      <?endforeach;?>
    </table>
    <?if(is_array($arResult['SKU_STRUCTURE']) && count($arResult['SKU_STRUCTURE'])==0):?>
    <!-- mobile -->
    <div class="c-item-list">
    <h2 class="catalog-group-title">Предложения</h2>
    <?foreach($arResult['OFFERS'] as $key => $offer):
      // наличие
      $avaliable = true;
      $manyavaliable = false;
      if(!$arResult["CATALOG_QUANTITY"] > 0 && !$offer["CATALOG_QUANTITY"] > 0 && $USER->IsAuthorized()){
          $avaliable = false;
      }elseif($arResult["CATALOG_QUANTITY"] > 5 || $offer["CATALOG_QUANTITY"] > 5){
          $manyavaliable = true;
      }

      if(!empty($offer['PROPERTIES']['GROUP']['~VALUE']) && $last_group != $offer['PROPERTIES']['GROUP']['~VALUE']):?>
        <div class="product-item-wrapper">
          <div class="product-list-item clearfix wrapper-item-layer">
            <div><?=strtoupper($offer['PROPERTIES']['GROUP']['~VALUE'])?></div>
          </div>
         </div>
      <?
      $last_group = $offer['PROPERTIES']['GROUP']['~VALUE'];
      endif;
      //echo '<pre>'; print_r($offer['PROPERTIES']);
      ?>
      <table class="c-item">
        <?if(!empty($offer['PROPERTIES']['HTML']['VALUE'])):?>
          <tr class="c-group-name">
            <?=$offer['PROPERTIES']['HTML']['VALUE']?>
          </tr>
        <?endif;?>
        <tr>
          <td colspan="2" class="c-item-name"><?=$offer['NAME']?></td>
        </tr>
        <tr>
          <th>Артикул: </th><td style="text-align: right;"><?=$offer['PROPERTIES']['CML2_ARTICLE']['VALUE']?></td>
        </tr>
        <?if(!isUserByLaboratory() && $arResult['MORE_PRICE']):?>
          <tr>
            <th>Цена: </th><td><?=$offer['MIN_PRICE']['PRINT_DISCOUNT_VALUE_VAT']?></td>
          </tr>
        <?endif?>
        <?if($flagEnablePutInBasket && $USER->IsAuthorized()):?>
          <tr>
            <th>Количество:</th>
            <td class="no-wrap" style="text-align: right;">
              <div class="qnt-wrapper">
                <i class="qnt__control glyphicon glyphicon-chevron-left js-minus"></i>
                <input
                    class="int maxvalue qnt__input js-quantity"
                    type="text"
                    size="2"
                    value="<?=$arResult['CATALOG_MEASURE_RATIO']?>"
                    rel="quantity"
                    placeholder="0"
                    data-max=""
                    data-step="<?=$arResult['CATALOG_MEASURE_RATIO']?>"
                />
                <i class="qnt__control glyphicon glyphicon-chevron-right js-plus"></i>
              </div>
              <?if($avaliable):?>
                <span class="put_in_basket in_basket" data-id="<?=$offer['ID']?>">
                  <a href="#" data-id="<?=$offer['ID']?>" class="btn btn-blue catalog-element-button into-cart put_in_basket_control in_basket" <?php if($manyavaliable==false){ ?>style="background: #ffc107;"<?php }elseif(!empty($coolor)){?>style="background:'.$color.'"<?php } ?>>Заказать</a>
                </span>
              <?else:?>
                <a class="btn btn-transparent catalog-element-button put_in_basket_control in_basket" data-id="<?=$offer['ID']?>">Сделать заявку</a>
              <?endif;?>
            </td>
          </tr>
        <?endif;?>
      </table>
      <hr>
    <?endforeach;?>
    </div>
    <!-- end mobile -->
    <?endif;?>
  <?endif;?>
    <div class="product-section-bottom inno--text">
       <?php
           if(isset($arResult['PROPERTIES']['FULL_DETAIL_TEXT']) && isset($arResult['PROPERTIES']['FULL_DETAIL_TEXT']['VALUE'])
                && isset($arResult['PROPERTIES']['FULL_DETAIL_TEXT']['VALUE']['TEXT'])){
                echo '<br />' . htmlspecialcharsBack($arResult['PROPERTIES']['FULL_DETAIL_TEXT']['VALUE']['TEXT']);
           }

           if(!empty($arResult['PROPERTIES']['SEO_BOTTOM_TEXT']['~VALUE']['TEXT'])){
               ?><div class="inno--text"><?=$arResult['PROPERTIES']['SEO_BOTTOM_TEXT']['~VALUE']['TEXT']?></div><?
           }

       ?>
    </div>
  <?if(!empty($arResult['RECOMMENDED_ITEMS'])):?>
    <div class="catalog-element-recommend">
      <a href="#" id="recommended"></a>
      <h2 class="catalog-group-title">Рекомендуемые товары</h2>
      <?foreach($arResult['RECOMMENDED_ITEMS'] as $group_name => $arItems):?>
        <h3 class="recommend-group-title"><?=$group_name?></h3>
        <div class="bar-group">
          <?foreach ($arItems as $arItem):?>
            <div class="bar">
              <div class="bar-wrapper">
                <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="bar-image">
                  <img src="<?=(!empty($arItem['PREVIEW_PICTURE'])) ? CFile::GetPath($arItem['PREVIEW_PICTURE']) : SITE_TEMPLATE_PATH.'/images/nophoto_135x120.jpg'?>" alt="<?=$arItem['NAME']?>">
                </a>

                <div class="bar-name">
                  <? echo '<a href="'.$arItem['DETAIL_PAGE_URL'].'">'.$arItem['NAME'].'</a>'; ?>
                </div>

                <?if(!isUserByLaboratory()):?>
                  <?if(!empty($arItem["PRICE"])){?>
                    <div class="bar-price">
                        <?=$arItem["PRICE"]?> руб.
                    </div>
                  <?}?>
                <?endif?>

                <div class="bar-footer">
                  <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="bar-button btn btn-blue">Подробнее</a>
                </div>
              </div>
            </div>
          <?endforeach?>
        </div>
      <?endforeach;?>
    </div>
  <?endif;?>

  <?if(!empty($arResult['RELATED_ITEMS'])):?>
    <div class="catalog-element-recommend">
      <a href="#" id="related"></a>
      <h2 class="catalog-group-title" <?=(!empty($color)) ? 'style="border-left-color:'.$color.'"' : ''?>>Сопутствующие товары</h2>
      <?foreach($arResult['RELATED_ITEMS'] as $group_name => $arItems):?>
        <h3 class="recommend-group-title"><?=$group_name?></h3>
        <div class="bar-group">
          <?foreach ($arItems['items'] as $arItem):?>
            <div class="bar">
              <div class="bar-wrapper">
                <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="bar-image">
                  <img src="<?=(!empty($arItem['PREVIEW_PICTURE'])) ? CFile::GetPath($arItem['PREVIEW_PICTURE']) : SITE_TEMPLATE_PATH.'/images/nophoto_135x120.jpg'?>" alt="<?=$arItem['NAME']?>">
                </a>

                <div class="bar-name">
                  <? echo '<a href="'.$arItem['DETAIL_PAGE_URL'].'">'.$arItem['NAME'].'</a>'; ?>
                </div>

                <?if(!isUserByLaboratory()):?>
                  <?if(!empty($arItem["PRICE"])){?>
                    <div class="bar-price">
                        <?=$arItem["PRICE"]?> руб.
                    </div>
                  <?}?>
                <?endif?>

                <div class="bar-footer">
                  <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="bar-button btn btn-blue" <?=(!empty($color)) ? 'style="background:'.$color.'"' : ''?>>Подробнее</a>
                </div>
              </div>
            </div>
          <?endforeach?>

            <?
            if(!empty($arItems['sections'])):
                ?>

                <div class="section-list section-list-bars">
                    <?foreach ($arItems["sections"] as $section) {?>
                        <a href="<?=$section["SECTION_PAGE_URL"]?>" class="section-item">
                            <div class="section-img">
                                <?if($section["PICTURE"]){?>
                                    <img src="<?=$section["PICTURE"]?>" alt="">
                                <?}else{?>
                                    <img src="<?=$templateFolder.'/images/nophoto_135x120.jpg'?>" alt="">
                                <?}?>
                            </div>
                            <div class="section-item-body">
                                <div class="section-title"><?=$section["NAME"]?></div>
                                <?if(!empty($section["DESCRIPTION"])):?>
                                    <p><?=$section["DESCRIPTION"]?></p>
                                <?endif;?>
                            </div>
                        </a>
                    <?}?>
                </div>
                <div class="clearfix"></div>
            <?endif;?>
        </div>
      <?endforeach;?>
    </div>
  <?endif;?>


  <?if(!empty($arResult['PROPERTIES']['CERTIFICATIONS']['VALUE'])):?>
    <a name="sert"></a>
    <h2 class="catalog-group-title">Сертификаты</h2>
      <?foreach ($arResult['PROPERTIES']['CERTIFICATIONS']['VALUE'] as $key => $value):?>
        <?$file = CFile::ResizeImageGet($value, array('width'=>500, 'height'=>500), BX_RESIZE_IMAGE_PROPORTIONAL, true);  ?>
        <a href="<?=CFile::GetPath($value);?>"  class="fancybox" rel="certifications"><img alt="fancybox-img" src="<?=$file['src']?>" /></a>
        <br>
        <br>
      <?endforeach?>

    </div>
  <?endif;?>

  <?if(!empty($arResult['PROPERTIES']['VIDEO_TEXT']['VALUE'])):?>
    <a name="video"></a>
    <h2 class="catalog-group-title">Видео</h2>
    <iframe width="800" height="450" src="<?=$arResult['PROPERTIES']['VIDEO_TEXT']['VALUE']?>" frameborder="0" allowfullscreen=""></iframe>
  <?endif?>

</div>

</div>
