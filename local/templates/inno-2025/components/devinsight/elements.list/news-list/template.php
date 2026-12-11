<div class="news">
    <div class="container">

        <?foreach($arResult as $item):?>

        <div class="news__row">
            <div class="news__column-body">
                <div class="news__title title"><?=$item['NAME']?></div>
                <div class="news__date-text"><?=$item['PROPERTY_SUBLABEL_VALUE']?></div>
                <div class="news__descr"><?=$item['~PROPERTY_LIST_TEXT_DESKTOP_VALUE']['TEXT']?>
                </div>
                <?if($item['PROPERTY_DESKTOP_FLAG_HIDE_DETAIL_VALUE'] != 'Да'):?>
                <a href="<?=$item['DETAIL_PAGE_URL']?>" class="news__btn">Узнать подробнее</a>
                <?endif;?>
            </div>
            <div class="news__column-image">
                <?if(!empty($item['PREVIEW_PICTURE'])):?>
                <img src="<?=CFile::GetPath($item['PREVIEW_PICTURE'])?>" alt="news-img">
                <?else:?>
                    <img src="/inno-verstka-site/src/img/news-img_1.png" alt="news-img">
                <?endif;?>
            </div>
        </div>

        <?endforeach;?>

    </div>
</div>
