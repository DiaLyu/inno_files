<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>
<ul class="left-menu">
<?
foreach($arResult as $arItem):
	if($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1) 
		continue;

    $target = '';
    if($arItem['PARAMS']['target'])
        $target = ' target="' . $arItem['PARAMS']['target'] . '"';
?>
	<?if($arItem["SELECTED"]):?>
		<li<?=$arItem['PARAMS']['EXT_CLASS'] ? ' class="' . $arItem['PARAMS']['EXT_CLASS'] . '"' : ''?>>
            <a href="<?=$arItem["LINK"]?>" class="selected" <?=$target?>>
                <?if($arItem['TEXT'] == 'Inno Education'){
                    echo '<svg width="24" height="20"><use xlink:href="#education" x="0" y="0"></use></svg>';
                }

                if($arItem['TEXT'] == 'Каталог'){
                    echo '<svg width="18" height="16"><use xlink:href="#catalog" x="0" y="0"></use></svg>';
                }?>
                <span><?=$arItem["TEXT"]?></span>
            </a>
        </li>
	<?else:?>
		<li<?=$arItem['PARAMS']['EXT_CLASS'] ? ' class="' . $arItem['PARAMS']['EXT_CLASS'] . '"' : ''?>>
            <a href="<?=$arItem["LINK"]?>" <?=$target?>>
                <?if($arItem['TEXT'] == 'Inno Education'){
                    echo '<svg width="24" height="20"><use xlink:href="#education" x="0" y="0"></use></svg>';
                }

                if($arItem['TEXT'] == 'Каталог'){
                    echo '<svg width="18" height="16"><use xlink:href="#catalog" x="0" y="0"></use></svg>';
                }?>
                <span><?=$arItem["TEXT"]?></span>
            </a>
        </li>
	<?endif?>
	
<?endforeach?>
</ul>
<?endif?>