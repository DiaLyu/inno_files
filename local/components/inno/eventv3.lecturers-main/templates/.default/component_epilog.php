<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$lecturers = [];
$protocol = \CMain::IsHTTPS() ? 'https://' : 'http://';
foreach ($arResult['LECTORS'] as $index => $item) {
    $lecturers[] = [
        "@type" => "ListItem",
        "position" => $index + 1,
        "item" => [
            "@type" => "Person",
            "name" => $item['NAME'],
            "jobTitle" => $item['LECTOR_POSITION_VALUE'],
            "image" => $protocol . $_SERVER['SERVER_NAME'] . $item['PREVIEW_PICTURE']['SRC'],
            "url" => $protocol . $_SERVER['SERVER_NAME'] . $item['DETAIL_PAGE_URL'],
        ]
    ];
}

$jsonLd = [
    "@context" => "https://schema.org",
    "@type" => "CollectionPage",
    "name" => $APPLICATION->GetTitle(),
    "mainEntity" => [
        "@type" => "ItemList",
        "itemListElement" => $lecturers
    ]
];

$APPLICATION->AddHeadString('<script type="application/ld+json">' . json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>', true);