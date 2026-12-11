<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

$path = $this->GetFolder() ;
$loader = $path . '/img/loading.gif';
?>
<div class="sections--single-slide splide">
    <div class="splide__track">
        <div class="splide__list">
            <?foreach($arResult["ITEMS"] as $arItem):?>
                <?
                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                ?>
                <?
                $pict = $arItem['DETAIL_PICTURE'] ? $arItem['DETAIL_PICTURE'] : $arItem['PREVIEW_PICTURE'];

                $arFileTmp = CFile::ResizeImageGet(
                    $pict,
                    array("width" => 311, "height" => 263),
                    BX_RESIZE_IMAGE_PROPORTIONAL,
                    true
                );
                $pict = $arFileTmp["src"];
                ?>
                <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="product--item splide__slide" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                    <div class="product--image js--lazy" data-type="background" data-src="<?=$pict?>" style="background-image: url('<?=$loader?>')"></div>
                    <div class="product--title"><?=$arItem['NAME']?></div>
                </a>
            <?endforeach;?>
        </div>
    </div>
</div>
