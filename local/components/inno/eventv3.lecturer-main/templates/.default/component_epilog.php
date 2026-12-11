<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$protocol = \CMain::IsHTTPS() ? 'https://' : 'http://';

$jsonLD = [
	"@context" => "https://schema.org",
	"@type" => "Person",
	"name" => $arResult['LECTOR']['NAME'],
	"description" => trim(strip_tags($arResult['LECTOR']['PREVIEW_TEXT'] ?: $arResult['LECTOR']['PREVIEW_TEXT'] ?: $arResult['LECTOR']['PREVIEW_TEXT'] ?: '')),
	"image" => $protocol . $_SERVER['SERVER_NAME'] . ($arResult['LECTOR']['PREVIEW_PICTURE']['SRC'] ?? $arResult['PREVIEW_PICTURE']['SRC'] ?? ''),
	"url" => $protocol . $_SERVER['SERVER_NAME'] . $APPLICATION->GetCurPage(),
    'worksFor' => [
		"@type" => "Organization",
		"name" => "ООО «ИННО ИМПЛАНТ РУ»",
	],
];

if (!empty($arResult['LECTOR']['LECTOR_POSITION_VALUE'])) {
	$jsonLD['jobTitle'] = $arResult['LECTOR']['LECTOR_POSITION_VALUE'];
}

$APPLICATION->AddHeadString('<script type="application/ld+json">' . json_encode($jsonLD, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>', true);