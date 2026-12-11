<?
CModule::IncludeModule("iblock");
$arSelect = Array("ID", "IBLOCK_ID", "NAME", "PREVIEW_TEXT","DETAIL_TEXT","PROPERTY_GROUPS", "PROPERTY_INTERVAL");
$arFilter = Array("IBLOCK_ID"=>43, "ACTIVE"=>"Y",'ACTIVE_DATE' => 'Y');
$res = CIBlockElement::GetList(Array(), $arFilter, false, Array("nTopCount"=>1), $arSelect);

if($arResult['MSG'] = $res->Fetch()){
    //если уже проставили галку больше не показывать эту модалку
    if($_COOKIE['DELETE_MODAL_ID_'.$arResult['MSG']["ID"]]) {
        return false;
    }
    $values = array();
    $res = CIBlockElement::GetProperty($arResult['MSG']['IBLOCK_ID'], $arResult['MSG']['ID'], "sort", "asc", array("CODE" => "GROUPS"));
    while($ob = $res->GetNext())
    {
        if($ob['VALUE_XML_ID']) {
            $values[$ob['VALUE_XML_ID']] = $ob['VALUE_XML_ID'];
        }
    }

    $groups = $USER->GetUserGroupArray();
    if(!empty($values))
    {
        $flag = false;
        foreach ($groups as $group)
        {
            if($values[$group])
            {
                $flag = true;
            }
        }
        if(!$flag){
            unset($arResult['MSG']);
        }
    }
    //Зададим интервал для показа модалок
    $minutes = $arResult['MSG']['PROPERTY_INTERVAL_VALUE'];
    if(!empty($minutes)) {
        if($_SESSION['WELCOME_TIME'] < time() - 60 * $minutes) {
            unset($_SESSION['WELCOME']);
        }
    }
}

$this->IncludeComponentTemplate();
