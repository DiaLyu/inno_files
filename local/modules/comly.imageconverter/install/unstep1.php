<?php

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Comly\ImageConverter\Queue\QueueTable;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

global $APPLICATION;

Loc::loadMessages(__FILE__);

$backups = 0;

if (Loader::includeModule('comly.imageconverter')) {
    try {
        $backups = (int) QueueTable::getCount(['!=BACKUP_PATH' => null]);
    } catch (\Throwable) {
    }
}
?>
<form action="<?= $APPLICATION->GetCurPage() ?>">
    <?= bitrix_sessid_post() ?>
    <input type="hidden" name="lang" value="<?= LANGUAGE_ID ?>">
    <input type="hidden" name="id" value="comly.imageconverter">
    <input type="hidden" name="uninstall" value="Y">
    <input type="hidden" name="step" value="2">
    <?php CAdminMessage::ShowMessage(Loc::getMessage('MOD_UNINST_WARN')); ?>
    <?php if ($backups > 0): ?>
        <?php CAdminMessage::ShowMessage(Loc::getMessage('COMLY_IMAGECONVERTER_UNINSTALL_HAS_BACKUPS', ['#COUNT#' => $backups])); ?>
    <?php endif; ?>
    <p><?= Loc::getMessage('MOD_UNINST_SAVE') ?></p>
    <p>
        <input type="checkbox" name="savedata" id="savedata" value="Y" checked>
        <label for="savedata"><?= Loc::getMessage('COMLY_IMAGECONVERTER_UNINSTALL_SAVE_DATA') ?></label>
    </p>
    <p>
        <input type="checkbox" name="delete_variants" id="delete_variants" value="Y" checked>
        <label for="delete_variants"><?= Loc::getMessage('COMLY_IMAGECONVERTER_UNINSTALL_DELETE_VARIANTS') ?></label>
    </p>
    <p>
        <input type="checkbox" name="delete_backups" id="delete_backups" value="Y">
        <label for="delete_backups"><?= Loc::getMessage('COMLY_IMAGECONVERTER_UNINSTALL_DELETE_BACKUPS') ?></label>
    </p>
    <input type="submit" name="inst" value="<?= Loc::getMessage('MOD_UNINST_DEL') ?>">
</form>
