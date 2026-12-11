<?
IncludeModuleLangFile(__FILE__);

use Bitrix\Main\Loader;
use Bitrix\Main\EventManager;
use Tichiy\Lazy\EventsHandler;

class tichiy_lazy extends CModule
{
    var $MODULE_ID = 'tichiy.lazy';
    var $MODULE_VERSION;
    var $MODULE_VERSION_DATE;
    var $MODULE_NAME;
    var $MODULE_DESCRIPTION;
    var $MODULE_CSS;
    var $MODULE_GROUP_RIGHTS = 'Y';
    var $PARTNER_NAME = 'A. Tichiy';
    var $PARTNER_URL = 'https://tichiy.ru';

    public function __construct()
    {
        $arModuleVersion = array();
        $path = str_replace("\\", '/', __FILE__);
        $path = substr($path, 0, strlen($path) - strlen('/index.php'));
        include($path . '/version.php');

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];

        $this->MODULE_NAME = '[Tichiy] Автоматический Lazy load изображений';
        $this->MODULE_DESCRIPTION = 'Автоматическая замена и подставовка лоадера для изображений + конвертация в webp';
    }

    function InstallDB()
    {
    }

    function UnInstallDB()
    {
    }

    function InstallFiles()
    {
        $path = $_SERVER['DOCUMENT_ROOT'] . '/local/modules/' . $this->MODULE_ID;

        CopyDirFiles($path . '/install/admin', $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin', true, true);
        CopyDirFiles($path . '/components', $_SERVER['DOCUMENT_ROOT'] . '/local/components', true, true);
        CopyDirFiles($path . "/install/js", $_SERVER["DOCUMENT_ROOT"]."/bitrix/js",true,true);

        return true;
    }

    function UnInstallFiles()
    {
        $path = $_SERVER['DOCUMENT_ROOT'] . '/local/modules/' . $this->MODULE_ID;

        DeleteDirFilesEx("/bitrix/js/" . $this->MODULE_ID);

        DeleteDirFiles($path . '/install/admin', $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin');
        DeleteDirFiles($path . '/components/tichiy.lazy/preferences/templates/.default', $_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.lazy/preferences/templates/.default');
        DeleteDirFiles($path . '/components/tichiy.lazy/preferences', $_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.lazy/preferences');

        rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.lazy/preferences/templates/.default');
        rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.lazy/preferences/templates');
        rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.lazy/preferences/api');
        rmdir($_SERVER['DOCUMENT_ROOT'] . '/local/components/tichiy.lazy/preferences');

        unlink($_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin/tichiy_lazy.php');

        return true;
    }

    function UnInstallEvents()
    {
        $eventManager = EventManager::getInstance();

        EventsHandler::unRegisterEvents($eventManager);

        UnRegisterModuleDependences('main', 'OnEndBufferContent', $this->MODULE_ID, '\Tichiy\Lazy\Core\Init', 'OnEndBufferContentHandler');
        UnRegisterModuleDependences('main', 'OnEpilog', $this->MODULE_ID, '\Tichiy\Lazy\Core\Init', 'onEpilogHandler');
    }

    function InstallEvents()
    {
        $eventManager = EventManager::getInstance();

        EventsHandler::registerEvents($eventManager);

        RegisterModuleDependences('main', 'OnEndBufferContent', $this->MODULE_ID, '\Tichiy\Lazy\Core\Init', 'OnEndBufferContentHandler');
        RegisterModuleDependences('main', 'OnEpilog', $this->MODULE_ID, '\Tichiy\Lazy\Core\Init', 'onEpilogHandler', 100);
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
