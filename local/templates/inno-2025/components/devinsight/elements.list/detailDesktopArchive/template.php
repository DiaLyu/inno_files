<?php
    $arEvent = $arResult[0];
?>
<div class="events-details events-details-archive">
    <div class="events-details__header-block">
        <div class="container">
            <div class="events-details__row">
                <div class="events-details__descr">
                    <div class="events-details__title"><?=$arEvent['~PROPERTY_DETAIL_TOP_NAME_VALUE']['TEXT']?></div>
                    <div class="events-details__text"><?=$arEvent['~PROPERTY_DETAIL_TOP_NAME_DESCR_VALUE']['TEXT']?></div>
                    <div class="events-details__date">Курс прошел <?=$arEvent['PROPERTY_DETAIL_TOP_DATE_VALUE']?></div>
                </div>
            </div>

                    <div class="module-block__descr-block" <?if(!MOBILE_APPLICATION):?>id="photos"<?endif;?>>
                        <div class="module-block__title details-title details-title_white">Фотогалерея</div>

                    </div>
                    <div class="module-photos__photos-list js-module-photos__photos-list" >
                        <?
                        foreach($arEvent['MULTIPLE_PROPERTIES']['ARCHIVE_PHOTOS'] as $val):
                            $photo = CFile::GetPath($val['VALUE']);
                            ?>
                            <a href="<?=$photo?>" class="fancybox" data-fancybox="gallery" data-fancybox-group="gallery" data-turbo="false">
                                <img src="<?=MakeImage($photo,['h'=>100, 'w'=>140,'zc'=>1]);?>" alt=""/>
                            </a>
                        <?endforeach;?>
                    </div>

        </div>
    </div>
    <div class="lead-block descr-meet" style="margin-top: 0px;">
        <div class="container">
            <div class="lead-block__row" style="padding-top: 15px;">
                <div class="lead-block__image"><img src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_SPEAKER_IMAGE_VALUE'])?>" alt=""></div>
                <div class="lead-block__descr-block">
                    <div class="lead-block__whois">спикер</div>
                    <div class="lead-block__name details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_SPEAKER_NAME_VALUE']?></div>
                    <div class="lead-block__text details-text"><?=$arEvent['PROPERTY_DETAIL_SPEAKER_SPEC_VALUE']?></div>
                    <div class="lead-block__education details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_SPEAKER_LABEL_VALUE']?></div>
                    <ul class="details-text__education-list education-list">
                        <?=$arEvent['~PROPERTY_DETAIL_SPEAKER_TEXT_VALUE']['TEXT']?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?
    if(
            !empty($arEvent['PROPERTY_DETAIL_SPEAKER2_NAME_VALUE'])
    ):
        ?>
    <div class="lead-block">
        <div class="container">
            <div class="lead-block__row">
                <div class="lead-block__image"><img src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_SPEAKER2_IMAGE_VALUE'])?>" alt=""></div>
                <div class="lead-block__descr-block">
                    <div class="lead-block__whois">спикер</div>
                    <div class="lead-block__name details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_SPEAKER2_NAME_VALUE']?></div>
                    <div class="lead-block__text details-text"><?=$arEvent['PROPERTY_DETAIL_SPEAKER2_SPEC_VALUE']?></div>
                    <div class="lead-block__education details-title details-title_blue"><?=$arEvent['PROPERTY_DETAIL_SPEAKER2_LABEL_VALUE']?></div>
                    <ul class="details-text__education-list education-list">
                        <?=$arEvent['~PROPERTY_DETAIL_SPEAKER2_TEXT_VALUE']['TEXT']?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?endif;?>

    <div class="container">
        <?
        for($i = 1;$i <= 10;$i++){
            if(
                !empty($arEvent['~PROPERTY_DETAIL_BLOCK'.$i.'_TEXT_VALUE']['TEXT'])
            ):?>
                <section class="descr-meet">
                    <div class="descr-meet__body">
                        <div class="descr-meet__descr-column">
                            <div class="descr-meet__title"><?=$arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_TITLE_VALUE']['TEXT']?$arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_TITLE_VALUE']['TEXT']:"&nbsp;"?></div>
                            <div class="descr-meet__white-block">
                                <?=$arEvent['~PROPERTY_DETAIL_BLOCK'.$i.'_TEXT_VALUE']['TEXT']?>
                            </div>
                        </div>
                        <div class="descr-meet__img-column">
                            <?if(!empty($arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_IMAGE_VALUE'])):?>
                                <img
                                        src="<?=CFile::GetPath($arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_IMAGE_VALUE'])?>"
                                        data-src="<?=MakeImage(CFile::GetPath($arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_IMAGE_VALUE']),['w'=>400]);?>"
                                        alt="">
                            <?endif;?>
                        </div>
                    </div>
                </section>
            <?endif;
        }
        ?>
    </div>
<br/><br/>

</div>

<script>
    if(window.MOBILE_APPLICATION){
        $(document).on('turbo:render', function () {
            initBlueImpGallery($(".js-module-photos__photos-list").get(0));
        });
    }
    $(function(){
        initBlueImpGallery($(".js-module-photos__photos-list").get(0));
    })
</script>
