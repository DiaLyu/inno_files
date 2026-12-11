<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div class="col-md-9 catalog__main-col catalog-list">

<?
$APPLICATION->SetTitle(@$arResult["SECTION"]["NAME"]);
$APPLICATION->SetPageProperty("container_class", "container_catalog");
//$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
?>

<?if(empty($arResult["ITEMS"])):?>
  <div class="section-products-list">
    <h2>Товаров в данном разделе нет</h2>
  </div>
<?else:?>

  <?
  global $arrFilter;
  if(!empty($arResult['SECTIONS'])):
  ?>
      <div class="catalog-list__cards-row">
      <?foreach ($arResult["SECTIONS"] as $section) {?>
          <a href="<?=$section["SECTION_PAGE_URL"]?>" class="catalog-list__card" <?=(!empty($section['UF_BORDER_COLOR'])) ? 'style="border-bottom: 4px solid #'.$section['UF_BORDER_COLOR'].';"' : ''?>>
              <div class="catalog-list__card-img">
                  <?if($section["PICTURE"]){?>
                      <img src="<?=MakeImage($section["PICTURE"]['SRC'],['w'=>150])?>" alt="">
                  <?}else{?>
                      <img src="<?=$templateFolder.'/images/nophoto_135x120.jpg'?>" alt="">
                  <?}?>
              </div>
              <div class="catalog-list__card-descr"><?=$section["NAME"]?>
              </div>
          </a>

      <?}?>
      </div>
  <?endif;?>
    <h1 class="catalog-list__sub-title">
        <?=$arResult['SECTION']['NAME']?>
    </h1>
    <div class="catalog-list__items-row">

  <?
    $APPLICATION->IncludeComponent(
      "bitrix:catalog.section",
      "",
      array(
        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
        "ACTIVE" => 'Y',
        "FILTER_NAME"=>"arrFilter",
        "CACHE_TYPE" => $arParams["CACHE_TYPE"],
        "CACHE_TIME" => $arParams["CACHE_TIME"],
        "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
        "SET_META_DESCRIPTION"=>'N',
        'SECTION_ID'=>$arParams['SECTION_ID'],
        'INCLUDE_SUBSECTIONS'=>'N',
        'PAGE_ELEMENT_COUNT' => Settings::SECTION_ELEMENT_COUNT,
      ),
      $component
    );
  ?>
<?endif;?>
    <?

    if(!empty($arResult['UF_DETAIL_TEXT_BOT'])):?>
        <div class="catalog-section-bottom inno--text --text"><?=$arResult['UF_DETAIL_TEXT_BOT']?></div>
    <?endif;?>
    </div>
</div>
