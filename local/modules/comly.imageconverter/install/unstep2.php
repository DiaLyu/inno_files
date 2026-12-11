<?php

use Bitrix\Main\Localization\Loc;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

global $APPLICATION;

Loc::loadMessages(__FILE__);

CAdminMessage::ShowNote(Loc::getMessage('COMLY_IMAGECONVERTER_UNINSTALL_COMPLETE'));
?>
<form action="<?= $APPLICATION->GetCurPage() ?>">
    <input type="hidden" name="lang" value="<?= LANGUAGE_ID ?>">
    <input type="submit" value="<?= Loc::getMessage('MOD_BACK') ?>">
</form>
