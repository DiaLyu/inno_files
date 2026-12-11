<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

global $APPLICATION;

//delayed function must return a string
if(empty($arResult))
	return "";

// очередной костыль... добавили главную страницу в разделы новости и курсы
$isNews = \CSite::InDir('/news/');
$isEducation = \CSite::InDir('/education/');
$isLecturers = \CSite::InDir('/lecturers/');
$arr = [];
if($arResult[0]['LINK'] !== '/' && ($isNews || $isEducation || $isLecturers)) {
    $arr['TITLE'] = 'Инно имплант';
    $arr['LINK'] = '/';
    array_unshift($arResult, $arr);
}
// Главная всегда первая, каталог сразу после неё
$home = null;
$catalog = null;
$rest = [];

foreach ($arResult as $item) {
    if ($item['LINK'] === '/') {
        $home = $item;
    } elseif ($item['LINK'] === '/catalog/') {
        $catalog = $item;
    } else {
        $rest[] = $item;
    }
}

$arResult = [];
if ($home) {
    $arResult[] = $home;
} else {
    $arResult[] = [
        'TITLE' => 'Инно имплант',
        'LINK'  => '/',
    ];
}
if ($catalog) {
    $arResult[] = $catalog;
}
$arResult = array_merge($arResult, $rest);

$itemSize = count($arResult);

$strReturn = '<div class="breadcrumbs">';
$isFirst = true;

for($index = 0, $itemSize = count($arResult); $index < $itemSize; $index++)
{
	if($arResult[$index]["LINK"] == '/catalog/') continue;
	
	if (!$isFirst) {
        $strReturn .= '<span class="breadcrumbs--divider"></span>';
    }

    $isFirst = false;

	$title = mb_strtolower(htmlspecialcharsex($arResult[$index]["TITLE"]));
	$title = mb_strtoupper(mb_substr($title, 0, 1)) . mb_substr($title, 1);

	if($arResult[$index]["LINK"] <> "" &&$index<(count($arResult)-1))
	{
			$strReturn .= '<div class="breadcrumbs--item">';
		
				$strReturn .= '<a href="'.$arResult[$index]["LINK"].'"';
		
					$strReturn .= '<span>'.$title.'</span>';
		
				$strReturn .='</a>';
		
			$strReturn .= '</div>';
	}
	else
	{	
			$strReturn .= '<div class="breadcrumbs--item">';
			
				$strReturn .= '<span>'.$title.'</span>';
			
			$strReturn .= '</div>';
			
	}
}

$strReturn .= '</div>';

$arItems = [];
$position = 1;

for ($index = 0; $index < $itemSize; $index++)
{
    if($arResult[$index]["LINK"] == '/catalog/') continue;
    
    $title = htmlspecialcharsex($arResult[$index]["TITLE"]);
    $arItems[] = [
        '@type'    => 'ListItem',
        'position' => $position++,
        'item'     => [
            '@id'  => $arResult[$index]["LINK"],
            'name' => $title
        ]
    ];
}

$microData = "<script type=\"application/ld+json\">
{
    \"@context\": \"https://schema.org\",
    \"@type\": \"BreadcrumbList\",
    \"itemListElement\": " . \Bitrix\Main\Web\Json::encode($arItems) . "
}
</script>";

return $strReturn . $microData;
?>
