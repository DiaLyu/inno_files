<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$questions = [];

foreach ($arResult['ITEMS'] as $item) {
    $clean = strip_tags($item['PREVIEW_TEXT']);
    $clean = preg_replace('/\s+/', ' ', $clean);
    $clean = trim($clean);

    $questions[] = [
        "@type" => "Question",
        "name" => $item['NAME'],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $clean,
        ],
    ];
}

$jsonLd = [
    "@context" => "https://schema.org",
    "@type" => "FAQPage",
    "mainEntity" => $questions
];

$APPLICATION->AddHeadString('<script type="application/ld+json">' . json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>', true);