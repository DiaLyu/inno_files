<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>

<?if (!empty($arResult)):?>
<ul class="d-none d-md-block">
    <?$arGroups = $USER->GetUserGroupArray();
    if(in_array(48,$arGroups)):
    ?>
        <li><a href="/catalog/reklamno_informatsionnye_materialy/">Рекламно-информационные материалы</a>
    <?endif;?>
<?
$previousLevel = 0;
foreach ($arResult as $arItem):
    // закрываем открытые <ul></li> при переходе на менее глубокий уровень
    if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):
        echo str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));
    endif;

    // достаём цвет из UF-поля раздела (проверьте фактический путь через var_dump)
    $sectionColor = "";
    if (!empty($arItem["MENU_COLOR"])) {
        $sectionColor = $arItem["MENU_COLOR"];
    } elseif (!empty($arItem["PARAMS"]["MENU_COLOR"])) {
        $sectionColor = $arItem["PARAMS"]["MENU_COLOR"];
    }

    // раздел, у которого есть дети 3-го уровня — оформляем как "супер-подменю"
    $isSubmenuBlock = ($arItem["IS_PARENT"] && $arItem["DEPTH_LEVEL"] >= 2);

    $liClass = array();
    if ($isSubmenuBlock) {
        $liClass[] = "catalog-menu__submenu";
        if ($sectionColor !== "") {
            $liClass[] = "catalog-menu__item-" . $sectionColor;
        }
        if ($arItem["SELECTED"]) {
            $liClass[] = "selected";
        }
    }
    $liClassAttr = $liClass ? ' class="' . implode(" ", $liClass) . '"' : '';?>
    
    <?if ($arItem["IS_PARENT"]):?>
        <li<?=$liClassAttr?>><a href="<?=$arItem["LINK"]?>"><?=mb_strtoupper(mb_substr($arItem["TEXT"], 0, 1)) . mb_strtolower(mb_substr($arItem["TEXT"], 1));?></a>
            <ul>
                <?if ($isSubmenuBlock):?>
                    <li class="catalog-menu__submenu-header">
                        <?=mb_strtoupper(mb_substr($arItem["TEXT"], 0, 1)) . mb_strtolower(mb_substr($arItem["TEXT"], 1));?>
                    </li>
                <?endif;?>
    <?else:?>
        <li><a href="<?=$arItem["LINK"]?>" <?= $arItem["SELECTED"] ? 'class="selected"': ''?>><?=mb_strtoupper(mb_substr($arItem["TEXT"], 0, 1)) . mb_strtolower(mb_substr($arItem["TEXT"], 1));?></a></li>
    <?endif;?>
<?
    $previousLevel = $arItem["DEPTH_LEVEL"];
endforeach;

if ($previousLevel > 1):
    echo str_repeat("</ul></li>", ($previousLevel - 1));
endif;
?>

</ul>
<?endif;?>