<? require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');


/**
 * Поиск осуществляется только по вхождению строки в название товара или раздела
 */
if(!empty($_REQUEST['q'])){
	$APPLICATION->SetTitle('Поиск по запросу "'.$_REQUEST['q'].'"');

	$arResult['ELEMENTS'] = array();	// массив товаров
	$arResult['ELEMENTS_COUNT'] = 0;	// количество товаров
	$arResult['SECTIONS'] = array();  // массив разделов
	$arResult['CONTACTS'] = [];  // массив контактов
	$q = trim($_REQUEST["q"]); // поисковой запрос
	$arResult["REQUEST"]["QUERY"] = $q;


	if(strlen($q) < 3){
		$arResult['ERRORS'][] = "Поисковая фраза не должна быть короче 3 символов";
	}

	if(empty($arResult['ERRORS'])){

		$obSearch = new CSearch;
		$obSearch->SetOptions(array(//мы добавили еще этот параметр, чтобы не ругался на форматирование запроса
//			'ERROR_ON_EMPTY_STEM' => false,
		));
		$obSearch->Search(array(//при желании, фильтр можете еще сузить, см.документацию
			'QUERY' => $q,
			'SITE_ID' => SITE_ID,
			'MODULE_ID' => 'iblock',
		),[],['STEMMING' => true]);
//		if (!$obSearch->selectedRowsCount()) {//и делаем резапрос, если не найдено с морфологией...
//			$obSearch->Search(array(
//				'QUERY' => $q,
//				'SITE_ID' => SITE_ID,
//				'MODULE_ID' => 'iblock',
//			), array(), array('STEMMING' => false));//... уже с отключенной морфологией
//		}
		$idsToSearch = [];
		while ($row = $obSearch->fetch()) {
			$idsToSearch[] = $row['ITEM_ID'];
		}

		// артикулы
		$arIds = [];
		$res = CIBlockElement::GetList(
			[],
            [
                "IBLOCK_ID" => $arParams['OFFERS_IBLOCK_ID'],
                "PROPERTY_CML2_ARTICLE" => "%{$q}%",
                "ACTIVE" => "Y"
            ], false,
            false, ["ID", "NAME", "PROPERTY_CML2_LINK", "PROPERTY_CML2_ARTICLE"]);
        $arIds = array();
		while($arItem = $res->Fetch()){
			//$arResult['ARTICLES'][] = $arItem['PROPERTY_CML2_ARTICLE'];
			if(!in_array($arItem['PROPERTY_CML2_LINK_VALUE'], $arIds)){
				$arIds[] = $arItem['PROPERTY_CML2_LINK_VALUE'];
			}
		}

		// товары
		$arFilter = array(
			"IBLOCK_ID" => $arParams['CATALOG_IBLOCK_ID'],
			"SECTION_GLOBAL_ACTIVE" => "Y",
			"ACTIVE" => "Y",
			"SECTION_ACTIVE" => "Y",
		);

		$arFilter[] = array(
			"LOGIC" =>"OR",
			array("NAME" => "%{$q}%"),
			array("ID" => array_merge($arIds,$idsToSearch)),
			array("PROPERTY_CML2_ARTICLE" => "%{$q}%")
		);

		$arGroups = $USER->GetUserGroupArray();
		if(!in_array(48,$arGroups)){
			$arFilter['!SECTION_ID'][] = 1416;
		}

		$res = CIBlockElement::GetList(array(), $arFilter, false, false, array("ID", "NAME", "IBLOCK_SECTION_ID"));
		while($arItem = $res->Fetch()){
			//Добавим проверку на разделы (не выводить товары без разделов)
			if(!empty($arItem['IBLOCK_SECTION_ID'])) {
				$arResult['ELEMENTS'][$arItem['IBLOCK_SECTION_ID']][] = $arItem['ID'];
				$arResult['ELEMENTS_COUNT']++;
			}
		}

		// разделы
		$res = CIBlockSection::GetList(array(), array("IBLOCK_ID" => $arParams['CATALOG_IBLOCK_ID'], "NAME" => "%{$q}%", "ACTIVE" => "Y"));
		while($row = $res->GetNextElement()){
			$arItem = $row->GetFields();
			$arResult['SECTIONS'][] = $arItem;
		}

		// контакты
		if(count($idsToSearch) > 0){
			$res = CIBlockElement::GetList(array(), array("IBLOCK_ID" => 47, "ID" => $idsToSearch, "ACTIVE" => "Y"));
			while($ob = $res->GetNextElement())
			{
				$arFields = $ob->GetFields();
				$arProps = $ob->GetProperties();
				//pref($arProps);
				$arResult['CONTACTS'][$arFields['ID']] = $arProps;
				$arResult['CONTACTS'][$arFields['ID']]['NAME'] = $arFields['NAME'];
				$arResult['CONTACTS'][$arFields['ID']]['~DETAIL_TEXT'] = $arFields['~DETAIL_TEXT'];
				$arResult['CONTACTS'][$arFields['ID']]['CODE'] = $arFields['CODE'];
				$arResult['CONTACTS'][$arFields['ID']]['PREVIEW_PICTURE'] = $arFields['PREVIEW_PICTURE'];
			}
		}


		// мероприятия
		if(count($idsToSearch) > 0){
			$res = CIBlockElement::GetList(array(), array(
				'IBLOCK_ID' => Settings::IBLOCK_ID_EVENTS_NEW,
				"ID" => $idsToSearch,
				"ACTIVE" => "Y",
                'PROPERTY_ARCHIVE_FLAG' => false,
			),false,false,
            [
                'ID'
            ]);
			while($ob = $res->Fetch())
			{
				$arResult['EVENTS'][] = $ob['ID'];
			}
		}

		if(
            empty($arResult['ELEMENTS'])
            && empty($arResult['SECTIONS'])
            && empty($arResult['CONTACTS'])
            && empty($arResult['EVENTS'])
        ){
			$arResult['ERRORS'][] = "По вашему запросу ничего не найдено";
		}
	}
}
else{
	$APPLICATION->SetTitle("Поиск");
}

//die('component end');
$this->includeComponentTemplate();
