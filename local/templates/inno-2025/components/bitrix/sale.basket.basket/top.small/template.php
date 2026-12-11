<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
    $allQuantity = 0;
    $basketProductsIDS = [];
    foreach ($arResult["ITEMS"]["AnDelCanBuy"] as $row) {
        $allQuantity += $row["QUANTITY"];
        $basketProductsIDS[] = $row['PRODUCT_ID'];
    }
    $arResult["allSum_FORMATED"] = str_replace(" руб.","₽",$arResult["allSum_FORMATED"]);


    if($USER->IsAuthorized()):
?>
<script>
    basketProductsIDS = <?=json_encode($basketProductsIDS)?>;
    $(function(){
        $(basketProductsIDS).each(function(k,id){
            $("a[data-id="+id+"]:not(.js-filter-sku)").css("background","#40bd43").css("color","white").css("border-color","#40bd43");
        });
    });
</script>
<a href="/personal/cart/" class="header-contacts__cart link-underline"><span
            class="header-contacts__text-cart-clear">
        <?if($allQuantity>0):?>

            <?=$allQuantity?>
            <?if(!isUserByLaboratory()):?>
                <?=num_word($allQuantity,['товар','товара','товаров'],0)?> на сумму <nobr><?=$arResult["allSum_FORMATED"]?></nobr>
            <?else:?>
                товара добавлено в корзину.
            <?endif?>
        <?else:?>
            В корзине пока ничего нет
        <?endif;?>
    </span>
</a>
<?php
    else:
?>
<a href="/personal/cart/" class="header-contacts__cart link-underline"><span
            class="header-contacts__text-cart-clear">
            В корзине пока ничего нет
    </span>
</a>
<?php
    endif;

function num_word($value, $words, $show = true)
{
    $num = $value % 100;
    if ($num > 19) {
        $num = $num % 10;
    }

    $out = ($show) ?  $value . ' ' : '';
    switch ($num) {
        case 1:  $out .= $words[0]; break;
        case 2:
        case 3:
        case 4:  $out .= $words[1]; break;
        default: $out .= $words[2]; break;
    }

    return $out;
}
