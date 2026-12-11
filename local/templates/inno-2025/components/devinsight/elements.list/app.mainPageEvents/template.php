<?foreach($arResult as $item):?>

    <div class="swiper-slide"><a href="/events/<?=$arEvent['CODE']?>/"><img src="<?=CFile::GetPath($item['PROPERTY_APP_MAIN_BANNER_VALUE'])?>"/></a></div>

<?endforeach;?>
