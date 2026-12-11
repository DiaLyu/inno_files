<?php

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Image\Filesystem;
use Comly\ImageConverter\Image\Maintenance;
use Comly\ImageConverter\Install\Migrator;
use Comly\ImageConverter\Module;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

Loc::loadMessages(__FILE__);

class comly_imageconverter extends CModule
{
    public $MODULE_ID = 'comly.imageconverter';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;
    public $MODULE_GROUP_RIGHTS = 'Y';

    private const MIN_PHP_VERSION = '8.1.0';

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('COMLY_IMAGECONVERTER_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('COMLY_IMAGECONVERTER_MODULE_DESCRIPTION');
        $this->PARTNER_NAME = Loc::getMessage('COMLY_IMAGECONVERTER_PARTNER_NAME');
        $this->PARTNER_URI = Loc::getMessage('COMLY_IMAGECONVERTER_PARTNER_URI');
    }

    public function DoInstall()
    {
        global $APPLICATION;

        if (version_compare(PHP_VERSION, self::MIN_PHP_VERSION, '<')) {
            $APPLICATION->ThrowException(Loc::getMessage('COMLY_IMAGECONVERTER_INSTALL_PHP_VERSION', ['#VERSION#' => self::MIN_PHP_VERSION]));
            $APPLICATION->IncludeAdminFile(Loc::getMessage('COMLY_IMAGECONVERTER_INSTALL_TITLE'), __DIR__ . '/step.php');

            return false;
        }

        ModuleManager::registerModule($this->MODULE_ID);

        try {
            $this->InstallDB();
        } catch (\Throwable $exception) {
            $this->UnInstallEvents();
            $this->UnInstallFiles();
            ModuleManager::unRegisterModule($this->MODULE_ID);
            $APPLICATION->ThrowException($exception->getMessage());
        }

        $APPLICATION->IncludeAdminFile(Loc::getMessage('COMLY_IMAGECONVERTER_INSTALL_TITLE'), __DIR__ . '/step.php');

        return true;
    }

    public function DoUninstall()
    {
        global $APPLICATION;

        $request = Application::getInstance()->getContext()->getRequest();

        if ((int) $request->get('step') < 2) {
            $APPLICATION->IncludeAdminFile(Loc::getMessage('COMLY_IMAGECONVERTER_UNINSTALL_TITLE'), __DIR__ . '/unstep1.php');

            return false;
        }

        if (!check_bitrix_sessid()) {
            return false;
        }

        $this->includeModuleClasses();

        try {
            if ($request->get('delete_variants') === 'Y') {
                Module::get(Maintenance::class)->purgeVariants();
            }

            if ($request->get('delete_backups') === 'Y') {
                Module::get(Filesystem::class)->deleteDirectory(Module::get(Paths::class)->backupDirectory());
            }
        } catch (\Throwable $exception) {
            // Файлы можно удалить и вручную, удаление модуля не прерываем.
            $APPLICATION->ThrowException($exception->getMessage());
        }

        (new Migrator())->uninstall($request->get('savedata') === 'Y');
        ModuleManager::unRegisterModule($this->MODULE_ID);

        $APPLICATION->IncludeAdminFile(Loc::getMessage('COMLY_IMAGECONVERTER_UNINSTALL_TITLE'), __DIR__ . '/unstep2.php');

        return true;
    }

    public function InstallDB()
    {
        $this->includeModuleClasses();
        (new Migrator())->migrate();

        return true;
    }

    public function UnInstallDB()
    {
        $this->includeModuleClasses();
        (new Migrator())->dropData();

        return true;
    }

    public function InstallEvents()
    {
        // Регистрируются в InstallDB().
        return true;
    }

    public function UnInstallEvents()
    {
        $this->includeModuleClasses();
        (new Migrator())->unregisterEvents();

        return true;
    }

    public function InstallFiles()
    {
        // Копируются в InstallDB().
        return true;
    }

    public function UnInstallFiles()
    {
        $this->includeModuleClasses();
        (new Migrator())->removeFiles();

        return true;
    }

    public function GetModuleRightList()
    {
        return [
            'reference_id' => ['D', 'R', 'W'],
            'reference' => [
                '[D] ' . Loc::getMessage('COMLY_IMAGECONVERTER_RIGHT_DENIED'),
                '[R] ' . Loc::getMessage('COMLY_IMAGECONVERTER_RIGHT_READ'),
                '[W] ' . Loc::getMessage('COMLY_IMAGECONVERTER_RIGHT_WRITE'),
            ],
        ];
    }

    /**
     * До регистрации модуля автозагрузчик Bitrix его классы не видит.
     */
    private function includeModuleClasses(): void
    {
        if (ModuleManager::isModuleInstalled($this->MODULE_ID)) {
            Loader::includeModule($this->MODULE_ID);

            return;
        }

        Loader::registerNamespace('Comly\\ImageConverter', dirname(__DIR__) . '/lib');
    }
}
