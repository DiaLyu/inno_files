<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

if(!function_exists('printSubItems')){
    function printSubItems($arItems)
    {
        ?><div class="menu--sub"><?php
        foreach ($arItems as $arItem){
            ?><a href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a><?
        }
        ?></div><?
    }
}

if (!empty($arResult)){
    ?><ul class="top--sub-menu"><?
        foreach($arResult as $arItem){
            $sub = count((array)$arItem['ITEMS']) > 0 ? true : false;

            if($arItem["SELECTED"] == 1){
                ?><li class="selected <?=$arItem['PARAMS']['EXT_CLASS'] ? : ''?> <?=$arItem['TEXT'] == 'Акции' ? '--red' : ''?> <?=$sub ? 'menu--parent' : ''?>">
                    <a href="<?=$arItem["LINK"]?>" class="selected">
                        <?if($arItem['PARAMS']['ICON_FILE']){
                            echo \Rest\Image\Image::showIconSvg($arItem['PARAMS']['ICON_FILE'], 'svg--fill');
                        }?>
                        <span><?=$arItem['TEXT'] == 'Акции' ? '% ' : ''?><?=$arItem["TEXT"]?></span>
                        <?if ($sub){
                            echo \Rest\Image\Image::showIconSvg( SITE_TEMPLATE_PATH . '/img/svg/arrow--down.svg','fill');
                        }?>
                    </a><?
                    if ($sub){
                        printSubItems($arItem['ITEMS']);
                    }
                ?>
                </li><?
            }else {
                ?><li class="<?=$arItem['PARAMS']['EXT_CLASS'] ? : ''?> <?=$arItem['TEXT'] == 'Акции' ? '--red' : ''?> <?=$sub ? 'menu--parent' : ''?>">
                    <a href="<?=$arItem["LINK"]?>">
                        <?if($arItem['PARAMS']['ICON_FILE']){
                            echo \Rest\Image\Image::showIconSvg($arItem['PARAMS']['ICON_FILE'], 'svg--fill');
                        }?>
                        <span><?=$arItem['TEXT'] == 'Акции' ? '% ' : ''?><?=$arItem["TEXT"]?></span>
                        <?if ($sub){
                            echo \Rest\Image\Image::showIconSvg( SITE_TEMPLATE_PATH . '/img/svg/arrow--down.svg','fill');
                        }?>
                    </a>
                    <?
                    if ($sub){
                        printSubItems($arItem['ITEMS']);
                    }
                ?>
                </li>
            <?}
        }
    ?></ul><?
}?>