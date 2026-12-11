<?
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH."/js/jquery.fireworks.js");
CModule::IncludeModule("iblock");
$arSelect = Array("ID", "IBLOCK_ID", "NAME", "PREVIEW_TEXT");
$arFilter = Array("IBLOCK_ID"=>43, "ACTIVE"=>"Y");
$res = CIBlockElement::GetList(Array(), $arFilter, false, Array("nTopCount"=>1), $arSelect); 
$arResult['MSG'] = $res->Fetch(); 

$this->IncludeComponentTemplate();
