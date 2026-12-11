<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}
/** @var array $arResult */
/** @global CMain $APPLICATION */

global $lastModified, $APPLICATION;

if (!empty($arResult["IPROPERTY_VALUES"]["ELEMENT_META_TITLE"])) {
    $APPLICATION->SetPageProperty("title", $arResult["IPROPERTY_VALUES"]["ELEMENT_META_TITLE"]);
}

if (!empty($arResult["IPROPERTY_VALUES"]["ELEMENT_PAGE_TITLE"])) {
    $APPLICATION->SetTitle($arResult["IPROPERTY_VALUES"]["ELEMENT_PAGE_TITLE"]);
} elseif (!empty($arResult["NAME"])) {
    $APPLICATION->SetTitle($arResult["NAME"]);
}

$thisDate = $arResult["TIMESTAMP_X"] ? $arResult["TIMESTAMP_X"] : $arResult["DATE_CREATE"];
 
if ($thisDate){
    $lastModified = MakeTimeStamp($thisDate);
}
$datePublished = null;

if (!empty($arResult["ACTIVE_FROM"])) {
    // Пробуем сначала полный формат с временем
    $date = DateTime::createFromFormat("d.m.Y H:i:s", $arResult["ACTIVE_FROM"]);
    
    if ($date === false) {
        $date = DateTime::createFromFormat("d.m.Y", $arResult["ACTIVE_FROM"]);
    }
    
    if ($date instanceof DateTime) {
        $datePublished = $date->format('Y-m-d\TH:i:sP');
    }
}
$protocol = \CMain::IsHTTPS() ? 'https://' : 'http://';
$jsonLD = [
  "@context" => "https://schema.org",
  "@type" => "Article",
  "headline" => $arResult["NAME"],
  "image" => $protocol . $_SERVER['SERVER_NAME'] . $arResult["PREVIEW_PICTURE"]['SRC'],
  // "author" => [
  //   "@type" => "Person",
  //   "name" => $arResult["AUTHOR"]["NAME"],
  //   "image" => [
  //     "@type" => "ImageObject",
  //     "url" => $protocol . $_SERVER['SERVER_NAME'] . CFILE::GetPath($arResult["AUTHOR"]["PHOTO"])
  //   ]
  // ],
  "datePublished" => $datePublished,
  "articleBody" => strip_tags($arResult["DETAIL_TEXT"])
];

// if (!empty($arResult['COMMENTS']))
// {
//     foreach ($arResult['COMMENTS'] as $comment)
//     {
//         $jsonLD["comment"][] = [
//             "@type" => "Comment",
//             "text" => $comment["TEXT"],
//             "datePublished" => date('c', strtotime($comment["DATE"])),
//             "author" => [
//                 "@type" => "Person",
//                 "name" => $comment["AUTHOR"]
//             ]
//         ];
//     }
// }

$APPLICATION->AddHeadString('<script type="application/ld+json">' . json_encode($jsonLD, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>', true);
