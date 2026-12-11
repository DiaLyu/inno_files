<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?/** @var array $arResult */
/** @var array $arParams */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

if (!empty($arResult)) {

    ?><svg style="display: none">
        <symbol id="svg--catalog-arrow" viewBox="0 0 9 16">
            <path d="M0.558594 14.9999C0.558827 14.7347 0.664337 14.4805 0.851927 14.2932L5.96659 9.17852C6.12141 9.02375 6.24421 8.83999 6.328 8.63776C6.41178 8.43552 6.4549 8.21876 6.4549 7.99985C6.4549 7.78094 6.41178 7.56418 6.328 7.36194C6.24421 7.1597 6.12141 6.97595 5.96659 6.82118L0.858594 1.70985C0.676436 1.52125 0.575641 1.26864 0.57792 1.00645C0.580198 0.744251 0.685367 0.493438 0.870775 0.30803C1.05618 0.122622 1.307 0.0174529 1.56919 0.0151745C1.83139 0.0128961 2.08399 0.113691 2.27259 0.295849L7.38059 5.40318C8.06742 6.09136 8.45316 7.02391 8.45316 7.99618C8.45316 8.96845 8.06742 9.90101 7.38059 10.5892L2.26593 15.7039C2.12627 15.8436 1.94836 15.9388 1.75463 15.9776C1.56089 16.0163 1.36003 15.9968 1.17739 15.9215C0.99474 15.8462 0.838494 15.7184 0.728366 15.5544C0.618238 15.3904 0.559162 15.1974 0.558594 14.9999Z" />
        </symbol>
    </svg><?php
    ?><div class="hM">
    <?php
    $menuRecursive = function ($items, $level = 1) use ($arParams, $arResult, &$menuRecursive) {

        if(!is_array($items))
            $items = [];

        $items = array_values($items);

        if (sizeof($items) > 0) {

            //if($level != 3){
            ?><ul class="scroll--y"><?php
            $selector = 'li';
            /*}else{
                ?><div class="menu--mega"><?php
                $selector = 'div';
            }*/

            foreach ($items as $arItem) {
                $cssClasses = [];
                $isParent = $arItem['ITEMS'] ? true : false;
                $svg = $showMore = $preLink = '';

                if ($arItem['SELECTED']) $cssClasses[] = '--active';

                if ($arItem['PARAMS']['class']) $cssClasses[] = $arItem['PARAMS']['class'];

                if ($isParent) $cssClasses[] = 'is--parent';

                if($arItem['TEXT'] == 'Каталог') {
                    $svg = '<svg class="pre--icon"><use xlink:href="#svg--catalog"></use></svg>';
                    $cssClasses[] = 'header__catalog-title';
                }

                $cssClasses[] = 'level--' . $level;

                $img = $level == 1 && $arItem['PARAMS']['DETAIL_PICTURE'] ?: $arItem['PARAMS']['PICTURE'];

                if($level == 3 && !$img)
                    $img = $GLOBALS['OPT']['BLANK'];

                if ($level == 3) $cssClasses[] = 'mega--item';

                if ($level == 4) $preLink = '- ';

                if($level == 3 && count((array)$arItem['ITEMS']) > 3) {
                    $cssClasses[] = 'menu--many';
                    $showMore = '<span class="menu--show-all"><span>Показать все</span></span>';
                }

                if ($arItem['SELECTED'] && isset($arItem['ITEMS'])) {
                    ?><<?=$selector?> class="<?=implode(' ', $cssClasses) ?>">
                    <a href="javascript:void(0)"><?=$svg?><?
                    if($img) echo '<span class="menu--picture"><img src="' . $img . '" class="menu--picture" /></span>';
                    ?><span class="menu--name">
                    <?=$preLink?>
                    <?=$arItem['TEXT']?>
                    <?if ($isParent){
                        ?><svg><use xlink:href="#svg--catalog-arrow" x="0" y="0"></use></svg><?
                    }?>
                    </span><?
                    ?></a><?
                $menuRecursive($arItem['ITEMS'], $arItem['PARAMS']['DEPTH_LEVEL'] + 1) ?>
                    <?=$showMore;?>
                    </<?=$selector?>><?php
                } else {
                    ?><<?=$selector?> class="<?=implode(' ', $cssClasses) ?>">
                    <a href="<?php echo $arItem['LINK'] ?>"><?=$svg?><?
                    if($img) echo '<span class="menu--picture"><img src="' . $img . '" class="menu--picture" /></span>';
                    ?><span class="menu--name">
                    <?=$preLink?>
                    <?=$arItem['TEXT']?>
                    <?if ($isParent){
                        ?><svg><use xlink:href="#svg--catalog-arrow" x="0" y="0"></use></svg><?
                    }?>
                    </span><?
                    ?></a><?
                $menuRecursive($arItem['ITEMS'], $arItem['PARAMS']['DEPTH_LEVEL'] + 1) ?>
                    <?=$showMore;?>
                    </<?=$selector?>><?php
                }

            }
            //if($level != 3){
            ?></ul><?
            /*}else{
                ?></div><?
            }*/
        }

    };

    $menuRecursive($arResult);

    ?></div>
    <?
}?>


