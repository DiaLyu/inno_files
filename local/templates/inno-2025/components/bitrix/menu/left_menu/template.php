<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

if(empty($arResult)){
	return;
}
?>
<a class="personal-main__menu-toggle d-block d-md-none js-personal-main__menu-toggle"
   href="#">Раскрыть меню раздела</a>
<div class="personal-main__menu d-none d-md-block">
    <?foreach($arResult as $item):?>
    <a href="<?=$item['LINK']?>" class="personal-main__menu-item">
        <div class="personal-main__menu-image"><img src="<?=$item['PARAMS']['ICON']?>" alt="box">
        </div>
        <div class="personal-main__menu-descr"><?=$item['TEXT']?></div>

    </a>
    <?endforeach;?>

</div>
