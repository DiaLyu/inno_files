<?if(count($arResult['CATALOG']) > 0):?>
<p class="welcome-text">Уважаемый клиент, в данном разделе собраны все позиции нашего каталога, имеющие спецпредложение</p>
<div class="content-holder">
        <?foreach ($arResult['CATALOG'] as $item):
            ?>
            <?//pref($item);?>
            <div class="bar">
                <div class="bar-wrapper">
                    <div class="bar-line" style="background: #78a6d8"></div>
                    <a href="<?=$item['DETAIL_PAGE_URL']?>" class="bar-image" style="height: 160px;">
                        <?if(!$item['DETAIL_PICTURE']) {
                            $img = '/local/templates/inno-2025/images/nophoto_135x120.jpg';
                        } else {
                            $img = CFile::GetPath($item['DETAIL_PICTURE']);
                        }?>
                        <img src="<?=$img?>" alt="">
                    </a>
                    <div class="bar-name">
                        <a href="<?=$item['DETAIL_PAGE_URL']?>"><?=$item['NAME']?></a>
                    </div>
                    <div class="bar-price">
                        <?if($item['MIN_PRICE']):?>
                            <span>от <?=$item['MIN_PRICE']?> руб.</span>
                        <?endif;?>
                    </div>
                    <div class="bar-footer">
                        <a href="<?=$item['DETAIL_PAGE_URL']?>" class="bar-button btn btn-blue">Подробнее</a>
                    </div>
                </div>
            </div>
        <?endforeach;?>
</div>
    <?else:?>
<p class="welcome-text">Сейчас нет ни одного активного спецпредложения</p>
    <?endif;?>
