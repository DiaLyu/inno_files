<?php
if(!empty($arResult['ITEMS'])){
    $arResult['HAS_ELEMENTS'] = true;
}

$q = new \Bitrix\Main\Entity\Query(\Bitrix\Iblock\SectionTable::getEntity());
$q  ->setOrder(['SORT' => 'ASC'])
    ->setSelect([
        'CODE',
        'NAME',
        'ID',
        'DEPTH_LEVEL',
        'IBLOCK_SECTION_ID',
        'PICTURE',
        'DESCRIPTION',
        //'countElements',
    ])
    ->setFilter(['ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y', 'IBLOCK_ID' => $arParams['IBLOCKS'], '<=DEPTH_LEVEL' => 2, ])
;
$rsSection = $q->exec();

while ($arSection = $rsSection->fetch()) {
    $arResult['SECTIONS'][$arSection['ID']] = $arSection;
}

if(!empty($arResult['SECTIONS'])){
    foreach ($arResult['ITEMS'] as $k => $arItem){
        $id = $arItem['IBLOCK_SECTION_ID'];

        if(!empty($arResult['SECTIONS'][$id])){
            $arResult['HAS_ELEMENTS'] = true;
            $arResult['SECTIONS'][$id]['ITEMS'][] = $arItem;
            unset($arResult['ITEMS'][$k]);
        }
    }
}
