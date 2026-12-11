<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
global $APPLICATION;

?>
<div class="bx-ag-search-page search-page <?=$arResult["VISUAL_PARAMS"]["THEME_CLASS"]?>">
	<form class="search-page-form" action="" method="get">
		<input placeholder="<?=$arParams["INPUT_PLACEHOLDER"]?>" type="text" name="q" value="<?=$arResult["REQUEST"]["QUERY"]?>" size="50" />

		<?if($arParams["SHOW_WHERE"]):?>
			<select name="where">
				<option value=""><?=GetMessage("SEARCH_ALL")?></option>
				<?foreach($arResult["DROPDOWN"] as $key=>$value):?>
					<option value="<?=$key?>"<?if($arResult["REQUEST"]["WHERE"]==$key) echo " selected"?>><?=$value?></option>
				<?endforeach?>
			</select>
		<?endif;?>
		
		<input type="submit" value="<?=GetMessage("SEARCH_GO")?>" />
		<input type="hidden" name="how" value="<?echo $arResult["REQUEST"]["HOW"]=="d"? "d": "r"?>" />
		
		<?if($arParams["SHOW_WHEN"]):?>
			<script>
			var switch_search_params = function()
			{
				var sp = document.getElementById('search_params');
				var flag;
				var i;

				if(sp.style.display == 'none')
				{
					flag = false;
					sp.style.display = 'block'
				}
				else
				{
					flag = true;
					sp.style.display = 'none';
				}

				var from = document.getElementsByName('from');
				for(i = 0; i < from.length; i++)
					if(from[i].type.toLowerCase() == 'text')
						from[i].disabled = flag;

				var to = document.getElementsByName('to');
				for(i = 0; i < to.length; i++)
					if(to[i].type.toLowerCase() == 'text')
						to[i].disabled = flag;

				return false;
			}
			</script>
			<br /><a class="search-page-params" href="#" onclick="return switch_search_params()"><?echo GetMessage('CT_BSP_ADDITIONAL_PARAMS')?></a>
			<div id="search_params" class="search-page-params" style="display:<?echo $arResult["REQUEST"]["FROM"] || $arResult["REQUEST"]["TO"]? 'block': 'none'?>">
				<?$APPLICATION->IncludeComponent(
					'bitrix:main.calendar',
					'',
					array(
						'SHOW_INPUT' => 'Y',
						'INPUT_NAME' => 'from',
						'INPUT_VALUE' => $arResult["REQUEST"]["~FROM"],
						'INPUT_NAME_FINISH' => 'to',
						'INPUT_VALUE_FINISH' =>$arResult["REQUEST"]["~TO"],
						'INPUT_ADDITIONAL_ATTR' => 'size="10"',
					),
					null,
					array('HIDE_ICONS' => 'Y')
				);?>
			</div>
		<?endif?>
	</form>

	<?if(isset($arResult["REQUEST"]["ORIGINAL_QUERY"])):
		?>
		<div class="search-language-guess">
			<?echo GetMessage("CT_BSP_KEYBOARD_WARNING", array("#query#"=>'<a href="'.$arResult["ORIGINAL_QUERY_URL"].'">'.$arResult["REQUEST"]["ORIGINAL_QUERY"].'</a>'))?>
		</div><br /><?
	endif;?>
	
	<?if(is_array($arResult["SEARCH_HISTORY"]) && count($arResult["SEARCH_HISTORY"]) > 0):?>
		<div class="ag-spage-history">
			<?=GetMessage("SEARCH_HISTORY_TITLE")?>
			<?foreach($arResult["SEARCH_HISTORY"] as $k=>$v):
				if($k > 0) echo ', ';?><a href="?q=<?=$v?>"><?=$v?></a><?
			endforeach?>
		</div>
	<?endif;?>
	
	<?if(is_array($arResult["CLARIFY_SECTION"]) && count($arResult["CLARIFY_SECTION"]) > 1):?>
		<div class="ag-spage-clarify-list">
			<div class="ag-spage-clarify-title"><?=GetMessage("AG_SPAGE_CLARIFY_SECTION");?></div>
			
			<a class="ag-spage-clarify-item <?if($arResult["SELECTED_SECTION"] == "") echo 'selected';?>" href="<?=$APPLICATION->GetCurPageParam("", array("section"))?>"><?=GetMessage("AG_SPAGE_CLARIFY_SECTION_ALL");?></a>
			
			<?foreach($arResult["CLARIFY_SECTION"] as $section):?>
				<a class="ag-spage-clarify-item <?if($arResult["SELECTED_SECTION"] == $section["ID"]) echo 'selected';?>" href="<?=$APPLICATION->GetCurPageParam('section='.$section["ID"], array("section"))?>"><?=$section["NAME"]?> (<?=$section["CNT"]?>)</a>
			<?endforeach;?>
		</div>
	<?endif;?>
    <?if(!empty($arResult['SECTIONS']) || !empty($arResult['SEARCH'])){
        ?><div class="search--count"><?
            if(!empty($arResult['SEARCH'])){
                ?><div class="search--count-line">
                    <span class="name">Найдено наименований продукций - </span>
                    <span class="value"><?=$arResult['NAV_RESULT']->NavRecordCount?></span>
                </div><?
            }
            if(!empty($arResult['SECTIONS'])){
                ?><div class="search--count-line">
                    <span class="name">Найдено разделов продукций - </span>
                    <span class="value"><?=count($arResult['SECTIONS'])?></span>
                </div><?
            }
            if(!empty($arResult['DOCS'])){
                ?><div class="search--count-line">
                    <span class="name">Найдено документов - </span>
                    <span class="value"><?=count($arResult['DOCS'])?></span>
                </div><?
            }
        ?></div><?
    }
    ?>
	<?if($arResult["REQUEST"]["QUERY"] === false && $arResult["REQUEST"]["TAGS"] === false):?>
		<?// clear //?>
	<?elseif($arResult["ERROR_CODE"]!=0):?>
		<p><?=GetMessage("SEARCH_ERROR")?></p>
		<?ShowError($arResult["ERROR_TEXT"]);?>
		<p><?=GetMessage("SEARCH_CORRECT_AND_CONTINUE")?></p>
		<br /><br />
	<?elseif(!empty($arResult["SEARCH"]) || !empty($arResult["SECTIONS"])):?>
		<div class="search-view-default">
			<?if($arParams["DISPLAY_TOP_PAGER"] != "N"):?>
				<?echo $arResult["NAV_STRING"]?><br />
			<?endif;

            if(!empty($arResult["SECTIONS"])){
                ?><h2>Найдены разделы каталога:</h2>
                <div class="catalog-list__cards-row">
                    <?
                    foreach ($arResult["SECTIONS"] as $section){
                        ?><a href="<?=$section['URL']?>" class="catalog-list__card" <?=(!empty($section['UF_BORDER_COLOR'])) ? 'style="border-bottom: 4px solid #'.$section['UF_BORDER_COLOR'].';"' : ''?>>
                            <?if(!empty($section['PICTURE'])){?>
                            <div class="catalog-list__card-img">
                                <img src="<?=$section['PICTURE']['src']?>" alt="<?=$section['TITLE']?>" />
                            </div>
                            <?}?>
                            <div class="catalog-list__card-descr">
                                <?=$section['TITLE']?>
                            </div>
                        </a><?
                    }
                    ?>
                </div><?
            }

            if(!empty($arResult["SEARCH"])){
                ?><h2>Найдено в каталоге товаров:</h2>
                <?foreach ($arResult['ITEM_SECTIONS'] as $itemID => $sect){
                    ?><div class="catalog-list__sub-title"><?=$sect['NAME']?></div>
                    <div class="catalog-list__items-row"><?
                    foreach($arResult["SEARCH"] as $k => $arItem){
                        if($arItem['PARAM2'] != 36 && $arItem['PARAM2'] != 4)
                            continue;

                        if(substr($arItem["ITEM_ID"], 0, 1) != "S")
                            $ID = $arItem['ITEM_ID'];

                        if($arItem['PARENT_ID'])
                            $ID = $arItem['PARENT_ID'];

                        if(in_array($ID, $sect['ITEMS'])){
                            $arElement = $arResult["ELEMENTS"][$arItem["ITEM_ID"]];
                            ?><a href="<?echo $arItem["URL"]?>" class="catalog-list__item" style="<?=$arItem['COLOR_HEADER'] ? 'border-bottom: 4px solid #' . $arItem['COLOR_HEADER'] : ''?>;">
                                <?if(!empty($arItem["PICTURE"])){?>
                                    <div class="catalog-list__item-img">
                                        <img src="<?=$arItem["PICTURE"]["src"]?>" alt="<?=$arItem["TITLE"]?>">
                                    </div>
                                <?}?>
                                <div class="catalog-list__item-descr"><?=$arItem["TITLE"]?></div>
                                <div class="catalog-list__item-price">
                                    <?
                                    if(is_array($arElement["PRICES"]) && count($arElement["PRICES"]) && $USER->isAuthorized()):?>
                                        <div class="search-prices">
                                            <?
                                            foreach($arElement["PRICES"] as $code=>$arPrice)
                                            {
                                                if ($arPrice["MIN_PRICE"] != "Y")
                                                    continue;

                                                if($arPrice["CAN_ACCESS"])
                                                {
                                                    $price = $arPrice["PRINT_VALUE"];
                                                    $discount = $arPrice["PRINT_DISCOUNT_VALUE"];

                                                    if($arPrice["DISCOUNT_VALUE"] < $arPrice["VALUE"]):?>
                                                        <div class="search-price">
                                                            от <span class="search-price-new"><?=$discount?></span>
                                                            <span class="search-price-old"><?=$price?></span>
                                                        </div>
                                                    <?else:?>
                                                        <div class="search-price">
                                                            от <span class="search-price-new"><?=$price?></span>
                                                        </div>
                                                    <?endif;
                                                }

                                                if ($arPrice["MIN_PRICE"] == "Y")
                                                    break;
                                            }
                                            ?>
                                        </div>
                                    <?endif;?>
                                </div>
                            </a><?

                            unset($arResult["SEARCH"][$k]);
                        }
                    }
                    ?></div><?
                }?></div><?
                foreach($arResult["SEARCH"] as $k => $arItem){
                    if($arItem['PARAM2'] == 36 || $arItem['PARAM2'] == 4 || $arItem['PARAM2'] == 72)
                        continue;

                    ?><div class="<?if($k==0) echo 'search-item-first'?> search-item">
                        <?if(is_array($arItem["PICTURE"])):?>
                            <div class="search-preview"><img src="<?=$arItem["PICTURE"]["src"]?>"></div>
                        <?endif;?>

                        <div class="search-description">
                            <div class="search-title"><a href="<?echo $arItem["URL"]?>"><?echo $arItem["TITLE_FORMATED"]?></a></div>

                            <div class="search-previewtext"><?echo $arItem["BODY_FORMATED"]?></div>

                            <?if (
                                $arParams["SHOW_RATING"] == "Y"
                                && strlen($arItem["RATING_TYPE_ID"]) > 0
                                && $arItem["RATING_ENTITY_ID"] > 0
                            ):?>
                                <div class="search-item-rate"><?
                                    $APPLICATION->IncludeComponent(
                                        "bitrix:rating.vote", $arParams["RATING_TYPE"],
                                        Array(
                                            "ENTITY_TYPE_ID" => $arItem["RATING_TYPE_ID"],
                                            "ENTITY_ID" => $arItem["RATING_ENTITY_ID"],
                                            "OWNER_ID" => $arItem["USER_ID"],
                                            "USER_VOTE" => $arItem["RATING_USER_VOTE_VALUE"],
                                            "USER_HAS_VOTED" => $arItem["RATING_USER_VOTE_VALUE"] == 0? 'N': 'Y',
                                            "TOTAL_VOTES" => $arItem["RATING_TOTAL_VOTES"],
                                            "TOTAL_POSITIVE_VOTES" => $arItem["RATING_TOTAL_POSITIVE_VOTES"],
                                            "TOTAL_NEGATIVE_VOTES" => $arItem["RATING_TOTAL_NEGATIVE_VOTES"],
                                            "TOTAL_VALUE" => $arItem["RATING_TOTAL_VALUE"],
                                            "PATH_TO_USER_PROFILE" => $arParams["~PATH_TO_USER_PROFILE"],
                                        ),
                                        $component,
                                        array("HIDE_ICONS" => "Y")
                                    );?>
                                </div>
                            <?endif;?>

                            <?if($arParams['SHOW_DATA_MODIFY'] == 'Y'):?>
                                <br>
                                <small><?=GetMessage("SEARCH_MODIFIED")?> <?=$arItem["DATE_CHANGE"]?></small>
                            <?endif;?>
                            <div class="clear"></div>
                        </div>
                    </div><?
                }
            }
            
            if(!empty($arResult["DOCS"])){
                ?>
                <section class="section-docs" style="margin-top: 20px;">
                    <h2>Найдены документы:</h2>
                    <div class="container">
                        <div class="docs__items" id="lightgallery">
                            <?
                            foreach ($arResult["DOCS"] as $doc){
                                ?>
                                <div class="docs__item">
                                    <div class="docs--img">
                                        <a href="<?= CFile::GetPath($doc['PREVIEW_PICTURE']);?>" class="docs__item-image" data-lg-size="1600-2400"
                                            data-external-thumb-image="<?=CFile::GetPath($doc['PREVIEW_PICTURE']);?>">
                                            <img src="<?= CFile::GetPath($doc['PREVIEW_PICTURE']);?>" alt="<?= $doc['NAME']?>">
                                        </a>
                                    </div>
                                    <h3 class="docs__item-title"><?= $doc['NAME']?></h3>
                                    <a href="<?= CFile::GetPath($doc['PROPS']['FILE']['VALUE']);?>" target="_blank" class="docs__item-button btn--light" download="">
                                        Скачать
                                        <img src="<?=SITE_TEMPLATE_PATH?>/images/svg/icon-link.svg" alt="link" width="24" height="24">
                                    </a>
                                </div>
                                <?
                            }
                            ?>
                        </div>
                    </div>
                </section><?
            }?>
			<?if($arParams["DISPLAY_BOTTOM_PAGER"] != "N"):?>
                <div class="pagination--box">
                    <?echo $arResult["NAV_STRING"]?><br />
                </div>
			<?endif;?>
			
			<div class="search-change-how">
				<?if($arResult["REQUEST"]["HOW"]=="d"):?>
					<a href="<?=$arResult["URL"]?>&amp;how=r<?echo $arResult["REQUEST"]["FROM"]? '&amp;from='.$arResult["REQUEST"]["FROM"]: ''?><?echo $arResult["REQUEST"]["TO"]? '&amp;to='.$arResult["REQUEST"]["TO"]: ''?>"><?=GetMessage("SEARCH_SORT_BY_RANK")?></a>&nbsp;|&nbsp;<b><?=GetMessage("SEARCH_SORTED_BY_DATE")?></b>
				<?else:?>
					<b><?=GetMessage("SEARCH_SORTED_BY_RANK")?></b>&nbsp;|&nbsp;<a href="<?=$arResult["URL"]?>&amp;how=d<?echo $arResult["REQUEST"]["FROM"]? '&amp;from='.$arResult["REQUEST"]["FROM"]: ''?><?echo $arResult["REQUEST"]["TO"]? '&amp;to='.$arResult["REQUEST"]["TO"]: ''?>"><?=GetMessage("SEARCH_SORT_BY_DATE")?></a>
				<?endif;?>
			</div>
		</div>
	<?else:?>
		<?ShowNote(GetMessage("SEARCH_NOTHING_TO_FOUND"));?>
	<?endif;?>
</div>

<?if($arResult["VISUAL_PARAMS"]["THEME_COLOR"]):?>
	<style>
		.search-page .search-item, .search-page input[type=text], .search-page input[type=submit], .ag-spage-clarify-item, .ag-spage-clarify-item:hover {
			border-color: <?=$arResult["VISUAL_PARAMS"]["THEME_COLOR"]?> !important;
		}
		.search-page input[type=submit] {
			background-color: <?=$arResult["VISUAL_PARAMS"]["THEME_COLOR"]?> !important;
		}
	</style>
<?endif;?>