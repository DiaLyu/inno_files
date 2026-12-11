<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div class="catalog__main-col">
    <?
    $APPLICATION->SetTitle(@$arResult["SECTION"]["NAME"]);
    ?>
    <h1>
        <?
        if(!empty($arResult["SECTION"]["NAME"])){
            print($arResult["SECTION"]["NAME"]);
        }else{
            print("Каталог товаров");
        }

        ?>
    </h1>
    <?if(!empty($arResult["SECTIONS"])){
        $arViewStyles = array(
            'LIST' => array(
                'CONT' => 'bx_sitemap',
                'TITLE' => 'bx_sitemap_title',
                'LIST' => 'bx_sitemap_ul',
            ),
            'LINE' => array(
                'CONT' => 'bx_catalog_line',
                'TITLE' => 'bx_catalog_line_category_title',
                'LIST' => 'bx_catalog_line_ul',
                'EMPTY_IMG' => $this->GetFolder().'/images/line-empty.png'
            ),
            'TEXT' => array(
                'CONT' => 'bx_catalog_text',
                'TITLE' => 'bx_catalog_text_category_title',
                'LIST' => 'bx_catalog_text_ul'
            ),
            'TILE' => array(
                'CONT' => 'bx_catalog_tile',
                'TITLE' => 'bx_catalog_tile_category_title',
                'LIST' => 'bx_catalog_tile_ul',
                'EMPTY_IMG' => $this->GetFolder().'/images/tile-empty.png'
            )
        );
        $arCurView = $arViewStyles[$arParams['VIEW_MODE']];

        $strSectionEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_EDIT");
        $strSectionDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_DELETE");
        $arSectionDeleteParams = array("CONFIRM" => GetMessage('CT_BCSL_ELEMENT_DELETE_CONFIRM'));

        ?>
        <div class="section--list">
          <?
          foreach ($arResult["SECTIONS"] as $arSection) {
              $this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
              $this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);

              $isParent = !empty($arSection['SUBSECTIONS']);
              ?>
              <div class="section--item <?=$isParent ? 'section--parent' : ''?>" id="<? echo $this->GetEditAreaId($arSection['ID']); ?>">
                  <div class="section--front">
                      <div class="section--image-box">
                          <div class="section--image">
                              <img src="<?=$arSection['PICTURE']['src']?>" alt="<?=$arSection["NAME"]?>" />
                          </div>
                      </div>
                      <div class="secion--text">
                          <div class="secion--name"><?=$arSection["NAME"]?></div>
                          <?if($arSection["DESCRIPTION"]){?>
                            <div class="secion--sub"><?=$arSection["DESCRIPTION"]?></div>
                          <?}?>
                      </div>
                      <a href="<?=$arSection['SECTION_PAGE_URL']?>" class="section--front-link"></a>
                  </div>
                  <?if($isParent){?>
                      <div class="section--back">
                        <?foreach ($arSection['SUBSECTIONS'] as $arSubItem){
                            ?><a href="<?=$arSubItem['SECTION_PAGE_URL']?>"><span><?=$arSubItem['NAME']?></span></a><?
                        }?>
                      </div>
                  <?}?>
              </div>
          <?}?>
        </div>
    <?}?>
  <?if(isset($arResult["SECTION"]["UF_DESC"]) && strlen($arResult["SECTION"]["UF_DESC"]) > 0){?>
      <div class="catalog-section-bottom"><?=$arResult["SECTION"]["UF_DESC"]?></div>
  <?}?>
