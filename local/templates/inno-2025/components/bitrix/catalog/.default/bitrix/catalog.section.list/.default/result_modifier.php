<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

/**
 * Для вывода всех товаров из текущего раздела
 * добавим его в SECTIONS,
 * но после подгрузки товаров его нужно удалить
 * чтобы он не отображался как подраздел
 */
if($arResult['SECTIONS_COUNT'] == 0) $arResult["SECTIONS"][] = $arResult["SECTION"];

foreach ($arResult['SECTIONS'] as $key => $value) {
	$itemsRes = CIBlockElement::GetList(array("SORT" => "ASC"),
		array(
			"IBLOCK_ID" => $arResult["SECTION"]["IBLOCK_ID"],
			"SECTION_ID" => $value['ID'],
			"INCLUDE_SUBSECTIONS" => "Y",
			'SECTION_GLOBAL_ACTIVE'=>'Y',
			'SECTION_ACTIVE'=>'Y'
		)
	);
	while($data = $itemsRes->GetNext())
	{

		$arResult['SECTIONS'][$key]["ITEMS"][] = $data;
		$arResult["ITEMS"] = 1;
	}
}

if($arResult['SECTIONS_COUNT'] == 0) unset($arResult["SECTIONS"][0]);

// Пользовательские поля
$res = CIBlockSection::GetList(array(), array("IBLOCK_ID" => $arResult["SECTION"]['IBLOCK_ID'], "ID" => $arResult["SECTION"]['ID']), false, array("UF_*"));
$arSection = $res->Fetch();
$arResult['UF_DETAIL_TEXT_TOP'] = $arSection['UF_DETAIL_TEXT_TOP'];
$arResult['UF_DETAIL_TEXT_BOT'] = $arSection['UF_DETAIL_TEXT_BOT'];
