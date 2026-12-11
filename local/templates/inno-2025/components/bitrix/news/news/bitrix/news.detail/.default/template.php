<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="center-content-wrapper">
    <div class="announcement-wrapper">
        <?if(is_array($arResult["DETAIL_PICTURE"])):?>
            <img class="announcement-img" src="<?=\Rest\Image\Image::resize($arResult["DETAIL_PICTURE"]["ID"], ['width' => 350, 'height' => 350]);?>" alt="<?=$arResult["DETAIL_PICTURE"]["ALT"]?>"  title="<?=$arResult["DETAIL_PICTURE"]["ALT"]?>" />
        <?endif;?>

        <?=$arResult["DETAIL_TEXT"]?>

        <?if ($arResult['LINK_DOCS'] && !empty($arResult['LINK_DOCS'])) { ?>
            <div id="lightgallery" class="docs__items">
                <?foreach($arResult['LINK_DOCS'] as $doc) {
                    $file = \CFile::GetFileArray($doc['PROPERTY_FILE_VALUE']);
                    $preview = \CFile::GetFileArray($doc['PREVIEW_PICTURE']);
                    ?>
                    <div class="docs__item">
                        <div class="docs--img">
                            <a
                                href="<?= $preview['SRC'] ?>"
                                class="docs__item-image"
                                data-lg-size="1600-2400"
                                data-external-thumb-image="<?=$preview['SRC']?>"
                            >
                                <img src="<?=$preview['SRC']?>" alt="<?=$doc['NAME']?>" />
                            </a>
                        </div>
                        <a href="<?=$file['SRC']?>" class="docs__item-title" target="_blank" style="font-size: 16px;"><?=$doc['NAME']?></a>
                    </div>
                <? } ?>
            </div>
        <? } ?>

        <a href="<?=$arResult["LIST_PAGE_URL"]?>" class="goback">К списку новостей</a>
  </div>
</div>
