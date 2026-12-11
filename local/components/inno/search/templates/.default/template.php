<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?

?>
<div class="search-form-wrapper">
    <div class="search-form-block clearfix">
        <form action="" method="get">
          <input type="hidden" name="how" value="<?echo in_array($arResult["REQUEST"]["HOW"], array('d','r','p')) ? $arResult["REQUEST"]["HOW"] : "p"?>" />
          <span class="input-wrapper"><input type="text" name="q" value="<?=$arResult["REQUEST"]["QUERY"]?>" /></span>
          <span class="pull-right">
            <button type="submit" class="btn btn-blue">Искать</button>
          </span>
        </form>
    </div>
</div>
<?/*if(isset($arResult["REQUEST"]["ORIGINAL_QUERY"])){?>
<div class="search-language-guess">
  <?=GetMessage("CT_BSP_KEYBOARD_WARNING", array("#query#"=>'<a href="'.$arResult["ORIGINAL_QUERY_URL"].'">'.$arResult["REQUEST"]["ORIGINAL_QUERY"].'</a>'))?>
</div>
<?}*/?>

<div class="search-page">
<?if(!empty($arErrors)):?>
	<div class="errors">
		<?foreach($arErrors as $err):?>
			<?//=$err?>
		<?endforeach;?>
	</div>
<?elseif(!empty($_REQUEST['q'])):?>
	<div class="search-result-text">
		Найдено наименований продукций - <b><?=$arResult['ELEMENTS_COUNT']?></b> <br>
		Найдено разделов продукций - <b><?=count($arResult['SECTIONS'])?></b> <br>
	</div>

	<?if(!empty($arResult['SECTIONS'])):?>
		<h2>Найдены разделы каталога:</h2>
			<div class="section-list">
			  <?foreach ($arResult["SECTIONS"] as $section) {?>
			      <div class="section-item clearfix">
			          <a href="<?=$section["SECTION_PAGE_URL"]?>" class="section-img">
			              <?if($section["PICTURE"]){?>
			                <img src="<?=CFile::GetPath($section["PICTURE"])?>" alt="">
			              <?}?>
			          </a>
			          <div class="section-item-body">
			              <a href="<?=$section["SECTION_PAGE_URL"]?>" class="section-title"><?=$section["NAME"]?></a>
			              <p><?=$section["DESCRIPTION"]?></p>
			              <div class="section-product-wrapper"></div>
			          </div>
			      </div>
			  <?}?>
			  </div>
	<?endif;?>

	<?if(!empty($arResult['ELEMENTS'])):?>
		<?
			global $searchFilter;
			
		?>
		<h2>Найдено в каталоге товаров:</h2>
		<?foreach($arResult['ELEMENTS'] as $section_id => $ids):?>
			<? $arSection = CIBlockSection::GetByID($section_id)->Fetch(); 
			$searchFilter['ID'] = $ids;
			?>
			<h3><?=$arSection['NAME']?></h3>
			<?$APPLICATION->IncludeComponent(
	      "bitrix:catalog.section",
	      "",
	      Array(
	        "MESS_NOT_AVAILABLE" => "Нет в продаже",
	        "IBLOCK_TYPE" => "catalog",
	        "IBLOCK_ID" => "4",
	        "SECTION_ID" => "",
	        "SECTION_CODE" => "",
	        "SECTION_USER_FIELDS" => array(),
	        "ELEMENT_SORT_FIELD" => "sort",
	        "ELEMENT_SORT_ORDER" => "asc",
	        "ELEMENT_SORT_FIELD2" => "id",
	        "ELEMENT_SORT_ORDER2" => "desc",
	        "FILTER_NAME" => "searchFilter",
	        "INCLUDE_SUBSECTIONS" => "Y",
	        "SHOW_ALL_WO_SECTION" => "Y",
	        "SECTION_URL" => "",
	        "DETAIL_URL" => "/catalog/#SECTION_CODE_PATH#/#ELEMENT_CODE#/?number=".$arResult["REQUEST"]["QUERY"],
	        "BASKET_URL" => "/personal/basket.php",
	        "ACTION_VARIABLE" => "action",
	        "PRODUCT_ID_VARIABLE" => "id",
	        "PRODUCT_QUANTITY_VARIABLE" => "quantity",
	        "PRODUCT_PROPS_VARIABLE" => "prop",
	        "SECTION_ID_VARIABLE" => "SECTION_ID",
	        "META_KEYWORDS" => "-",
	        "META_DESCRIPTION" => "-",
	        "BROWSER_TITLE" => "",
	        "SET_BROWSER_TITLE" => "N",
	        "ADD_SECTIONS_CHAIN" => "N",
	        "DISPLAY_COMPARE" => "N",
	        "SET_TITLE" => "Y",
	        "SET_STATUS_404" => "N",
	        "PAGE_ELEMENT_COUNT" => $arParams["PAGE_RESULT_COUNT"], //count($arResult["ITEM_IDS"])
	        "LINE_ELEMENT_COUNT" => 3,
	        "PROPERTY_CODE" => array(),
	        "OFFERS_LIMIT" => "5",
	        "PRICE_CODE" => array("BASE","DISCOUNT"),
	        "USE_PRICE_COUNT" => "N",
	        "SHOW_PRICE_COUNT" => "1",
	        "PRICE_VAT_INCLUDE" => "Y",
	        "PRODUCT_PROPERTIES" => array("USER_OFFER"),
	        "USE_PRODUCT_QUANTITY" => "N",
	        "CACHE_TYPE" => "A",
	        "CACHE_TIME" => "36000000",
	        "CACHE_FILTER" => "N",
	        "CACHE_GROUPS" => "N",
	        "PAGER_TEMPLATE" => ".default",
	        "DISPLAY_TOP_PAGER" => "N",
	        "DISPLAY_BOTTOM_PAGER" => "Y",
	        "PAGER_TITLE" => "Страница",
	        "PAGER_SHOW_ALWAYS" => "N",
	        "PAGER_DESC_NUMBERING" => "N",
	        "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
	        "PAGER_SHOW_ALL" => "N",
	        "HIDE_NOT_AVAILABLE" => "N",
	        "CONVERT_CURRENCY" => "N",
	        "AJAX_OPTION_JUMP" => "N",
	        "AJAX_OPTION_STYLE" => "Y",
	        "AJAX_OPTION_HISTORY" => "N"
	    	)
	    );?>
		<?endforeach;?>
		
	<?endif;?>
<?endif;?>
</div>


<?
// последний параметр для вывода сообщения об ошибке
$APPLICATION->IncludeComponent(
	"bitrix:search.page", 
	"addsearch", 
	array(
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_TIME" => "3600",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "N",
		"COMPONENT_TEMPLATE" => "search",
		"DEFAULT_SORT" => "rank",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_TOP_PAGER" => "Y",
		"FILTER_NAME" => "",
		"NO_WORD_LOGIC" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => "",
		"PAGER_TITLE" => "Результаты поиска",
		"PAGE_RESULT_COUNT" => "999",
		"RESTART" => "N",
		"SHOW_WHEN" => "N",
		"SHOW_WHERE" => "N",
		"USE_LANGUAGE_GUESS" => "N",
		"USE_SUGGEST" => "N",
		"USE_TITLE_RANK" => "N",
		/*"arrFILTER" => array(
			0 => "iblock_system",
			1 => "iblock_content",
		),
		"arrWHERE" => "",
		"arrFILTER_iblock_catalog" => array(
			0 => "all",
		),
		"arrFILTER_iblock_system" => array(
			0 => "10",
		),
		"arrFILTER_iblock_content" => array(
			0 => "2",
			1 => "3",
			2 => "4",
			3 => "7",
		),*/
		"ERRORS" => $arResult['ERRORS']
	),
	false,
	array(
		"ACTIVE_COMPONENT" => "Y"
	)
);?>