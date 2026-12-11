<p>
    <span class="lightgreen"><a href="/contacts/geography/">География деятельности компании "ООО "ИННО Имплант РУ"</a></span>
</p>
<?php
foreach ($arResult as $key => $address):?>
    <p>
        <span class="lightgreen"><?=$address['NAME']?> 
    <?if($address["NAME_DEALER"]['VALUE']):?>
            <?=$address["NAME_DEALER"]['VALUE']?>
    <?endif;?>

        <?if($address["WHERE_DEALER"]['VALUE']):?>
        <br/><?=$address["WHERE_DEALER"]['VALUE']?>
    <?endif;?></span>
    </p>
    <?=$address['~DETAIL_TEXT']?>
    <?if($address['ADDRESS']['VALUE']):?>
        <p>
            <strong>Адрес:</strong><?=$address['ADDRESS']['VALUE']?><br>
        </p>
    <?endif;?>
    <?if($address['PHONES']['VALUE']):
        foreach ($address['PHONES']['VALUE'] as $key_phone => $phone):?>
            <p>
                <?if($address['PHONES']['DESCRIPTION'][$key_phone]) {echo $address['PHONES']['DESCRIPTION'][$key_phone].': ';}?>
                <?=$phone?>
            </p>
        <?endforeach;
    endif;?>
    <?if($address['EMAIL']['VALUE']):
        foreach ($address['EMAIL']['VALUE'] as $key_email => $email):?>
            <p>
                Email: <a href="mailto:<?=$email?>" target="_blank"><?=$email?></a>
            </p>
        <?endforeach;
    endif;?>

    <?if($address["DESCRIPTION"]['VALUE']['TEXT']):?>
        <p>
           <?=htmlspecialchars_decode($address["DESCRIPTION"]['VALUE']['TEXT'])?>
        </p>
    <?endif;?>
    <?if($address["MAP"]['VALUE']):?>
        <div class="contacts-map">
            <?$APPLICATION->IncludeComponent(
                "bitrix:map.yandex.view",
                ".default",
                Array(
                    "COMPONENT_TEMPLATE" => ".default",
                    "CONTROLS" => array(0=>"SMALLZOOM",),
                    "INIT_MAP_TYPE" => "MAP",
                    "MAP_DATA" => $address["MAP"]['~VALUE'],
                    "MAP_HEIGHT" => "390",
                    "MAP_ID" => "",
                    "MAP_WIDTH" => $arParams['MAP_WIDTH'],
                    "OPTIONS" => array(0=>"ENABLE_DRAGGING",)
                )
            );?><br>
            <p>
                <br>
            </p>
        </div>
    <?
    endif;?>
    <?if($address["NEW_MAP"]['VALUE']['TEXT']):?>
        <div class="contacts-map">
            <?=htmlspecialchars_decode($address["NEW_MAP"]['VALUE']['TEXT'])?>
        </div>
    <?endif;?>
<?endforeach;?>