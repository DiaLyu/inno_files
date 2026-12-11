<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

CModule::IncludeModule('iblock');
CModule::IncludeModule('catalog');


$arFilter = [
    'ACTIVE' => 'Y',
    'ACTIVE_DATE' => 'Y',
];

if ($arParams['arFilter']) {
    $arFilter = array_merge($arFilter, $arParams['arFilter']);
}

if ($arFilter['IBLOCK_ID'] == 56 && $arParams['mode'] === 'archive') {

    $sql="SELECT
  aa.ID,
  aa.NAME,
  aa.CODE,
  aa.ACTIVE_TO AS last_active
FROM
  (
  SELECT
    a.ID,
    a.CODE,
    a.ACTIVE_TO,
    a.NAME
  FROM b_iblock_element AS a
    JOIN (
      -- выбор последнего мероприятия
      SELECT
        NAME,
        max(ACTIVE_TO) AS m_ACTIVE_TO
      FROM
        b_iblock_element AS b
      WHERE
        b.IBLOCK_ID = 56 AND
        b.ACTIVE = 'Y' AND
        b.ACTIVE_TO < utc_timestamp() AND
        b.ACTIVE_TO >= NOW() - INTERVAL 1 YEAR
      GROUP BY NAME
    ) AS c ON a.NAME = c.NAME AND a.ACTIVE_TO = c.m_ACTIVE_TO
  ) AS aa
ORDER BY last_active DESC;";

    $res = \Bitrix\Main\Application::getConnection()->query($sql);
    while($row = $res->fetch()) {
        $result = CIBlockElement::GetProperty($arFilter['IBLOCK_ID'], $row['ID'], "sort", "asc", ['ID' => [444,445,446,447,448,449,450,451,503]]);
        while ($obj = $result->GetNext()) {
            // krumo($item['ID']);
            $arResult[$row['ID']]['PROPERTY_' . $obj['CODE'] . '_VALUE'] = $obj['VALUE'];
            // $arResult[$row['ID']]['PROPERTY_DESKTOP_LIST_DATE_VALUE'] = $row['max_ACTIVE_TO'];
            $arResult[$row['ID']]['CODE'] = $row['CODE'];
        }
    }
}
else {
    // Дебилы б.я
    // У них через это место проходит вызов мероприятий, новостей и товаров спецпредложений. Так нельзя делать. И разребают где что они странным образом
    if ($arParams['SEARCH_BY_OFFERS']) {
        $offersFilter = [
            'IBLOCK_ID' => Settings::IBLOCK_ID_OFFERS,
            'ACTIVE' => 'Y',
        ];
        $offersFilter = array_merge($offersFilter, $arParams['SEARCH_BY_OFFERS']);
        $arSelect = ['ID', 'PROPERTY_CML2_LINK'];

        if ($arParams['SELECT_OFFERS']) {
            $arSelect = array_merge($arSelect, $arParams['SELECT_OFFERS']);
        }

        $res = CIBlockELement::GetList([], $offersFilter, 0, 0, $arSelect);
        $elementsIDS = [];
        $offersByItems = [];
        while ($offer = $res->Fetch()) {
            $elementsIDS[] = $offer['PROPERTY_CML2_LINK_VALUE'];
            $offersByItems[$offer['PROPERTY_CML2_LINK_VALUE']][] = $offer;
        }
        $elementsIDS = array_unique($elementsIDS);
        $arFilter['ID'] = $elementsIDS;
    }

    $arSelect = [
        '*'
    ];

    if ($arParams['arSelect']) {
        $arSelect = array_merge($arSelect, $arParams['arSelect']);
    }

    if ($arParams['arSelectProperties']) {
        foreach ($arParams['arSelectProperties'] as $propName) {
            $arSelect[] = 'PROPERTY_' . $propName;
        }
    }

    $arOrder = [];

    if ($arParams['arOrder']) {
        $arOrder = array_merge($arOrder, $arParams['arOrder']);
    }

    $arNav = [];

    if ($arParams['arNav']) {
        $arNav = array_merge($arNav, $arParams['arNav']);
    }

    $arSelect2 = [];
    $arSelect3 = [];

    if (count($arSelect) > 27) {
        $arSelect2 = array_slice($arSelect, 27);
        $arSelect = array_slice($arSelect, 0, 27);
    }

    if (count($arSelect2) > 27) {
        $arSelect3 = array_slice($arSelect2, 27);
        $arSelect2 = array_slice($arSelect2, 0, 27);
    }

    $arResult = [];

    if (!is_array($arOrder)) {
        $arOrder = [];
    }

    $res = CIBlockElement::GetList($arOrder, $arFilter, 0, $arNav, $arSelect);
    while ($item = $res->GetNext()) {
        //krumo($item);
        $item['OFFERS'] = $offersByItems[$item['ID']];
        $arResult[] = $item;
    }

    // делаем кол-во предложений кратно 4, если не кратно до добавляем товаров из начала списка
    if ($arParams['SEARCH_BY_OFFERS']) {
        $countElements = count($arResult);
        $multiple = ($countElements / 4 - intval($countElements / 4)) === 0;

        if (!$multiple) {
            $i = 0;
            while (($countElements / 4 - intval($countElements / 4)) !== 0){
                $arResult[] = $arResult[$i];
                $countElements = count($arResult);
                $i++;
            }
        }
    }

    if (count($arSelect2) > 0) {
        $res = CIBlockElement::GetList($arOrder, $arFilter, 0, $arNav, $arSelect2);
        $i = 0;
        while ($item = $res->GetNext()) {
            $item['OFFERS'] = $offersByItems[$item['ID']];
            foreach ($item as $k => $v) {
                $arResult[$i][$k] = $v;
            }
        }
    }

    if (count($arSelect3) > 0) {
        $res = CIBlockElement::GetList($arOrder, $arFilter, 0, $arNav, $arSelect3);
        $i = 0;
        while ($item = $res->GetNext()) {
            $item['OFFERS'] = $offersByItems[$item['ID']];
            foreach ($item as $k => $v) {
                $arResult[$i][$k] = $v;
            }
        }
    }

    if (!is_array($arParams['arSelectPropertiesMultiple'])) {
        $arParams['arSelectPropertiesMultiple'] = [];
    }

    if (count($arParams['arSelectPropertiesMultiple']) > 0) {
        foreach ($arResult as $k => $item) {
            foreach ($arParams['arSelectPropertiesMultiple'] as $propCode) {
                $res = CIBlockElement::GetProperty($arParams['arFilter']['IBLOCK_ID'], $item['ID'], "sort", "asc", array("CODE" => $propCode));
            }
            while ($prop = $res->GetNext()) {
                $arResult[$k]['MULTIPLE_PROPERTIES'][$propCode][] = $prop;
            }
        }

        // Если нет "Фотогалереи", ищем такой же семинар и забираем у него картинки
        // Но бывает и так, что картинок нет вообще


        // if ( 0 && count($arResult[0]['MULTIPLE_PROPERTIES']['ARCHIVE_PHOTOS']) <= 1 && empty($arResult[0]['MULTIPLE_PROPERTIES']['ARCHIVE_PHOTOS'][0]['VALUE'])) {
        if (
            $arResult[0]['MULTIPLE_PROPERTIES']['ARCHIVE_PHOTOS'] &&
            count($arResult[0]['MULTIPLE_PROPERTIES']['ARCHIVE_PHOTOS']) <= 1 &&
            empty($arResult[0]['MULTIPLE_PROPERTIES']['ARCHIVE_PHOTOS'][0]['VALUE'])) {
            $sql = "SELECT e.ID, e.NAME, max(e.ACTIVE_TO) as m_ACTIVE_TO
            FROM
              b_iblock_element_property AS p
              JOIN b_iblock_element AS e ON e.id = p.IBLOCK_ELEMENT_ID
            WHERE
              p.IBLOCK_PROPERTY_ID = 485 AND
              e.NAME LIKE '%" . $item['PROPERTY_DETAIL_TOP_NAME_VALUE']['TEXT'] . "%'
            GROUP BY e.ID, e.NAME
            ORDER by e.ACTIVE_TO DESC LIMIT 1;";
            $res = \Bitrix\Main\Application::getConnection()->query($sql);
            $row = $res->fetch();

            foreach ($arParams['arSelectPropertiesMultiple'] as $propCode) {
                $res = CIBlockElement::GetProperty($arParams['arFilter']['IBLOCK_ID'], $row['ID'], "sort", "asc", array("CODE" => $propCode));
            }
            while ($prop = $res->GetNext()) {
                $arResult[$k]['MULTIPLE_PROPERTIES'][$propCode][] = $prop;
            }
        }
    }
}

$this->IncludeComponentTemplate();
