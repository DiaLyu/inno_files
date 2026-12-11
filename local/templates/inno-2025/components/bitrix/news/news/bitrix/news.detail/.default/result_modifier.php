<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
if($arParams['ADD_SECTIONS_CHAIN'] && !empty($arResult['NAME'])){
    $arResult['SECTION']['PATH'][] = array(
        'NAME' => $arResult['NAME'],
        'PATH' => ''
    );
}

if (!empty($arResult['PROPERTIES']['DOCS']['VALUE'])) {
    $documents = [];
    $arFilter =[
        "ID" => $arResult['PROPERTIES']['DOCS']['VALUE'],
        "IBLOCK_ID" => $arResult['PROPERTIES']['DOCS']['LINK_IBLOCK_ID'],
    ];
    $arSelect = ['ID', 'NAME', 'PROPERTY_FILE', 'PREVIEW_PICTURE'];
    $res = CIBlockElement::GetList([], $arFilter, false, [], $arSelect);
    while ($ob = $res->GetNextElement()) {
        $arFields = $ob->GetFields();
        $documents[] = $arFields;
    }
}

if ($documents && !empty($documents)) {
    $arResult['LINK_DOCS'] = $documents;
}

$component = $this->getComponent();
$this->__component->SetResultCacheKeys(array("DETAIL_TEXT", "ACTIVE_FROM", "PREVIEW_PICTURE", "IPROPERTY_VALUES"));
?>