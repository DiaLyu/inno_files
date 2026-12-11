<?php
//Экспорт в xlsx товаров для сравнения с 1С
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

require_once (__DIR__ . '/SimpleXLSXGen.php');

\Bitrix\Main\Loader::includeModule('iblock');

function getTp($ID)
{
    $elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('offers');

    $date = new \Bitrix\Main\Type\DateTime();

    $query = new \Bitrix\Main\Entity\Query($elementsEntity);

    $query
        ->setFilter([
            'ACTIVE' => 'Y',
            'ID' => $ID,
        ])
        ->setSelect([
            'ID',
            'NAME',
            'XML_ID',

            'TP_' => 'CML2_ARTICLE',
        ]);

    $result = $query->exec();

    while ($el = $result->fetch()) {
        $ID = $el['ID'];

        $arResult[$ID]['ID'] = $ID;
        $arResult[$ID]['NAME'] = $el['NAME'];
        $arResult[$ID]['XML_ID'] = $el['XML_ID'];
        $arResult[$ID]['ARTICUL'] = $el['TP_VALUE'];
    }

    return $arResult;
}

$elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('catalog');

$date = new \Bitrix\Main\Type\DateTime();

$query = new \Bitrix\Main\Entity\Query($elementsEntity);

$query
    ->setFilter([
        'ACTIVE' => 'Y',
        //'ID' => 171896,
    ])
    ->setSelect([
        'ID',
        'IBLOCK_SECTION_ID',
        'CODE',
        'NAME',
        'XML_ID',

        'TP_' => 'CML2_ARTICLE',

        //Список привязанных разделов
        'SECTION_ELEMENT_ID' => 'SECTION_ELEMENT.IBLOCK_SECTION_ID'
    ]);


//Список привязанных разделов
$query->registerRuntimeField("SECTION_ELEMENT",[
    "data_type" => "\Bitrix\Iblock\SectionElementTable",
    'reference' => [
        'this.ID' => 'ref.IBLOCK_ELEMENT_ID'
    ],
]);

$result = $query->exec();

while ($el = $result->fetch()) {
    $ID = $el['ID'];

    $arResult[$ID]['ID'] = $ID;
    $arResult[$ID]['NAME'] = $el['NAME'];
    $arResult[$ID]['CODE'] = $el['CODE'];
    $arResult[$ID]['IBLOCK_SECTION_ID'] = $el['IBLOCK_SECTION_ID'];
    $arResult[$ID]['XML_ID'] = $el['XML_ID'];
    $arResult[$ID]['ARTICUL'] = $el['TP_VALUE'];

    if(empty($arResult[$ID]['SECTIONS']))
        $arResult[$ID]['SECTIONS'] = [];

    if($el['IBLOCK_SECTION_ID'] && !in_array($el['IBLOCK_SECTION_ID'], $arResult[$ID]['SECTIONS']))
        $arResult[$ID]['SECTIONS'][] = $el['IBLOCK_SECTION_ID'];

    if($el['SECTION_ELEMENT_ID'] && !in_array($el['SECTION_ELEMENT_ID'], $arResult[$ID]['SECTIONS']))
        $arResult[$ID]['SECTIONS'][] = $el['SECTION_ELEMENT_ID'];

}

$arData = [
    ['ID', 'ID TP', 'Название', 'Артикул', 'Внешний код', 'Раздел', 'Выводится на сайте'],
];

foreach ($arResult as $arItem){
    $section = '';

    if(!empty($arItem['SECTIONS'])){
        $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock(4);

        $rsSection = $entity::getList(array(
            "filter" => array(
                "IBLOCK_ID" => 4,
                "ID" => $arItem['SECTIONS'],
            ),
            "select" => array("NAME"),
        ));

        while($arSection=$rsSection->Fetch()) {
            if(!empty($section)) $section .= ' :: ';

            $section .= $arSection['NAME'];
        }
    }else{
        $section = 'Корневой раздел';
    }

    $isShown = true;
    if($section == 'Не показывать на сайте' || $section == 'Корневой раздел' )
        $isShown = false;

    $arData[] = [$arItem['ID'], '', $arItem['NAME'], $arItem['ARTICUL'], $arItem['XML_ID'], $section, $isShown ? 'Y' : 'N'];

    $tp = \CCatalogSKU::getOffersList($arItem['ID']);
    if(!empty($tp)){
        $IDS = [];
        foreach ($tp[$arItem['ID']] as $ID => $v){
            $IDS[] = $ID;
        }

        if(!empty($IDS)){
            $TPS = getTp($IDS);
            foreach ($TPS as $TP){
                $isShown = true;
                if($section == 'Не показывать на сайте' || $section == 'Корневой раздел' )
                    $isShown = false;

                $arData[] = ['', $TP['ID'], $TP['NAME'], $TP['ARTICUL'], $TP['XML_ID'], $section, $isShown ? 'Y' : 'N'];
            }
        }
    }
}

$xlsx = Shuchkin\SimpleXLSXGen::fromArray( $arData );
$xlsx->saveAs(__DIR__ . '/elements.xlsx');