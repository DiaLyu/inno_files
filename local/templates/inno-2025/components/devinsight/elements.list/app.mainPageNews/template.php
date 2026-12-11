<?foreach($arResult as $item):?>

    <div class="main__news-item">
        <div class="main__news-img">
            <?if(!empty($item['PREVIEW_PICTURE'])):?>
                <img src="<?=CFile::GetPath($item['PREVIEW_PICTURE'])?>" alt="news-img">
            <?else:?>
                <img src="/inno-verstka-site/src/img/news-img_1.png" alt="news-img">
            <?endif;?>
        </div>
        <div class="container">
            <div class="subtitle mt-4"><?=$item['NAME']?></div>
            <?=$item['~PROPERTY_LIST_TEXT_DESKTOP_VALUE']['TEXT']?>
            <?if($item['PROPERTY_DESKTOP_FLAG_HIDE_DETAIL_VALUE'] != 'Да'):?>
                <a href="<?=$item['DETAIL_PAGE_URL']?>" class="original-btn original-btn--active white-hover mt-3">узнать подробнее</a>
            <?endif;?>

        </div>
    </div>

<?endforeach;?>
