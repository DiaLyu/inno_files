<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
$dir = $APPLICATION->GetCurDir();
if($dir == '/teaching_center/') {
    $arParams['PARENT_SECTION'] = "1085";
}
$APPLICATION->IncludeComponent(
    "devinsight:elements.list.old",
    "news-list",
    [
        'arFilter' => [
            'IBLOCK_ID' => Settings::IBLOCK_ID_NEWS,
        ],
        'arSelect' => [
            'PROPERTY_SUBLABEL',
            'PROPERTY_LIST_TEXT_DESKTOP',
            'PROPERTY_DESKTOP_FLAG_HIDE_DETAIL'
        ],
        'arNav' => [
            'nTopCount' => 15
        ],
        'arOrder' => [
            $arParams["SORT_BY1"] => $arParams["SORT_ORDER1"]
        ],

    ]
);
