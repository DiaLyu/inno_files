<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?$APPLICATION->SetPageProperty("catalog_dropdown_class", "");?>
<?$APPLICATION->SetPageProperty("container_class", "");?>
<div class=" row catalog">
    <div class="col-md-3 catalog__main-col">
        <?require_once($_SERVER['DOCUMENT_ROOT']."/includes/func/leftMenu.php");?>
    </div>

<?
$excludedSectionIDS = [];
global $USER;
$arGroups = $USER->GetUserGroupArray();
if(
    !in_array(48,$arGroups) // Если не дилер
){
    $excludedSectionIDS = [
      1416,
      1414,
      1101
    ];
}
$excludedSectionIDS[] = 147293;
$APPLICATION->IncludeComponent(
	"bitrix:catalog.section.list",
	"top",
	array(
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],
		"CACHE_TYPE" => $arParams["CACHE_TYPE"],
		"CACHE_TIME" => $arParams["CACHE_TIME"],
		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
		"COUNT_ELEMENTS" => $arParams["SECTION_COUNT_ELEMENTS"],
		"TOP_DEPTH" => 1,
		"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
		"VIEW_MODE" => $arParams["SECTIONS_VIEW_MODE"],
		"SHOW_PARENT_NAME" => $arParams["SECTIONS_SHOW_PARENT_NAME"],
        "EXCLUDED_ID" => $excludedSectionIDS
	),
	$component
);
?>



</div>
</div>
