<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?/** @var array $arResult */
/** @var array $arParams */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

if (!empty($arResult)) {
    ?><div class="header--vertical-menu">
        <div id="v--vertical">
            <?php
            $menuRecursive = function ($items, $level = 1) use ($arParams, $arResult, &$menuRecursive) {

                $items = is_array($items) ? array_values($items) : [];

                if (sizeof($items) > 0) {
                    ?><ul><?php
                    foreach ($items as $arItem) {
                        $cssClasses = [];
                        $isParent = $arItem['ITEMS'] ? true : false;

                        if ($arItem['SELECTED']) $cssClasses[] = '--active';

                        if ($arItem['PARAMS']['class']) $cssClasses[] = $arItem['PARAMS']['class'];

                        if ($isParent) $cssClasses[] = 'is--parent';

                        $cssClasses[] = 'level--' . $level;

                        if ($arItem['SELECTED'] && isset($arItem['ITEMS'])) {
                            ?><li class="<?=implode(' ', $cssClasses) ?>">
                                <a href="<?php echo $arItem['LINK'] ?>"><?
                                    if($arItem['PARAMS']['PICTURE']) echo '<img src="' . $arItem['PARAMS']['PICTURE'] . '" class="menu--picture" />';
                                        echo $arItem['TEXT'];
                                ?></a><?
                                if ($isParent){
                                    ?><div class="svg--menu-arrow"><svg width="16" height="16"><use xlink:href="#svg--menu-arrow" x="0" y="0"></use></svg></div><?
                                }
                                $menuRecursive($arItem['ITEMS'], $arItem['PARAMS']['DEPTH_LEVEL'] + 1) ?>
                            </li><?php
                        } else {
                            ?><li class="<?=implode(' ', $cssClasses) ?>">
                                <a href="<?php echo $arItem['LINK'] ?>"><?
                                    if($arItem['PARAMS']['PICTURE']) echo '<img src="' . $arItem['PARAMS']['PICTURE'] . '" class="menu--picture" />';
                                        echo $arItem['TEXT'];
                                ?></a><?
                                if ($isParent){
                                    ?><div class="svg--menu-arrow"><svg width="16" height="16"><use xlink:href="#svg--menu-arrow" x="0" y="0"></use></svg></div><?
                                }
                                $menuRecursive($arItem['ITEMS'], $arItem['PARAMS']['DEPTH_LEVEL'] + 1) ?>
                            </li><?php
                        }
                    }
                    ?></ul><?php
                }

            };

            $menuRecursive($arResult);
            ?>
        </div>
    </div><?
}?>


