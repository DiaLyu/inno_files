<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
$APPLICATION->SetTitle(@$arResult["SECTION"]["NAME"]);
$APPLICATION->SetPageProperty("container_class", "container_catalog");
//$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
global $arrFilter;
if(!empty($arResult['SECTIONS'])):
?>
  <div class="section--list">
  <?foreach ($arResult["SECTIONS"] as $section) {?>

      <a href="<?=$section["SECTION_PAGE_URL"]?>" class="section--item">
          <div class="catalog-list__card-img">
              <?
              $src = $section["PICTURE"]['SRC'];

              if($src)
                $src = MakeImage($section["PICTURE"]['SRC'],['w'=>150]);

              if($src){?>
                  <img src="<?=$src?>" alt="<?=$section["NAME"]?>">
              <?}else{?>
                  <img src="<?=$GLOBALS['OPT']['BLANK']?>" alt="<?=$section["NAME"]?>">
              <?}?>
          </div>
          <div class="catalog-list__card-descr"><?=mb_strtolower($section["NAME"])?></div>
      </a>

  <?}?>
  </div>
<?endif;?>
