<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?php if($arResult['NAME']){?>
<div class="vacancies__wrapper">
    <?if($arResult['PROPERTIES']['STAVKA']['VALUE']){?>
        <p class="vacancies__income"><?=$arResult['PROPERTIES']['STAVKA']['VALUE']?></p>
    <?}?>

    <?if($arResult['PROPERTIES']['METRO']['VALUE']){?>
        <p class="vacancies__metro" style="--color:<?=$arResult['PROPERTIES']['METRO_COLOR']['VALUE_XML_ID'] ?: '#000'?>"><?=$arResult['PROPERTIES']['METRO']['VALUE']?></p>
    <?}?>

    <?if(
        $arResult['PROPERTIES']['PAYMENTS']['VALUE']
        || $arResult['PROPERTIES']['EXP']['VALUE']
        || $arResult['PROPERTIES']['FULL_EMP']['VALUE']
        || $arResult['PROPERTIES']['PAPERWORK']['VALUE']
        || $arResult['PROPERTIES']['GRAPH']['VALUE']
        || $arResult['PROPERTIES']['WORK_HOURS']['VALUE']
        || $arResult['PROPERTIES']['FORMAT']['VALUE']
    ){?>
        <div class="vacancies__condition">
            <?if($arResult['PROPERTIES']['PAYMENTS']['VALUE']){?>
                <div class="condition-item">
                    <p>Выплаты:<span><?=$arResult['PROPERTIES']['PAYMENTS']['VALUE']?></span></p>
                </div>
            <?}?>

            <?if($arResult['PROPERTIES']['EXP']['VALUE']){?>
                <div class="condition-item">
                    <p>Опыт работы:<span><?=$arResult['PROPERTIES']['EXP']['VALUE']?></span></p>
                </div>
            <?}?>

            <?if($arResult['PROPERTIES']['FULL_EMP']['VALUE']){?>
                <div class="condition-item">
                    <?if($arResult['PROPERTIES']['FULL_EMP']['VALUE'] == 'Да'){?>
                        <p>Полная занятость</p>
                    <?}else{
                        ?><p>Частичная занятость</p><?
                    }?>
                </div>
            <?}?>

            <?if($arResult['PROPERTIES']['PAPERWORK']['VALUE']){?>
                <div class="condition-item">
                    <p>Оформление:<span><?=$arResult['PROPERTIES']['PAPERWORK']['VALUE']?></span></p>
                </div>
            <?}?>

            <?if($arResult['PROPERTIES']['GRAPH']['VALUE']){?>
                <div class="condition-item">
                    <p>График:<span><?=$arResult['PROPERTIES']['GRAPH']['VALUE']?></span></p>
                </div>
            <?}?>

            <?if($arResult['PROPERTIES']['WORK_HOURS']['VALUE']){?>
                <div class="condition-item">
                    <p>Рабочие часы:<span><?=$arResult['PROPERTIES']['WORK_HOURS']['VALUE']?></span></p>
                </div>
            <?}?>

            <?if($arResult['PROPERTIES']['FORMAT']['VALUE']){?>
                <div class="condition-item">
                    <p>Формат работы:<span><?=$arResult['PROPERTIES']['FORMAT']['VALUE']?></span></p>
                </div>
            <?}?>
        </div>
    <?}?>

    <?if(isset($arResult['PROPERTIES']['RESPONSIBILITIES']['~VALUE']['TEXT'])){?>
        <div class="vacancies__list">
            <h4>Обязанности</h4>
            <?=$arResult['PROPERTIES']['RESPONSIBILITIES']['~VALUE']['TEXT']?>
        </div>
    <?}?>
    <?if(isset($arResult['PROPERTIES']['REQUIREMENTS']['~VALUE']['TEXT'])){?>
        <div class="vacancies__list">
            <h4>Требования</h4>
            <?=$arResult['PROPERTIES']['REQUIREMENTS']['~VALUE']['TEXT']?>
        </div>
    <?}?>
</div>
<?php }?>