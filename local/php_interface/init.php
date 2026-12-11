<?
use Bitrix\Main\Event;
use Bitrix\Main\EventManager;
//Получение данных об ajax загрузчике
$data = json_decode(file_get_contents('php://input'), true);

if($data['ajax']){
    $_REQUEST['ajax'] = 'y';
}

if($data['block']){
    $_REQUEST['BLOCK'] = trim($data['block'] ?: $_REQUEST['BLOCK']);
    $_REQUEST['BLOCK'] = strip_tags($_REQUEST['BLOCK']);
    $_REQUEST['BLOCK'] = htmlspecialchars($_REQUEST['BLOCK']);
}

//Старый vendor
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/vendor/autoload.php';

//Старые env variables
$dotenv = Dotenv\Dotenv::createImmutable($_SERVER['DOCUMENT_ROOT'] . '/local/');
$dotenv->load();

//Старые константы и настройки
include_once __DIR__.'/include/settings.php';

/************************************************
 * !!!!!!!!!!!Автозагрузчик DevInsight классов!!!!!!!!!!!
 ************************************************/
spl_autoload_register(function ($className) {
    $directory = dirname(__FILE__) . "/include/class/";
    if (file_exists($directory . $className . '.php')) include $directory . $className . '.php';
});

//Автолоадер классов
include_once __DIR__.'/include/autoload.php';
Rest\Autoloader::getLoader()->addClassMap(require __DIR__.'/include/autoload_map.php');

//Битрикс события
include_once __DIR__.'/include/Rest/Events/events.php';
require_once __DIR__.'/include/checkout.php';

$GLOBALS['OPT'] = [];

if(\Bitrix\Main\Loader::includeModule("tichiy.admin")){
    $GLOBALS['OPT']     = \Rest\Data\Config::getSettings();
}

/*
 * Старый код
 * */
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/old_functions.php';

//require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/php_interface/include/lib/Mobile_Detect.php';

//require_once("include/krumo/class.krumo.php");
//krumo::$skin = 'orange';


@require_once 'include/reCaptcha/autoload.php';




EventManager::getInstance()->addEventHandler(
    'sale',
    'OnSaleOrderBeforeSaved',
    'fillRegistrationOrderProperties'
);

function fillRegistrationOrderProperties(Event $event)
{
    /** @var \Bitrix\Sale\Order $order */
    $order = $event->getParameter('ENTITY');

    // Только при создании нового заказа.
    // При редактировании существующего не перезаписываем данные.
    if ($order->getId()) {
        return;
    }

    $userId = (int)$order->getUserId();

    if ($userId <= 0) {
        return;
    }

    $user = \CUser::GetByID($userId)->Fetch();

    if (!$user) {
        return;
    }

    $propertyCollection = $order->getPropertyCollection();

    // Город регистрации
    $cityProperty = $propertyCollection
        ->getItemByOrderPropertyCode('REG_CITY');

    if ($cityProperty) {
        $cityProperty->setValue($user['PERSONAL_CITY'] ?? '');
    }

    // Область / край регистрации
    // $regionProperty = $propertyCollection
    //     ->getItemByOrderPropertyCode('REG_REGION');

    // if ($regionProperty) {
    //     $regionProperty->setValue($user['PERSONAL_STATE'] ?? '');
    // }
}

?>