<?php

use Bitrix\Main\Localization\Loc;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

global $APPLICATION;

Loc::loadMessages(__FILE__);

if ($exception = $APPLICATION->GetException()) {
    CAdminMessage::ShowMessage([
        'TYPE' => 'ERROR',
        'MESSAGE' => Loc::getMessage('MOD_INST_ERR'),
        'DETAILS' => $exception->GetString(),
        'HTML' => true,
    ]);
} else {
    CAdminMessage::ShowMessage([
        'TYPE' => 'OK',
        'MESSAGE' => Loc::getMessage('COMLY_IMAGECONVERTER_INSTALL_COMPLETE'),
        'DETAILS' => Loc::getMessage('COMLY_IMAGECONVERTER_INSTALL_NEXT', [
            '#SETTINGS_URL#' => '/bitrix/admin/settings.php?lang=' . LANGUAGE_ID . '&mid=comly.imageconverter&mid_menu=1',
        ]),
        'HTML' => true,
    ]);
}
?>
<form action="<?= $APPLICATION->GetCurPage() ?>">
    <input type="hidden" name="lang" value="<?= LANGUAGE_ID ?>">
    <input type="submit" value="<?= Loc::getMessage('MOD_BACK') ?>">
</form>
