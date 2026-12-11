<div  class="geo-active">

    <?if($arResult['MAIN']){?>
    <div class="container">
        <?foreach ($arResult['MAIN'] as $arItem){
            ?><div class="geo-active__title-block-inno">
                <div class="geo-active__title-block-inno-left">
                    <?if($arItem['UF_NAME']){?>
                        <h1><?=$arItem['UF_NAME']?></h1>
                    <?}?>
                    <div class="diler-cards__text">
                        <?if($arItem['UF_ADRESS']){?>
                            <div class="diler-cards__address">
                                <span>Адрес:</span> <?=$arItem['UF_ADRESS']?>
                            </div>
                        <?}?>
                        <?if($arItem['UF_EMAIL']){?>
                            <div class="diler-cards__mail">
                                <span>Email:</span>
                                <a href="mailto:<?=$arItem['UF_EMAIL']?>" target="_blank"><?=$arItem['UF_EMAIL']?></a>
                            </div>
                        <?}?>
                        <?if($arItem['UF_PHONE']){?>
                            <div class="diler-cards__tel">
                                <p><?=$arItem['UF_PHONE']?></p>
                            </div>
                        <?}?>
                        <?if(!empty($arItem['ITEMS'])){
                            foreach ($arItem['ITEMS'] as $arContact){
                                ?><div class="contact-item" style="position: relative;">
                                    <?if($arContact['NAME']){?>
                                        <div class="manager-name"><?=$arContact['NAME']?>:</div>
                                    <?}?>
                                    <?if(!empty($arContact['EMAIL'])){?>
                                        <div class="diler-cards__mail">
                                            <span>Email: </span>
                                            <?foreach ($arContact['EMAIL'] as $email){?>
                                                <a href="mailto:<?=$email?>"
                                                   target="_blank"><?=$email?></a>
                                            <?}?>
                                        </div>
                                    <?}?>
                                    <?if(!empty($arContact['PHONES'])){?>
                                        <div class="diler-cards__tel">
                                            <?foreach ($arContact['PHONES'] as $phone){?>
                                                <p><?=$phone?></p>
                                            <?}?>
                                        </div>
                                    <?}?>
                                </div><?
                            }
                        }?>
                        <?if($arItem['UF_INN'] || $arItem['UF_KPP'] || $arItem['UF_OGRN']){?>
                        <div class="diler-cards__requisites">
                            <div>
                                <?if($arItem['UF_INN']){?>
                                ИНН: <?=$arItem['UF_INN']?><br/>
                                <?}?>
                                <?if($arItem['UF_KPP']){?>
                                КПП: <?=$arItem['UF_KPP']?><br/>
                                <?}?>
                                <?if($arItem['UF_OGRN']){?>
                                ОГРН: <?=$arItem['UF_OGRN']?>
                                <?}?>
                            </div>
                        </div>
                        <?}?>
                        <?if($arItem['UF_WIDJET']){?>
                            <div><?=$arItem['UF_WIDJET']?></div>
                        <?}?>
                        <?
                        $img = $arItem['UF_BOTTOM_LOGO'];
                        $img = $img ? \CFile::GetPath($img) : '';
                        if($img){?>
                            <div style="position:relative;">
                                <img src="<?=$img?>" alt="logo" class="logo"/>
                            </div>
                        <?}?>
                        <?if($arItem['UF_MAP_LINK']){?>
                            <a class="diler-cards__button diler-cards__button-maps"
                               href="<?=$arItem['UF_MAP_LINK']?>" rel="nofollow">Открыть
                                в приложении Яндекс.Карты</a>
                        <?}?>
                    </div>
                </div>
                <?
                $img = $arItem['UF_MAP_IMAGE'];
                $img = $img ? \CFile::GetPath($img) : '';

                if($img){?>
                <div class="geo-active__title-block-inno-right">
                    <a href="<?=$arItem['UF_MAP_LINK'] ?: 'javascript:void(0)'?>"
                       target="_blank" rel="nofollow">
                        <img src="<?=$img?>" alt="map" class="map">
                    </a>
                </div>
                <?}?>
            </div><?
        }?>
    </div>
    <?}?>
    <?if(!empty($arResult['ITEMS'])){?>
        <section class="diler-cards">
        <div class="container">
            <div class="diler-cards__wrapper">

                <?php
                foreach ($arResult['ITEMS'] as $key => $address):
                    if(!empty($address['NAME'])):
                    ?>

                    <div class="diler-cards__card-item">
                        <div class="diler-cards__descr-geo">
                            <?=$address['NAME']?>
                            <?if($address["NAME_DEALER"]['VALUE']):?>
                                <?=$address["NAME_DEALER"]['VALUE']?>
                            <?endif;?>

                        </div>
                        <div class="diler-cards__card js-diler-cards__card">
                            <div class="diler-cards__map">

                                <?if(!empty($address["PREVIEW_PICTURE"])):?>
                                <div class="contacts-map">
                                    <img class="contacts-map-img" src="<?=CFile::GetPath($address["PREVIEW_PICTURE"])?>" alt=""/>
                                    <?if(!empty($address["CODE"])):?>
                                        <a target="_blank" href="<?=$address["CODE"]?>" class="contacts-map-link">
                                            <img src="/local/components/devinsight/contacts/templates/inno-2025/yandex-maps.png" alt="yandex map"/>
                                            <span>Открыть в Яндекс Картах</span>
                                        </a>

                                    <?endif;?>

                                </div>
                                <?
                                endif;?>



                            </div>
                            <div class="diler-cards__text">
                                <div class="diler-cards__title js-diler-cards__title"><?=$address["WHERE_DEALER"]['VALUE']?></div>

                                <div class="diler-cards__address">
                                    <?if($address['ADDRESS']['VALUE']):?>
                                        <span>Адрес:</span> <?=$address['ADDRESS']['VALUE']?>
                                    <?endif;?>

                                </div>
                                <?if($address['EMAIL']['VALUE']):?>
                                <div class="diler-cards__mail">
                                        <?foreach ($address['EMAIL']['VALUE'] as $key_email => $email):?>
                                            <span>
                                                Email:
                                                </span>
                                            <a href="mailto:<?=$email?>" target="_blank"><?=$email?></a>

                                        <?endforeach;?>
                                </div>
                                <?endif;?>

                                <div class="diler-cards__tel">
                                    <?if($address['PHONES']['VALUE']):
                                        foreach ($address['PHONES']['VALUE'] as $key_phone => $phone):?>
                                            <p>
                                                <?if($address['PHONES']['DESCRIPTION'][$key_phone]) {echo $address['PHONES']['DESCRIPTION'][$key_phone].': ';}?>
                                                <?=$phone?>
                                            </p>
                                        <?endforeach;
                                    endif;?>

                                </div>
                                <div class="diler-cards__others">

                                    <?

                                    if(is_array($address["DESCRIPTION"]['VALUE']) && $address["DESCRIPTION"]['VALUE']['TEXT']):?>
                                        <p>
                                            <?=htmlspecialchars_decode($address["DESCRIPTION"]['VALUE']['TEXT'])?>
                                        </p>
                                    <?endif;?>
                                </div>
                                <?=$address['~DETAIL_TEXT']?>
                            </div>
                            <?if(!MOBILE_APPLICATION):?>
                                <?if(!empty($address["CODE"])):?>
                                <a href="<?=$address["CODE"]?>" target="_blank" class="diler-cards__button">Открыть на карте</a>
                                <?endif;?>
                            <?endif;?>

                        </div>
                    </div>


                <?endif;?>
                <?endforeach;?>



            </div>
        </div>
    </section>
    <?}?>
</div>
