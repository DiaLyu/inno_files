
        <div class=" row catalog">
            <?/*?>
            <div class="col-md-3 catalog__main-col">
                <?require_once($_SERVER['DOCUMENT_ROOT']."/includes/func/leftMenu.php");?>
            </div>
            <?*/?>
            <div class="catalog__main-col catalog-list catalog--special">
                <h1 class="catalog-list__sub-title">
                    Специальные предложения
                </h1>
                <div class="catalog-list__items-row">


                    <?foreach ($arResult['CATALOG'] as $item):?>
                        <a href="<?=$item['DETAIL_PAGE_URL']?>" class="catalog-list__item">
                            <div class="catalog-list__item-img">
                                <?if(!$item['DETAIL_PICTURE']) {
                                    $img = '/local/templates/inno-2025/images/nophoto_135x120.jpg';
                                } else {
                                    $img = CFile::GetPath($item['DETAIL_PICTURE']);
                                }?>
                                <img src="<?=MakeImage($img,['h'=>200,'w'=>160])?>" alt="">
                            </div>
                            <div class="catalog-list__item-descr"><?=$item['NAME']?></div>
                            <div class="catalog-list__item-special">Содержит спецпредложения!</div>
                            <?if($USER->IsAuthorized()):?>
                            <div class="catalog-list__item-price">от <?=$item['MIN_PRICE']?> ₽</div>
                            <?endif;?>
                        </a>
                    <?endforeach;?>


                </div>


            </div>
        </div>


