<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}
GLOBAL $lastModified;

if (!empty($arResult['CANONICAL_PAGE_URL'])) {
	$APPLICATION->SetPageProperty('canonical', $arResult['CANONICAL_PAGE_URL']);
}

$thisDate = $arResult["TIMESTAMP_X"] ? $arResult["TIMESTAMP_X"] : $arResult["DATE_CREATE"];
 
if ($thisDate){
    $lastModified = MakeTimeStamp($thisDate);
}

$protocol = \CMain::IsHTTPS() ? 'https://' : 'http://';
$rating = !empty($arResult['RATING']);
$jsonLD = [
	"@context" => "https://schema.org",
	"@type" => "Product",
	"description" => trim(strip_tags($arResult['FULL_DETAIL_TEXT'])),
	"name" => $arResult['NAME'],
	"image" => $protocol . $_SERVER['SERVER_NAME'] . ($arResult['DETAIL_PICTURE'] ? $arResult['DETAIL_PICTURE']['SRC'] : $arResult['PREVIEW_PICTURE']['SRC']),
	"url" => $protocol . $_SERVER['SERVER_NAME'] . $APPLICATION->GetCurPage(),
	"offers" => [
		"@type" => "Offer",
		"availability" => "https://schema.org/". ($arResult['CAN_BUY'] ? 'InStock' : 'OutOfStock'),
		"price" => $arResult['MIN_PRICE']['DISCOUNT_VALUE'],
		"priceCurrency" => $arResult['MIN_PRICE']['CURRENCY'],
	],
];

// if ($rating && (count($arResult['REVIEWS']) > 0)) {
// 	$jsonLD["aggregateRating"] = [
// 		"@type" => "AggregateRating",
// 		"ratingValue" => array_sum($arResult['RATING']) / count($arResult['RATING']),
// 		"reviewCount" => count($arResult['REVIEWS'])
// 	];
// }

$APPLICATION->AddHeadString('<script type="application/ld+json">' . json_encode($jsonLD, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>', true);