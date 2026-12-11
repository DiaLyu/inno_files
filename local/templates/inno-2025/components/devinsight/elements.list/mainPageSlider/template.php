<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/mainPageSlider.css');
?>
<?php
$GLOBALS['arMainSlider']['SECTION_ID'] = 147446;
$GLOBALS['arMainSlider']['ACTIVE'] = 'Y';
?>
<?$APPLICATION->IncludeComponent(
    "tichiy:news.line",
    "main_slider",
    array(
        "ACTIVE_DATE_FORMAT" => "d.m.Y",
        "CACHE_GROUPS" => "Y",
        "CACHE_TIME" => "86400",
        "CACHE_TYPE" => "A",
        "COMPONENT_TEMPLATE" => "schedule",
        "DETAIL_URL" => "",
        "FIELD_CODE" => array(
            0 => "NAME",
            1 => "PROPERTY_LINK",
            2 => "PROPERTY_DESKTOP",
            3 => "PROPERTY_MOBILE",
            4 => "PROPERTY_BTN_NAME",
        ),
        "IBLOCKS" => array(
            0 => "64",
        ),
        "IBLOCK_TYPE" => "educationV2",
        "NEWS_COUNT" => "5",
        "PREVIEW_TRUNCATE_LEN" => "230",
        "SORT_BY1" => "SORT",
        "SORT_BY2" => "NAME",
        "SORT_ORDER1" => "DESC",
        "SORT_ORDER2" => "DESC",
        "FILTER_NAME" => "arMainSlider",
        "DISPLAY_DATE" => "Y",
        "DISPLAY_NAME" => "Y",
        "DISPLAY_PICTURE" => "Y",
        "DISPLAY_PREVIEW_TEXT" => "Y",
        "COMPOSITE_FRAME_MODE" => "A",
        "COMPOSITE_FRAME_TYPE" => "AUTO"
    ),
    $component,
    ['HIDE_ICONS' => 'N']
);?>
<?php

$GLOBALS['arSecondSlider']['SECTION_ID'] = 147447;
$GLOBALS['arSecondSlider']['ACTIVE'] = 'Y';
$GLOBALS['arSecondSlider']['!PROPERTY_LINK'] = false;
?>
<?$APPLICATION->IncludeComponent(
    "tichiy:news.line",
    "main_slider_row",
    array(
        "ACTIVE_DATE_FORMAT" => "d.m.Y",
        "CACHE_GROUPS" => "Y",
        "CACHE_TIME" => "86400",
        "CACHE_TYPE" => "A",
        "COMPONENT_TEMPLATE" => "schedule",
        "DETAIL_URL" => "",
        "FIELD_CODE" => array(
            0 => "NAME",
            1 => "PROPERTY_LINK",
            2 => "PROPERTY_DESKTOP",
            3 => "PROPERTY_WIDE",
        ),
        "IBLOCKS" => array(
            0 => "64",
        ),
        "IBLOCK_TYPE" => "educationV2",
        "NEWS_COUNT" => "5",
        "PREVIEW_TRUNCATE_LEN" => "230",
        "SORT_BY1" => "SORT",
        "SORT_BY2" => "NAME",
        "SORT_ORDER1" => "ASC",
        "SORT_ORDER2" => "DESC",
        "FILTER_NAME" => "arSecondSlider",
        "DISPLAY_DATE" => "Y",
        "DISPLAY_NAME" => "Y",
        "DISPLAY_PICTURE" => "Y",
        "DISPLAY_PREVIEW_TEXT" => "Y",
        "COMPOSITE_FRAME_MODE" => "A",
        "COMPOSITE_FRAME_TYPE" => "AUTO"
    ),
    $component,
    ['HIDE_ICONS' => 'N']
);?>
<?php
$asset->addJs(SITE_TEMPLATE_PATH . '/js/mainPageSlider.js');
?>
