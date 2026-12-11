<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}

$protocol = \CMain::IsHTTPS() ? 'https://' : 'http://';

$jsonLD = [
    "@context" => "https://schema.org",
    "@type" => "ContactPage",
    "@id" => $protocol . $_SERVER['SERVER_NAME'] . "/contacts/#page",
    "url" => $protocol . $_SERVER['SERVER_NAME'] . "/contacts/",
    "name" => "Контакты",
    "description" => "Контакты ООО «ИННО ИМПЛАНТ РУ»: адрес офиса, телефон, электронная почта и схема проезда.",
    "about" => [
        "@type" => "Organization",
        "@id" => $protocol . $_SERVER['SERVER_NAME'] . "/#organization"
    ],
    "hasPart" => [
        "@type" => "Map",
        "@id" => $protocol . $_SERVER['SERVER_NAME'] . "/contacts/#map",
        "url" => "https://yandex.ru/maps/org/inno_implant_ru/1733971371/?indoorLevel=1&ll=37.710656%2C55.780173&z=16"
    ]
];

$APPLICATION->AddHeadString('<script type="application/ld+json">' . json_encode($jsonLD, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>', true);
