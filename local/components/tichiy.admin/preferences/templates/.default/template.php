<?
use \Bitrix\Main\Config\Option;

$APPLICATION->SetAdditionalCSS('/local/components/tichiy.admin/preferences/templates/.default/css/ion.rangeSlider.css');
$APPLICATION->SetAdditionalCSS('/local/components/tichiy.admin/preferences/templates/.default/css/ion.rangeSlider.skinFlat.css');
$APPLICATION->SetAdditionalCSS('/local/components/tichiy.admin/preferences/templates/.default/css/settings.css');

$APPLICATION->AddHeadScript('https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js');
$APPLICATION->AddHeadScript('/local/components/tichiy.admin/preferences/templates/.default/js/ion.rangeSlider.js');
$APPLICATION->AddHeadScript('/local/components/tichiy.admin/preferences/templates/.default/js/settings.js');

function printOptions($groups){
    $i = 0;

    foreach ($groups as $option) {
        if($option['CODE']) {
            $savedValue = unserialize(\Bitrix\Main\Config\Option::get('tichiy.admin', $option['CODE']));
            $savedValue = $savedValue ?: $option['VALUE'];
        }
        if($option['TYPE'] == 'hr'){
            ?><?php
        }else{
            ?><div class="settings--row" data-name="<?=$option['CODE']?>" data-type="<?=$option['TYPE']?>"><?php
        }
        ?>
        <?if ($option['TYPE'] != 'checkbox' && $option['NAME']) {?>
            <div class="settings--label">
                <?php
                if ($option['HINT'])
                    ShowJSHint($option['HINT']);
                ?>
                <label for="field_<?= $option['CODE']; ?>">
                    <?= $option['NAME']; ?>:
                </label>
            </div>
            <?php
            if ($option['AFTER_NAME']){
                ?><div class="settings--desc"><?=$option['AFTER_NAME']?></div><?
            }
        }

        if ($option['TYPE'] == 'checkbox') {
            ?>
            <div class="settings--content">
                <div class="settings--label">
                    <?php
                    if ($option['HINT'])
                        ShowJSHint($option['HINT']);

                    ?>
                    <input id="field_<?= $option['CODE']; ?>" type="<?= $option['TYPE']; ?>" name="<?= $option['CODE']; ?>" <?= ((int)$savedValue == 1) ? 'checked' : ''; ?>>
                    <label for="field_<?= $option['CODE']; ?>">
                        <?= $option['NAME']; ?>
                    </label>
                </div>
            </div>
            <?php
        }

        if ($option['TYPE'] == 'text') {
            ?>
            <div class="settings--content">
                <input id="field_<?= $option['CODE']; ?>" type="<?= $option['TYPE']; ?>" name="<?= $option['CODE']; ?>" size="30" value="<?=$savedValue?>">
            </div>

            <?php
        }

        if ($option['TYPE'] == 'number') {
            ?>
            <div class="settings--content">
                <input id="field_<?= $option['CODE']; ?>" type="<?= $option['TYPE']; ?>" name="<?= $option['CODE']; ?>" size="30" value="<?=$savedValue?>">
            </div>

            <?php
        }

        if ($option['TYPE'] === 'textarea') {
            ?>
            <div class="settings--content">
                <textarea id="field_<?= $option['CODE']; ?>" name="<?= $option['CODE']; ?>" cols="75" rows="10"><?=$savedValue; ?></textarea>
            </div>
            <?php
        }

        if ($option['TYPE'] == 'password') {
            ?>
            <div class="settings--content">
                <input id="field_<?= $option['CODE']; ?>" type="<?= $option['TYPE']; ?>" name="<?= $option['CODE']; ?>" size="30" value="<?=$savedValue?>">
            </div>

            <?php
        }

        if ($option['TYPE'] == 'date') {
            ?>
            <div class="settings--content">
                <input type="text" id="field_<?= $option['CODE']; ?>" value="<?=$savedValue?>" name="<?= $option['CODE']; ?>" onclick="BX.calendar({node: this, field: this, bTime: false});">
            </div>

            <?php
        }

        if ($option['TYPE'] === 'file') {
            ?>
            <div class="settings--content">
                <?
                //if($option['CODE'] != 'dig--gal') {
                    $fileParams = array(
                        "name" => 'options[' . $option['CODE'] . ']',
                        "description" => false,
                        "upload" => true,
                        "allowUpload" => "A",
                        "medialib" => true,
                        "fileDialog" => true,
                        "cloud" => true,
                        "delete" => true,
                        "maxCount" => $option['MAX'] ?: 1
                    );

                    if ($option['EXT'])
                        $fileParams['allowUploadExt'] = $option['EXT'];

                    echo \Bitrix\Main\UI\FileInput::createInstance($fileParams)->show($savedValue);
                //}else{

                    /*?><?
                    global $APPLICATION;
                    $APPLICATION->IncludeComponent("bitrix:main.file.input", "drag_n_drop", Array(

                        "INPUT_NAME"=> $option['CODE'],
                        "MULTIPLE"=>"Y",
                        "MODULE_ID"=>"iblock",
                        "ALLOW_UPLOAD"=>"I",
                        "ALLOW_UPLOAD_EXT"=>"",
                        "INPUT_CAPTION" => "Добавить фото",
                        "INPUT_VALUE" => $savedValue
                    ),

                        false
                    );?><?
                    */
                    /*?>
                    <div id="file-dropzone">
                        <p>Перетащите сюда файлы или кликните, чтобы выбрать</p>
                        <input
                                type="file"
                                id="file-input"
                                name="<?=$option['CODE']?>[]"
                                value="<?=$savedValue?>"
                                <?if($option['MAX'] && $option['MAX'] > 1){?>
                                multiple
                                <?}?>
                        >
                    </div>
                    <div id="preview-container"></div>
                    <?*/
                //}
                    /*?>
                            <input id="field_<?= $option['CODE']; ?>" type="<?= $option['TYPE']; ?>" name="options[<?= $option['CODE']; ?>]" size="30" value="<?= (mb_strlen($value) > 0) ? $value : ''; ?>">
                            <?*/?>
            </div>
            <?php
        }

        if ($option['TYPE'] === 'custom') {
            if($option['CODE'] == 'order--check'){
                ?><div class="custom--box">
                    <input type="text" class="js--order-id" />
                    <div class="button--main js--check-order">Проверить</div>
                </div>
                <div class="custom--results js--check-order-result"></div>
                <?
            }
        }

        if ($option['TYPE'] === 'prop') {
            if($option['IBLOCK_ID']){
                $arFilter = array('IBLOCK_ID' => $option['IBLOCK_ID'], 'ACTIVE' => 'Y');

                if(!empty($option['PROPERTY_TYPE'])){
                    $arFilter['=PROPERTY_TYPE'] = $option['PROPERTY_TYPE'];
                }

                $rsProperty = \Bitrix\Iblock\PropertyTable::getList(array(
                    'filter' => $arFilter,
                ))->fetchAll();

                if(!empty($rsProperty)){
                    $decoded = [];
                    $selected = '';

                    if ($savedValue){
                        $decoded = json_decode($savedValue);

                        foreach ($rsProperty as $arProp){
                            if(in_array($arProp['ID'],$decoded)){
                                $selected .= $arProp['ID'] . ' - ' . $arProp['NAME'] . ' [' . $arProp['CODE'] .  ']' . '<br>';
                            }
                        }
                    }

                    if(!$selected){
                        $selected = 'Сделайте выбор';
                    }
                    ?><div class="select--list">
                    <div class="select--list-visible"><span><?=$selected?></span><svg><use xlink:href="#svg--arrow-down"></use></svg></div>
                    <div class="select--list-items">
                        <div class="select--list-search">
                            <input type="text" class="js--select-search">
                            <div class="select--search-clean"><svg width="8" height="8"><path d="M3.05694 3.99975L0.228516 1.17132L1.17132 0.228516L3.99975 3.05694L6.82818 0.228516L7.77099 1.17132L4.94256 3.99975L7.77099 6.82818L6.82818 7.77099L3.99975 4.94256L1.17132 7.77099L0.228516 6.82818L3.05694 3.99975Z" /></svg></div>
                        </div>
                        <div class="select--list-box">
                            <?foreach ($rsProperty as $arProp){
                                $selected = '';

                                if(in_array($arProp['ID'],$decoded)){
                                    $selected = 'selected';
                                }

                                ?><div class="select--list-item <?=$selected?>" data-value="<?=$arProp['ID']?>"><span><?=$arProp['ID']?> - <?=$arProp['NAME']?> [<?=$arProp['CODE']?>]</span></div><?
                            }?>
                        </div>
                        <?/*?><div class="select--list-item selected"><span>По индексу сортировки (возрастание)</span></div><?*/?>
                    </div>
                    <input type="hidden" name="<?=$option['CODE']?>" value="<?=htmlspecialchars($savedValue)?>">
                    </div><?
                }
            }
        }

        if ($option['TYPE'] === 'hr') {
            ?><hr /><?
        }

        if($option['TYPE'] == 'hr'){
            ?><?php
        }else{
            ?></div><?php
        }
        $i++;
    }
}
?>
<svg style="display: none">
    <symbol id="svg--loader" viewBox="0 0 128 128">
        <rect x="0" y="0" width="100%" height="100%" fill="transparent" /><g><path d="M59.6 0h8v40h-8V0z" fill="#000000"/><path d="M59.6 0h8v40h-8V0z" fill="#cccccc" transform="rotate(30 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#cccccc" transform="rotate(60 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#cccccc" transform="rotate(90 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#cccccc" transform="rotate(120 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#b2b2b2" transform="rotate(150 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#999999" transform="rotate(180 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#7f7f7f" transform="rotate(210 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#666666" transform="rotate(240 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#4c4c4c" transform="rotate(270 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#333333" transform="rotate(300 64 64)"/><path d="M59.6 0h8v40h-8V0z" fill="#191919" transform="rotate(330 64 64)"/><animateTransform attributeName="transform" type="rotate" values="0 64 64;30 64 64;60 64 64;90 64 64;120 64 64;150 64 64;180 64 64;210 64 64;240 64 64;270 64 64;300 64 64;330 64 64" calcMode="discrete" dur="1080ms" repeatCount="indefinite"></animateTransform></g>
    </symbol>
</svg>

<script>
    var times = ['00:00', '00:05', '00:10', '00:15', '00:20', '00:25', '00:30', '00:35', '00:40', '00:45', '00:50', '00:55', '01:00', '01:05', '01:10', '01:15', '01:20', '01:25', '01:30', '01:35', '01:40', '01:45', '01:50', '01:55', '02:00', '02:05', '02:10', '02:15', '02:20', '02:25', '02:30', '02:35', '02:40', '02:45', '02:50', '02:55', '03:00', '03:05', '03:10', '03:15', '03:20', '03:25', '03:30', '03:35', '03:40', '03:45', '03:50', '03:55', '04:00', '04:05', '04:10', '04:15', '04:20', '04:25', '04:30', '04:35', '04:40', '04:45', '04:50', '04:55', '05:00', '05:05', '05:10', '05:15', '05:20', '05:25', '05:30', '05:35', '05:40', '05:45', '05:50', '05:55', '06:00', '06:05', '06:10', '06:15', '06:20', '06:25', '06:30', '06:35', '06:40', '06:45', '06:50', '06:55', '07:00', '07:05', '07:10', '07:15', '07:20', '07:25', '07:30', '07:35', '07:40', '07:45', '07:50', '07:55', '08:00', '08:05', '08:10', '08:15', '08:20', '08:25', '08:30', '08:35', '08:40', '08:45', '08:50', '08:55', '09:00', '09:05', '09:10', '09:15', '09:20', '09:25', '09:30', '09:35', '09:40', '09:45', '09:50', '09:55', '10:00', '10:05', '10:10', '10:15', '10:20', '10:25', '10:30', '10:35', '10:40', '10:45', '10:50', '10:55', '11:00', '11:05', '11:10', '11:15', '11:20', '11:25', '11:30', '11:35', '11:40', '11:45', '11:50', '11:55', '12:00', '12:05', '12:10', '12:15', '12:20', '12:25', '12:30', '12:35', '12:40', '12:45', '12:50', '12:55', '13:00', '13:05', '13:10', '13:15', '13:20', '13:25', '13:30', '13:35', '13:40', '13:45', '13:50', '13:55', '14:00', '14:05', '14:10', '14:15', '14:20', '14:25', '14:30', '14:35', '14:40', '14:45', '14:50', '14:55', '15:00', '15:05', '15:10', '15:15', '15:20', '15:25', '15:30', '15:35', '15:40', '15:45', '15:50', '15:55', '16:00', '16:05', '16:10', '16:15', '16:20', '16:25', '16:30', '16:35', '16:40', '16:45', '16:50', '16:55', '17:00', '17:05', '17:10', '17:15', '17:20', '17:25', '17:30', '17:35', '17:40', '17:45', '17:50', '17:55', '18:00', '18:05', '18:10', '18:15', '18:20', '18:25', '18:30', '18:35', '18:40', '18:45', '18:50', '18:55', '19:00', '19:05', '19:10', '19:15', '19:20', '19:25', '19:30', '19:35', '19:40', '19:45', '19:50', '19:55', '20:00', '20:05', '20:10', '20:15', '20:20', '20:25', '20:30', '20:35', '20:40', '20:45', '20:50', '20:55', '21:00', '21:05', '21:10', '21:15', '21:20', '21:25', '21:30', '21:35', '21:40', '21:45', '21:50', '21:55', '22:00', '22:05', '22:10', '22:15', '22:20', '22:25', '22:30', '22:35', '22:40', '22:45', '22:50', '22:55', '23:00', '23:05', '23:10', '23:15', '23:20', '23:25', '23:30', '23:35', '23:40', '23:45', '23:50', '23:55', '24:00'];
</script>

<form class="settings_form" name='settings_form' method='POST' action='<?= POST_FORM_ACTION_URI; ?>'>
    <div class="settings--box">
        <div class="settings--menu"><?
            $i = 0;
            foreach ($arResult['OPTIONS'] as $optionGroup) {
                ?><div class="heading opt--section <?=$i==0 && !$_COOKIE['SELECTED_OPTION'] ? ' --selected' : ''?> <?=$_COOKIE['SELECTED_OPTION'] == "tab-" . $optionGroup['CLASS'] ? ' --selected' : ''?>" data-name="tab-<?=$optionGroup['CLASS']; ?>"><?=$optionGroup['NAME']; ?></div><?
                $i++;
            }
            ?></div>
        <div class="settings--tabs">
            <div class="settings--buttons">
                <div class="settings--button">Применить</div>
            </div>
            <?php
            $i = 0;
            foreach ($arResult['OPTIONS'] as $optionGroup) {
                ?><div class="settings--tab <?=$i==0 && !$_COOKIE['SELECTED_OPTION'] ? ' --selected' : ''?> <?=$_COOKIE['SELECTED_OPTION'] == "tab-" . $optionGroup['CLASS'] ? ' --selected' : ''?> tab-<?=$optionGroup['CLASS']?>"><?php

                if($optionGroup['DESCRIPTION']){
                    ?><div class="settings--block-desc"><?=$optionGroup['DESCRIPTION']?></div><?
                }

                printOptions($optionGroup['ITEMS']);

                if(is_array($optionGroup['GROUPS'])){
                    foreach ($optionGroup['GROUPS'] as $k => $group) {
                        ?><div class="settings--block">
                        <div class="settings--block-name" data-code="<?=$group['CODE']?>"><?=$group['NAME']?></div>
                        <div class="settings--block-box"><?
                            if($group['LABEL']){
                                ?><div class="settings--block-label"><?=$group['LABEL']?></div><?
                            }
                            if($group['DESCRIPTION']){
                                ?><div class="settings--block-desc"><?=$group['DESCRIPTION']?></div><?
                            }
                            printOptions($group['ITEMS']);
                            ?></div></div><?
                    }
                }

                if ($optionGroup['INCLUDE_FILE']){
                    ?><div class="log--box">
                    <div class="log--name"><?=$optionGroup['INCLUDE_TITLE']?></div>
                    <div class="log--date">
                        <span class="name">Дата запуска</span>
                        <span class="value"><?=$optionGroup['INCLUDE_DATE_TIME'];?></span>
                    </div>
                    <?echo file_get_contents($optionGroup['INCLUDE_FILE']);?>
                    </div><?
                }
                ?></div><?
                $i++;
            }
            ?>
            <div class="settings--buttons">
                <div class="settings--button">Применить</div>
            </div>
        </div>
    </div>
    <div class="loader--box"><svg><use xlink:href="#svg--loader" x="0" y="0"></use></svg></div>
</form>