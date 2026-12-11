<?php
/**
 * @global CMain $APPLICATION
 */

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

if (!check_bitrix_sessid()) {
    return;
}

echo(CAdminMessage::ShowNote(Loc::getMessage('INNO_MAIN_UNSTEP_BEFORE') . ' ' . Loc::getMessage('INNO_MAIN_UNSTEP_AFTER')));
?>

<form action="<?php echo($APPLICATION->GetCurPage()); ?>">
    <input type="hidden" name="lang" value="<?php echo(LANG); ?>"/>
    <input type="submit" value="<?php echo(Loc::getMessage('INNO_MAIN_UNSTEP_SUBMIT_BACK')); ?>">
</form>