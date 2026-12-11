<?
IncludeModuleLangFile(__FILE__);

use Bitrix\Main\Loader;
use Bitrix\Main\EventManager;
use Tichiy\Admin\EventsHandler;

class tichiy_admin extends CModule
{
    var $MODULE_ID = 'tichiy.admin';
    var $MODULE_VERSION;
    var $MODULE_VERSION_DATE;
    var $MODULE_NAME;
    var $MODULE_DESCRIPTION;
    var $MODULE_CSS;
    var $MODULE_GROUP_RIGHTS = 'Y';
    var $PARTNER_NAME = 'tichiy';
    var $PARTNER_URL = 'https://tichiy.ru';

    public function __construct()
    {
        $arModuleVersion = array();
        $path = str_replace("\\", '/', __FILE__);
        $path = substr($path, 0, strlen($path) - strlen('/index.php'));
        include($path . '/version.php');

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];

        $this->MODULE_NAME = '[AT] Настройки';
        $this->MODULE_DESCRIPTION = 'Модуль содержит настройки и другие компоненты необходимые для работы сайта';
    }

    function InstallDB()
    {
    }

    function UnInstallDB()
    {
    }

    function InstallFiles()
    {
        CopyDirFiles($_SERVER['DOCUMENT_ROOT'] . '/local/modules/' . $this->MODULE_ID . '/install/admin', $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin', true, true);
        CopyDirFiles($_SERVER['DOCUMENT_ROOT'] . '/local/modules/' . $this->MODULE_ID . '/install/root', $_SERVER['DOCUMENT_ROOT'] . '/', true, true);
        CopyDirFiles($_SERVER['DOCUMENT_ROOT'] . '/local/modules/' . $this->MODULE_ID . '/components', $_SERVER['DOCUMENT_ROOT'] . '/local/components', true, true);

        return true;
    }

    function UnInstallFiles()
    {
        DeleteDirFiles($_SERVER['DOCUMENT_ROOT'] . '/local/module/' . $this->MODULE_ID . '/install/admin', $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin');
        DeleteDirFiles($_SERVER['DOCUMENT_ROOT'] . '/local/modules/' . $this->MODULE_ID . '/components/tichiy.admin/preferences/templates/.default', $_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.admin/preferences/templates/.default');
        DeleteDirFiles($_SERVER['DOCUMENT_ROOT'] . '/local/modules/' . $this->MODULE_ID . '/components/tichiy.admin/preferences', $_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.admin/preferences');

        rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.admin/preferences/templates/.default');
        rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.admin/preferences/templates');
        rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.admin/preferences');

        rmdir($_SERVER['DOCUMENT_ROOT'] . '/api');

        //rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.admin/trim/templates/.default');
        //rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.admin/trim/templates');
        //rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.admin/trim');

        unlink($_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin/tichiy_preferences.php');
        //unlink($_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin/tichiy_trim.php');

        return true;
    }

    function UnInstallEvents()
    {
        $eventManager = EventManager::getInstance();

        EventsHandler::unRegisterEvents($eventManager);
    }

    function InstallEvents()
    {
        $eventManager = EventManager::getInstance();

        EventsHandler::registerEvents($eventManager);
    }

    function DoInstall()
    {
        RegisterModule($this->MODULE_ID);
        Loader::includeModule($this->MODULE_ID);

        $this->InstallDB();
        $this->InstallEvents();
        $this->InstallFiles();

        return true;
    }

    function DoUninstall()
    {
        Loader::includeModule($this->MODULE_ID);

        $this->UnInstallEvents();
        $this->UnInstallFiles();
        $this->UnInstallDB();

        UnRegisterModule($this->MODULE_ID);

        return true;
    }
}
