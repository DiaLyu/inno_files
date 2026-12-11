<?php
function filter_options ($arResult, $arSKUs, &$sku_counter, &$max_depth) {
    foreach ($arSKUs as $key => $arSKU) {
        ?>
        <li>
            <a class="js-set-sku-<?=$sku_counter;?><?if($arSKU == $arResult['ARTICLE_NUMBER']) {echo ' active js-get-number';}?>"
               href="#"
               data-image=""
               data-sku-id="<?=$arSKU?>"
               data-sku-quantity="<?=!is_array($arSKU)?$arResult['SKU_QUANTITY'][$arSKU]:""?>"
               data-price="<?=!is_array($arSKU)?$arResult['SKU_PRICES'][$arSKU]:""?>"
               <?if(!is_array($arResult['SPECIAL_OFFERS']) && $arSKU > 0 && $arResult['SPECIAL_OFFERS'][$arSKU]):?>data-spec-price="yes"<?endif;?>
               data-img-url='<?if(!is_array($arSKU) && !empty($arResult['ELEMENT_IMAGE'][$arSKU])) {echo $arResult['ELEMENT_IMAGE'][$arSKU];}?>'><?=$key?></a>
            <? if(is_array($arSKU)) {
                $sku_counter++;
                if ($sku_counter > $max_depth) $max_depth = $sku_counter;?>
                <ul>
                    <? filter_options($arResult, $arSKU, $sku_counter, $max_depth); ?>
                </ul>
                <? $sku_counter--;
            }?>
        </li>
    <?}
}

function click_single_filter_element ($arSKUs, &$i, &$flag) {
    foreach ($arSKUs as $key => $arSKU) {
        if($flag) {
            if ($i > 0) {?>
                <script>
                    $(function(){
                        $('.sku-filter-bottom-content-<?=$i - 1?>').find('.js-set-sku-<?=$i?>').eq(0).click();
                    });
                </script>
            <?} else {?>
                <script>
                    $(function(){
                        $('.js-set-sku-<?=$i?>').eq(0).click();
                    });
                </script>
            <?}
            if(is_array($arSKU)) {
                $i++;
                click_single_filter_element($arSKU,$i,$flag);
            } else {
                $flag = false;
            }
        }
    }
}


function array_keys_multisort($array){
    ksort($array);

    foreach($array as $key => $val){
        if(is_array($val) && !in_array($key,settings::$ELEMENT_PROP_STRUCTURE_SORT_BY_SORT)){
            $array[$key] = array_keys_multisort($val);
        }
    }
    return $array;
}
