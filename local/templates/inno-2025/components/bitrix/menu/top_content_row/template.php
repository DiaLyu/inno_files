<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<? $this->setFrameMode( true ); ?>
<?
$cnt = $arParams['COUNT_ITEM'];
if( !empty( $arResult ) ){
    $i = 1;
    ?>
    <ul id="list">
        <?foreach( $arResult as $key => $arItem ){
            if($i == $cnt + 1){
                ?><li class="li is--parent">
                     <div class="a"><span>Еще</span>
                        <svg width="8" height="5"><use xlink:href="#arrow--down" x="0" y="0"></use></svg>
                     </div>
                <ul class="menu--wrap">
                <?
            }
            ?>
            <li class="li <?=$arItem["SELECTED"] ? ' current' : ''?>">
                <a href="<?=$arItem["LINK"]?>">
                    <span><?=$arItem["TEXT"]?></span>
                </a>
            </li>
        <?
            $i++;
        }
        if ($i > $cnt){
            ?></ul></li><?
        }
        ?>
    </ul>
<?}?>
