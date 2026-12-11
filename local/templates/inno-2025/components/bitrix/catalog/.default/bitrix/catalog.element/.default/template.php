<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use \Bitrix\Main\Page\Asset;

$this->addExternalJS(SITE_TEMPLATE_PATH . "/js/sticky.min.js");
$this->addExternalJS(SITE_TEMPLATE_PATH . '/js/orderDeliveryItem.js');
$this->addExternalCss(SITE_TEMPLATE_PATH . '/css/order.css');

$hasProps = $showDescription = false;
$excludeProperies = [];

foreach ($arResult['PROPERTIES'] as $arPropery){

    $val = $arPropery['VALUE'];

    if($val && $arPropery['SORT'] >= 1000 && !in_array($arPropery['CODE'], $excludeProperies)){
        $hasProps = true;
        $showDescription = true;
    }
}

?><div class="detail--top">
    <h1 class="catalog__title"><?=$arResult['NAME']?></h1>
    <div class="detail--right-part">
        <?if($arResult['SKU_STRUCTURE']){?>
            <div class="detail--article">
                <span class="svg"><svg width="12" height="14"><use xlink:href="#copy" x="0" y="0" /></svg></span>
                <span class="name">Артикул: </span>
                <span class="value js-article"></span>
            </div>
        <?}?>
        <div class="detail--share">
            <?$APPLICATION->IncludeComponent(
                "tichiy:share",
                ".default",
                Array(
                    "CACHE_TIME" => "0", //86400
                    "CACHE_TYPE" => "N", //A
                    "DETAIL_PAGE_URL" => $arResult['DETAIL_PAGE_URL'], //A
                    "NAME" => $arResult['NAME'], //A
                ),
                $component
            );?>
        </div>
    </div>
</div>
<? echo \Rest\Catalog\Item::getStickersHTML($arResult);?>
<div class="catalog--detail" data-sticky-for><?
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

    $item = $arResult;
    $haveOffers = !empty($item['OFFERS']);
    if ($haveOffers)
    {
        $actualItem = isset($item['OFFERS'][$item['OFFERS_SELECTED']])
            ? $item['OFFERS'][$item['OFFERS_SELECTED']]
            : reset($item['OFFERS']);
    }
    else
    {
        $actualItem = $item;
    }

    global $USER;
    if($USER->IsAuthorized()){
        ob_start();

        // выводим информацию
        ?><div class="item--side-container" data-sticky-container>
            <div class="item--side" data-margin-top="120">
                <div class="sku-filter-buy-form">
                    <div class="sku--form js--product" data-id="<?=$actualItem['ID']?>" data-parentid="<?=$actualItem['ID']?>" data-name="<?=$actualItem['NAME']?>" data-link="<?=$actualItem['DETAIL_PAGE_URL']?>">
                        <div class="item--price-box">
                            <?
                            //Цена
                            $frame = new \Bitrix\Main\Page\FrameHelper("product-price-" . $actualItem['ID']);
                            $frame->begin();
                            echo \Rest\Catalog\Item::getPriceHTML($actualItem, true,true);
                            $frame->beginStub();
                            //заглушка
                            $frame->end();
                            ?>
                        </div>
                        <div class="item--quantity-box">
                            <?
                            $frame = new \Bitrix\Main\Page\FrameHelper("product-status-" . $actualItem['ID']);
                            $frame->begin();
                            echo \Rest\Catalog\Item::getQuantityHTML($actualItem, true);
                            $frame->beginStub();
                            //заглушка
                            $frame->end();?>
                        </div>
                        <div class="item--footer"><?
                            //Кнопка покупки
                            $frame = new \Bitrix\Main\Page\FrameHelper("product-price-" . $actualItem['ID']);
                            $frame->begin();
                            echo \Rest\Catalog\Item::getToBasketHTML($actualItem, true);
                            $frame->beginStub();
                            //заглушка
                            $frame->end();
                            ?>
                        </div>
                    </div>
                </div>
                <div id="order-container">
                    <div class="order-body">
                        <div class="order-content">
                            <div class="delivery-container">
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    $(document).ready(function () {
                        $(".manager-block").managerInfoAnimator();
                        globalContextInno22.placingOrderManager = new PlacingOrderManager(
                            '#order-container',
                            '.order-positions',
                            '.order-total',
                            '.delivery-container',
                            '.payment-methods-inner',
                            dah);
                    });
                </script>
            </div>
        </div><?

        // сохраняем всё что есть в буфере в переменную $content
        $side = ob_get_contents();

        // отключаем и очищаем буфер
        ob_end_clean();
    }
    ?>
    <div class="catalog--element">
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
                <a href="<?=MakeImage($photo,['h'=>1200]);?>" class="fancybox" data-fancybox="gallery" data-fancybox-group="gallery"><img src="<?=MakeImage($photo,['h'=>120]);?>"/></a>
              <?endforeach;?>
          </div>
          <?endif;?>
      </div>
        <?endif;?>

      <div class="catalog-element-body">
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
                    <span class="sku-price <?
                        // Для простых товаров, которые являются спецпредложениями
                        if(is_array($arResult['SPECIAL_OFFERS']) && count($arResult['SPECIAL_OFFERS']) == 1 && count($arResult['OFFERS']) == 1){
                            print("new-price");
                        }
                    ?>"><?=$arResult["MIN_PRICE"]["PRINT_DISCOUNT_VALUE_VAT"]?></span>
                    <?if(!$arResult['MORE_PRICE'] && $arResult['OFFERS'][0]['PROPERTIES']['STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY']['VALUE']):?><br><span class="td-line-through"><?=$arResult['OFFERS'][0]['PROPERTIES']['STARAYA_TSENA_DLYA_SPETS_PREDLOZHENIY']['VALUE']?> руб.</span><?endif;?>
                  </div>
              <?}?>
            </div>
          <?endif?>
        <?endif?>
    <?

    if($arResult['SKU_STRUCTURE']){?>
        <div class="sku-filter">
            <div class="sku--filter-box">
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
                <br style="clear:both" />
            </div>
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

                        $('.catalog-element-table').find('.catalog-element-row[data-row="'+id+'"] .sku--form').clone().appendTo(".sku-filter-buy-form");

                        $('.js-article').html('');

                        $('.catalog-element-table').find('.catalog-element-row[data-row="'+id+'"] .offer--article')
                            .clone()
                            .appendTo(".js-article");

/*
                        $('.catalog-element-table')
                            .find('.catalog-element-row[data-row="'+id+'"]')
                            .children('.catalog-element-order-cell')
                            .clone()
                            .appendTo(".sku-filter-buy-form");

                        $('.sku-filter-buy-form')
                            .find('.js-article')
                            .prepend('Артикул: ');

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
*/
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

                        sticky.update()

                        return false;
                    });
                </script>
                <?
                Asset::getInstance()->addString("
                    <style>
                        .js-set-sku-" . $i . ".active {
                            color: #FFF;
                            background-color: var(--main);
                        }
                        a.js-set-sku-" . $i . " {
                            color: var(--main);
                        }
                        .mobile a.js-set-sku-" . $i . " {
                            color: var(--main);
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
            ?><div class="sku--filter-box">
              <div class="sku-filter-bottom-<?=$z?>">
                <span class="sku-filter-title">
                  <?=$arResult['PROPERTY_LABELS'][$propertyCode]?>
                </span>
                <div class="sku-filter-bottom-content-<?=$z?>">
                </div>
              </div><br style="clear:both" />
              </div>
            <?
          }
        ?>
        </div>


    <?}?>
          <div class="mobile"><?=$side?></div>
          <?if(!empty($arResult['PROPERTIES'])){?>
          <div class="product--props-box">
              <div class="element--props">
                  <?
                      $i = 1;
                      ?><div class="element--properties"><?
                      foreach ($arResult['PROPERTIES'] as $arPropery){
                          if($i > 7) continue;

                          $val = $arPropery['VALUE'];

                          if($val && $arPropery['SORT'] >= 1000 && !in_array($arPropery['CODE'], $excludeProperies)){
                              if(is_array($val)){
                                  $val = implode(', ',$val);
                              }

                              if ($i == 1){
                                  ?><div class="element--property-title">Характеристики:</div><?
                              }

                              ?>
                              <div class="element--property">
                                    <span class="name"><span><?=$arPropery['NAME']?></span><?if($arPropery['HINT']){
                                            ?><div class="asteriks" data-title="<div class='asteriks--box'><?=$arPropery['HINT']?></div>"><svg width="18" height="18"><use xlink:href="#asteriks"></use></svg></div><?
                                        }?></span>
                                  <span class="value"><?=$val?></span>
                              </div>
                              <?
                              $i++;
                          }
                      }
                      ?></div><?

                      if($i > 7){
                          ?><div class="js--props-more --ripple">Все характеристики</div><?
                      }
                  ?>
              </div>
          </div>
          <?}?>
        <? $i = 0; $flag = true; click_single_filter_element($arResult['SKU_STRUCTURE'], $i, $flag); ?>
       <div class="catalog-links">
          <?if(!empty($arResult['RECOMMENDED_ITEMS'])):?><a href="#recommended">Рекомендуемые товары</a><?endif?>
          <?if(!empty($arResult['PROPERTIES']['CERTIFICATIONS']['VALUE'])):?><a href="#sert">Сертификаты</a><?endif;?>
          <?if(!empty($arResult['PROPERTIES']['VIDEO_TEXT']['VALUE'])):?><a href="#video">Видео</a><?endif?>
        </div>
      </div>
      <div class="clearfix"></div>
      </div>
      <?if(!empty($arResult['OFFERS'])):?>
          <div class="inno--text">
        <h2>Возможные комплектации</h2>
        <table class="catalog-element-table">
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

            if(!($arResult["CATALOG_QUANTITY"] > 0) && !($offer["CATALOG_QUANTITY"] > 0) && $USER->IsAuthorized())
              $avaliable = false;
            elseif($arResult["CATALOG_QUANTITY"] > 5 || $offer["CATALOG_QUANTITY"] > 5)
                $manyavaliable = true;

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
            if(!empty($offer['PROPERTIES']['HTML']['VALUE'])):?>
              <tr class="no-hover">
                <?=$offer['PROPERTIES']['HTML']['VALUE']?>
              </tr>
            <?endif;?>

            <tr class="catalog-element-row js--product <?=strstr($offer['PROPERTIES']['CML2_ARTICLE']['VALUE'], $_GET['number']) !== false ? 'catalog-element-row-active' : ''?><?

            if(!is_array($arResult['SPECIAL_OFFERS']))
                $arResult['SPECIAL_OFFERS'] = [];

            if(in_array($offer['ID'],$arResult['SPECIAL_OFFERS']))
                echo 'special-offer';

            ?>" data-id="<?=$offer['ID']?>" data-parentid="<?=$offer['ID']?>" data-row='<?=$offer['ID']?>' data-name="<?=$offer['NAME']?>" data-link="<?=$actualItem['DETAIL_PAGE_URL']?>">
              <td class="table--offer">
                  <div class="table--offer-td">
                      <div class="table--offer-name">
                          <?=$offer['NAME']?>
                      </div>
                      <div class="table--offer-article">
                          <?/*if(!isUserByLaboratory() && $arResult['MORE_PRICE'] && $flagEnablePutInBasket):?>
                              <div class="<?=$flagEnablePutInBasket?"catalog-element-row-price":""?>">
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
                                  <?endif;?>
                              </div>
                          <?endif*/?>
                          <span class="offer--article"><?=$offer['PROPERTIES']['CML2_ARTICLE']['VALUE']?></span>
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
                                  <?endif;?>
                              </div>
                          <?endif?>
                      </div>
                  </div>
              </td>
              <?if($flagEnablePutInBasket):?>
                <td class="catalog-element-order-cell" style="text-align:right">
                    <div class="table--offer-td">
                        <?
                        $offerID = $offer['ID'];
                        $actualOffer = $arResult['ORIGINAL_OFFERS'][$offerID];
                        ?>
                        <div class="sku--form js--product" data-id="<?=$offerID?>" data-name="<?=$actualOffer['NAME']?>" data-link="<?=$actualItem['DETAIL_PAGE_URL']?>">
                            <div class="item--price-box">
                                <?
                                //Цена
                                $frame = new \Bitrix\Main\Page\FrameHelper("product-price-" . $offerID);
                                $frame->begin();
                                echo \Rest\Catalog\Item::getPriceHTML($actualOffer, true,true);
                                $frame->beginStub();
                                //заглушка
                                $frame->end();
                                ?>
                            </div>
                            <div class="item--quantity-box">
                                <?
                                $frame = new \Bitrix\Main\Page\FrameHelper("product-status-" . $offerID);
                                $frame->begin();
                                echo \Rest\Catalog\Item::getQuantityHTML($actualOffer, true);
                                $frame->beginStub();
                                //заглушка
                                $frame->end();?>
                            </div>
                            <div class="item--footer"><?
                                //Кнопка покупки
                                $frame = new \Bitrix\Main\Page\FrameHelper("product-price-" . $offerID);
                                $frame->begin();
                                echo \Rest\Catalog\Item::getToBasketHTML($actualOffer, true);
                                $frame->beginStub();
                                //заглушка
                                $frame->end();
                                ?>
                            </div>
                        </div>
                      <?
                      //Кнопка покупки
                      /*$frame = new \Bitrix\Main\Page\FrameHelper("product-price-" . $offer['ID']);
                      $frame->begin();
                      echo \Rest\Catalog\Item::getToBasketHTML($offer);
                      $frame->beginStub();
                      //заглушка
                      $frame->end();*/
                      /*?>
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
                      <?endif;
                        */?>
                    </div>
                </td>
              <?else:?>
                  <td class="catalog-element-order-cell" style="text-align:right"></td>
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
          </div>
        <div id="element--description"></div>
        <?if((isset($arResult['PROPERTIES']['FULL_DETAIL_TEXT']) && isset($arResult['PROPERTIES']['FULL_DETAIL_TEXT']['VALUE']) && isset($arResult['PROPERTIES']['FULL_DETAIL_TEXT']['VALUE']['TEXT'])) || !empty($arResult['PROPERTIES']['SEO_BOTTOM_TEXT']['~VALUE']['TEXT'])){?>
            <div class="detail--text inno--text">
               <h2>Описание</h2>
                <?php
                   if(isset($arResult['PROPERTIES']['FULL_DETAIL_TEXT']) && isset($arResult['PROPERTIES']['FULL_DETAIL_TEXT']['VALUE'])
                        && isset($arResult['PROPERTIES']['FULL_DETAIL_TEXT']['VALUE']['TEXT'])){
                        echo htmlspecialcharsBack($arResult['PROPERTIES']['FULL_DETAIL_TEXT']['VALUE']['TEXT']);
                   }

                   if(!empty($arResult['PROPERTIES']['SEO_BOTTOM_TEXT']['~VALUE']['TEXT'])){
                       ?><?=$arResult['PROPERTIES']['SEO_BOTTOM_TEXT']['~VALUE']['TEXT']?><?
                   }

               ?>
            </div>
        <?}?>
        <?if(!empty($arResult['~DETAIL_TEXT'])):?>
            <div class="detail--text inno--text">
                <h2>Общие характеристики</h2>
                <?=$arResult['~DETAIL_TEXT']?>
            </div>
        <?endif;?>
        <?if($hasProps){?>
            <div class="product--props-box product--props-full">
                <h2>Все характеристики</h2>
                <div class="element--props">
                    <?
                     ?><div class="element--properties"><?
                    foreach ($arResult['PROPERTIES'] as $arPropery){

                        $val = $arPropery['VALUE'];

                        if($val && $arPropery['SORT'] >= 1000 && !in_array($arPropery['CODE'], $excludeProperies)){
                            if(is_array($val)){
                                $val = implode(', ',$val);
                            }
                            ?>
                            <div class="element--property">
                                    <span class="name"><span><?=$arPropery['NAME']?></span><?if($arPropery['HINT']){
                                            ?><div class="asteriks" data-title="<div class='asteriks--box'><?=$arPropery['HINT']?></div>"><svg width="18" height="18"><use xlink:href="#asteriks"></use></svg></div><?
                                        }?></span>
                                <span class="value"><?=$val?></span>
                            </div>
                            <?
                        }
                    }
                    ?></div><?

                    if($i > 7){
                        ?><div class="js--props-more --ripple">Все характеристики</div><?
                    }
                    ?>
                </div>
            </div>
        <?}?>
    </div>
    <?
    if($side){
    ?>
    <div class="item--side-box">
        <?=$side?>
    </div>
    <?}?>
</div>
<?if(!empty($arResult['RECOMMENDED_ITEMS'])):?>
    <div class="catalog-element-recommend">
        <a name="recommended"></a>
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
        <a name="recommended"></a>
        <?
        foreach($arResult['RELATED_ITEMS'] as $group_name => $arItems):?>
            <h3 class="recommend-group-title"><?=$group_name?></h3>
            <div class="bar-group">
                <?
                if(!empty($arItems['items'])){
                    $GLOBALS['arrSub'] = [];
                    $GLOBALS['arrSub']['ID'] = $arItems['items'];
                    $APPLICATION->IncludeComponent(
                        "bitrix:catalog.section",
                        "inno",
                        array(
                            "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                            "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                            "ELEMENT_SORT_FIELD" => $arParams["ELEMENT_SORT_FIELD"],
                            "ELEMENT_SORT_ORDER" => $arParams["ELEMENT_SORT_ORDER"],
                            "ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
                            "ELEMENT_SORT_ORDER2" => $arParams["ELEMENT_SORT_ORDER2"],
                            "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
                            "PROPERTY_CODE_MOBILE" => $arParams["LIST_PROPERTY_CODE_MOBILE"],
                            "META_KEYWORDS" => $arParams["LIST_META_KEYWORDS"],
                            "META_DESCRIPTION" => $arParams["LIST_META_DESCRIPTION"],
                            "BROWSER_TITLE" => $arParams["LIST_BROWSER_TITLE"],
                            "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
                            "INCLUDE_SUBSECTIONS" => $arParams["INCLUDE_SUBSECTIONS"],
                            "BASKET_URL" => $arParams["BASKET_URL"],
                            "ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
                            "PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
                            "SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
                            "PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
                            "PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
                            "FILTER_NAME" => 'arrSub',
                            "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                            "CACHE_TIME" => $arParams["CACHE_TIME"],
                            "CACHE_FILTER" => $arParams["CACHE_FILTER"],
                            "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                            "SET_TITLE" => $arParams["SET_TITLE"],
                            "MESSAGE_404" => $arParams["~MESSAGE_404"],
                            "SET_STATUS_404" => $arParams["SET_STATUS_404"],
                            "SHOW_404" => $arParams["SHOW_404"],
                            "FILE_404" => $arParams["FILE_404"],
                            "DISPLAY_COMPARE" => $arParams["USE_COMPARE"],
                            "PAGE_ELEMENT_COUNT" => $arParams["PAGE_ELEMENT_COUNT"],
                            "LINE_ELEMENT_COUNT" => $arParams["LINE_ELEMENT_COUNT"],
                            "PRICE_CODE" => $arParams["~PRICE_CODE"],
                            "USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
                            "SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],

                            "PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
                            "USE_PRODUCT_QUANTITY" => $arParams['USE_PRODUCT_QUANTITY'],
                            "ADD_PROPERTIES_TO_BASKET" => (isset($arParams["ADD_PROPERTIES_TO_BASKET"]) ? $arParams["ADD_PROPERTIES_TO_BASKET"] : ''),
                            "PARTIAL_PRODUCT_PROPERTIES" => (isset($arParams["PARTIAL_PRODUCT_PROPERTIES"]) ? $arParams["PARTIAL_PRODUCT_PROPERTIES"] : ''),
                            "PRODUCT_PROPERTIES" => (isset($arParams["PRODUCT_PROPERTIES"]) ? $arParams["PRODUCT_PROPERTIES"] : []),

                            "DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
                            "DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
                            "PAGER_TITLE" => $arParams["PAGER_TITLE"],
                            "PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
                            "PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
                            "PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
                            "PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
                            "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
                            "PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
                            "PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
                            "PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
                            "LAZY_LOAD" => $arParams["LAZY_LOAD"],
                            "MESS_BTN_LAZY_LOAD" => $arParams["~MESS_BTN_LAZY_LOAD"],
                            "LOAD_ON_SCROLL" => $arParams["LOAD_ON_SCROLL"],

                            "OFFERS_CART_PROPERTIES" => (isset($arParams["OFFERS_CART_PROPERTIES"]) ? $arParams["OFFERS_CART_PROPERTIES"] : []),
                            "OFFERS_FIELD_CODE" => $arParams["LIST_OFFERS_FIELD_CODE"],
                            "OFFERS_PROPERTY_CODE" => (isset($arParams["LIST_OFFERS_PROPERTY_CODE"]) ? $arParams["LIST_OFFERS_PROPERTY_CODE"] : []),
                            "OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
                            "OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
                            "OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
                            "OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
                            "OFFERS_LIMIT" => (isset($arParams["LIST_OFFERS_LIMIT"]) ? $arParams["LIST_OFFERS_LIMIT"] : 0),

                            "SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
                            "SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
                            "SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
                            "DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["element"],
                            "USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
                            'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                            'CURRENCY_ID' => $arParams['CURRENCY_ID'],
                            'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
                            'HIDE_NOT_AVAILABLE_OFFERS' => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],

                            'LABEL_PROP' => $arParams['LABEL_PROP'],
                            'LABEL_PROP_MOBILE' => $arParams['LABEL_PROP_MOBILE'],
                            'LABEL_PROP_POSITION' => $arParams['LABEL_PROP_POSITION'],
                            'ADD_PICT_PROP' => $arParams['ADD_PICT_PROP'],
                            'PRODUCT_DISPLAY_MODE' => $arParams['PRODUCT_DISPLAY_MODE'],
                            'PRODUCT_BLOCKS_ORDER' => $arParams['LIST_PRODUCT_BLOCKS_ORDER'],
                            'PRODUCT_ROW_VARIANTS' => $arParams['LIST_PRODUCT_ROW_VARIANTS'],
                            'ENLARGE_PRODUCT' => $arParams['LIST_ENLARGE_PRODUCT'],
                            'ENLARGE_PROP' => isset($arParams['LIST_ENLARGE_PROP']) ? $arParams['LIST_ENLARGE_PROP'] : '',
                            'SHOW_SLIDER' => $arParams['LIST_SHOW_SLIDER'],
                            'SLIDER_INTERVAL' => isset($arParams['LIST_SLIDER_INTERVAL']) ? $arParams['LIST_SLIDER_INTERVAL'] : '',
                            'SLIDER_PROGRESS' => isset($arParams['LIST_SLIDER_PROGRESS']) ? $arParams['LIST_SLIDER_PROGRESS'] : '',

                            'OFFER_ADD_PICT_PROP' => $arParams['OFFER_ADD_PICT_PROP'],
                            'OFFER_TREE_PROPS' => (isset($arParams['OFFER_TREE_PROPS']) ? $arParams['OFFER_TREE_PROPS'] : []),
                            'PRODUCT_SUBSCRIPTION' => $arParams['PRODUCT_SUBSCRIPTION'],
                            'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'],
                            'DISCOUNT_PERCENT_POSITION' => $arParams['DISCOUNT_PERCENT_POSITION'],
                            'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'],
                            'SHOW_MAX_QUANTITY' => $arParams['SHOW_MAX_QUANTITY'],
                            'MESS_SHOW_MAX_QUANTITY' => (isset($arParams['~MESS_SHOW_MAX_QUANTITY']) ? $arParams['~MESS_SHOW_MAX_QUANTITY'] : ''),
                            'RELATIVE_QUANTITY_FACTOR' => (isset($arParams['RELATIVE_QUANTITY_FACTOR']) ? $arParams['RELATIVE_QUANTITY_FACTOR'] : ''),
                            'MESS_RELATIVE_QUANTITY_MANY' => (isset($arParams['~MESS_RELATIVE_QUANTITY_MANY']) ? $arParams['~MESS_RELATIVE_QUANTITY_MANY'] : ''),
                            'MESS_RELATIVE_QUANTITY_FEW' => (isset($arParams['~MESS_RELATIVE_QUANTITY_FEW']) ? $arParams['~MESS_RELATIVE_QUANTITY_FEW'] : ''),
                            'MESS_BTN_BUY' => (isset($arParams['~MESS_BTN_BUY']) ? $arParams['~MESS_BTN_BUY'] : ''),
                            'MESS_BTN_ADD_TO_BASKET' => (isset($arParams['~MESS_BTN_ADD_TO_BASKET']) ? $arParams['~MESS_BTN_ADD_TO_BASKET'] : ''),
                            'MESS_BTN_SUBSCRIBE' => (isset($arParams['~MESS_BTN_SUBSCRIBE']) ? $arParams['~MESS_BTN_SUBSCRIBE'] : ''),
                            'MESS_BTN_DETAIL' => (isset($arParams['~MESS_BTN_DETAIL']) ? $arParams['~MESS_BTN_DETAIL'] : ''),
                            'MESS_NOT_AVAILABLE' => $arParams['~MESS_NOT_AVAILABLE'] ?? '',
                            'MESS_NOT_AVAILABLE_SERVICE' => $arParams['~MESS_NOT_AVAILABLE_SERVICE'] ?? '',
                            'MESS_BTN_COMPARE' => (isset($arParams['~MESS_BTN_COMPARE']) ? $arParams['~MESS_BTN_COMPARE'] : ''),

                            'USE_ENHANCED_ECOMMERCE' => (isset($arParams['USE_ENHANCED_ECOMMERCE']) ? $arParams['USE_ENHANCED_ECOMMERCE'] : ''),
                            'DATA_LAYER_NAME' => (isset($arParams['DATA_LAYER_NAME']) ? $arParams['DATA_LAYER_NAME'] : ''),
                            'BRAND_PROPERTY' => (isset($arParams['BRAND_PROPERTY']) ? $arParams['BRAND_PROPERTY'] : ''),

                            'TEMPLATE_THEME' => (isset($arParams['TEMPLATE_THEME']) ? $arParams['TEMPLATE_THEME'] : ''),
                            "ADD_SECTIONS_CHAIN" => "N",
                            'ADD_TO_BASKET_ACTION' => $basketAction,
                            'SHOW_CLOSE_POPUP' => isset($arParams['COMMON_SHOW_CLOSE_POPUP']) ? $arParams['COMMON_SHOW_CLOSE_POPUP'] : '',
                            'COMPARE_PATH' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['compare'],
                            'COMPARE_NAME' => $arParams['COMPARE_NAME'],
                            'USE_COMPARE_LIST' => 'Y',
                            'BACKGROUND_IMAGE' => (isset($arParams['SECTION_BACKGROUND_IMAGE']) ? $arParams['SECTION_BACKGROUND_IMAGE'] : ''),
                            'COMPATIBLE_MODE' => (isset($arParams['COMPATIBLE_MODE']) ? $arParams['COMPATIBLE_MODE'] : ''),
                            'DISABLE_INIT_JS_IN_COMPONENT' => (isset($arParams['DISABLE_INIT_JS_IN_COMPONENT']) ? $arParams['DISABLE_INIT_JS_IN_COMPONENT'] : ''),

                            'SHOW_ALL_WO_SECTION' => 'Y'
                        ),
                        $component
                    );
                }
                ?>
                <?/*foreach ($arItems['items'] as $arItem):?>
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
          <?endforeach*/?>

                <?
                if(!empty($arItems['sections'])):
                    ?>
                    <div class="sub--section-list section-list-bars">
                        <?foreach ($arItems["sections"] as $section) {?>
                            <a href="<?=$section["SECTION_PAGE_URL"]?>" class="sub--section">
                                <span><?=mb_strtolower($section["NAME"])?></span>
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
        <a href="<?=CFile::GetPath($value);?>"  class="fancybox" rel="certifications"><img src="<?=$file['src']?>" /></a>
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

