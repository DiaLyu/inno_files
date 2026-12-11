<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$protocol = \CMain::IsHTTPS() ? 'https://' : 'http://';

$jsonLd = [
    "@context" => "https://schema.org",
    "@type" => "Course",
    "name" => $arResult["COURSE"]["NAME"],
    "description" => trim(strip_tags($arResult["COURSE"]["SEO_TEXT"])),
    "url" => $protocol . $_SERVER['SERVER_NAME'] . $APPLICATION->GetCurPage(),
    "image" => $protocol . $_SERVER['SERVER_NAME'] . $arResult["COURSE"]["PICTURE"],
    "provider" => [
        "@type" => "Organization",
        "name" => "ООО «ИННО ИМПЛАНТ РУ»",
        "url" => $protocol . $_SERVER['SERVER_NAME'],
    ],
    "courseCode" => $arResult['COURSE']["ID"],
    "educationalLevel" => $arResult['COURSE']['ABOUT'][0]["TITLE"] . " " . $arResult['COURSE']['ABOUT'][0]["TXT"],
    "inLanguage" => "ru-RU",
];

$APPLICATION->AddHeadString('<script type="application/ld+json">' . json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>', true);