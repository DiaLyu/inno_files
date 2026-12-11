<?
$data = json_decode(file_get_contents('php://input'), true);

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$data = $data ?: $_POST;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\HttpRequest;
use Bitrix\Main\Result;
use Bitrix\Main\Error;

class Api
{

    private $route;
    private $service;

    public function __construct(HttpRequest $request)
    {
        $this->setRoute($request->get('route'));
    }

    private function getRoute()
    {
        return $this->route;
    }

    private function setRoute($routeString)
    {
        $this->route = explode('/', $routeString);
        $this->service = $this->route[0];
    }


    /**
     * @return string
     */
    public function getService()
    {
        return $this->service;
    }


    /**
     * @return string
     */
    public function getMethod()
    {
        return $this->getRoute()[1];
    }

    /**
     * @return array
     */
    public function getFunctionArgs()
    {
        $args = array_filter(array_slice($this->getRoute(), 2));
        return $args;
    }

    /**
     * @param string $class
     * @param string $functionName
     * @return Exception|ReflectionException|ReflectionParameter[]
     */
    public static function getMethodParameters($class, $functionName)
    {
        try {
            $method = new \ReflectionMethod($class, $functionName);
            $params = $method->getParameters();
            return $params;
        } catch (ReflectionException $e) {
            return $e;
        }
    }

    /**
     * @param string $class
     * @param string $functionName
     * @param int $count
     * @return bool
     */
    public static function checkMethodArgsCount($class, $functionName, $count)
    {
        $params = self::getMethodParameters($class, $functionName);
        return count($params) === $count;
    }

}

$sessid = $data['sessid'] ?: $_POST['sessid'];
if ($sessid != bitrix_sessid()) {
    http_response_code(401);
    exit;
}

$responseCode = 200;
$result = new Result;

$request = Context::getCurrent()->getRequest();
$Api = new Api($request);

\Bitrix\Main\Loader::includeModule("tichiy.admin");

switch ($Api->getService()) {
    case 'settings':
        try {
            foreach ($data['options'] as $key => $option){
                if ($option) {
                    $decoded = json_decode($option);
                    if($decoded->field == 'file'){

                        $preFile = [
                            'name'      => $decoded->name,
                            'type'      => $decoded->type,
                            'tmp_name'  => $decoded->tmp_name,
                            'size'      => $decoded->size,
                        ];

                        $arFile = \Bitrix\Main\UI\FileInput::prepareFile($preFile);

                        if (isset($arFile['tmp_name']) && !file_exists($arFile['tmp_name'])) {
                            $tmpFilesDir = \CTempFile::GetAbsoluteRoot();
                            $arFile['tmp_name'] = $tmpFilesDir . $arFile['tmp_name'];
                        }

                        if (!file_exists($_SERVER['DOCUMENT_ROOT'] . '/upload/settings')) {
                            mkdir($_SERVER['DOCUMENT_ROOT'] . '/upload/settings');
                        }

                        $saveFileId = \CFile::SaveFile($arFile, 'settings');

                        Option::set('tichiy.admin', $key, serialize(\Tichiy\Admin\Helpers\Str::emoji_entitizer($saveFileId)));
                    }else if($decoded->field == 'file_delete'){
                        \CFile::Delete($decoded->id);

                        Option::set('tichiy.admin', $key, serialize(''));
                    }else if($decoded->field == 'fileDontUpdate'){
                        //\CFile::Delete($decoded->id);

                        //Option::set('tichiy.admin', $key, serialize(''));
                    }else{
                        $value = is_array($option) ? reset($option) : $option;

                        Option::set('tichiy.admin', $key, serialize(\Tichiy\Admin\Helpers\Str::emoji_entitizer($value)));
                    }
                } else {
                    Option::set('tichiy.admin', $key);
                }

                $options[$key] = Option::get('tichiy.admin', $key);
            }

            $result->setData((array)$options);

        } catch (\Exception $e) {
            $result->addError(new Error($e->getMessage()));
        }

        break;

    case 'catalog':
        //try {
            $arResult = [];

            if($Api->getMethod() == 'collect'){
                \Bitrix\Main\Loader::includeModule('sale');
                /*
                $compareItems = $_SESSION['CATALOG_COMPARE_LIST'][CATALOG_IB]["ITEMS"];
                foreach ($compareItems as $item){
                    $compareList[] = $item;
                }

                $favItems = $_SESSION['CATALOG_FAVORITES_LIST'][CATALOG_IB]["ITEMS"];
                foreach ($favItems as $item){
                    $favLst[] = $item;
                }

                if($GLOBALS['USER']->IsAuthorized()){
                    $filter = [
                        'select' => ['ID', 'USER_ID', 'STATUS_ID'],
                        'filter' => [
                            '!STATUS_ID' => 'F',
                            '!CANCELED' => 'Y',
                            'USER_ID' => $GLOBALS['USER']->GetID(),
                            'LID' => SITE_ID,
                        ],
                        'group' => [ 'ID' ],
                        'runtime' => [

                        ]
                    ];

                    $dbRes = \Bitrix\Sale\Order::getList($filter);

                    while ($orderBox = $dbRes->fetch()){
                        $arOrders[$orderBox['ID']] = $orderBox;
                    }
                }
                */
                $arResult = [
                    'BASKET'    => \Rest\Catalog\Basket::getBasket(),
                    //'FAVOURITE' => [
                    //    'ITEMS' => $favLst,
                    //    'COUNT' => count((array)$favItems),
                    //],
                    //'COMPARE'   => [
                    //    'ITEMS' => $compareList,
                    //    'COUNT' => count((array)$compareItems),
                    //],
                    //'ORDERS'   => [
                    //    'COUNT' => count((array)$arOrders)
                    //],
                ];
            }

            $result->setData((array)$arResult);

        /*} catch (\Exception $e) {
            $result->addError(new Error($e->getMessage()));
        }*/

        break;

    case 'basket':
        $method = $Api->getMethod();

        //Добавление товара в корзину
        if($method == 'add'){
            if(!$data['id'])
                $result->addError(new Error('Не заданы параметры'));

            if($data['quantity'] < 1) $data['quantity'] = 1;

            $arResult['RESULT'] = \Rest\Catalog\Basket::Add([
                'ID' => $data['id'],
                'QUANTITY' => $data['quantity'],
                'SITE' => $data['site'],
            ]);

            //$arResult['BASKET'] = \Rest\Catalog\Basket::getBasketCountAndSum($data['id']);
            $arResult['BASKET'] = \Rest\Catalog\Basket::getBasket();
            $arResult['FIRST_ADD'] = 'Y';

            $result->setData((array)$arResult);
        }

        //Обновление под обычным пользователем, проверяем приналежит ли пользователю вишлист
        if($method == 'update'){
            if(!$data['quantity'] || !$data['id'])
                $result->addError(new Error('Не заданы параметры'));

            if($data['quantity'] < 1) $data['quantity'] = 1;

            \Bitrix\Main\Loader::includeModule("sale");
            \Bitrix\Main\Loader::includeModule("catalog");

            // Читаем заказ, читаем корзину
            $basket = \Bitrix\Sale\Basket::loadItemsForFUser(\Bitrix\Sale\Fuser::getId(), SITE_ID);
            $basket_items= $basket->getBasketItems();

            /**
             * @var $bi \Bitrix\Sale\BasketItem
             */
            $exist = false;

            foreach ( $basket_items as $bi ) {
                if($bi->getField( 'PRODUCT_ID' ) != $data['id']) continue;

                $exist = true;

                $quantity_current= $bi->getField( 'QUANTITY' );

                //Приходит в формате "3.000"
                $quantity_current= $bi->setField( 'QUANTITY', $data['quantity'] );

                $save_result= $bi->save();
                if ( !$save_result->isSuccess() ) {
                    ShowError( $save_result->getErrorMessages() );
                    exit;
                }
            }

            if(!$exist){
                $arResult['RESULT'] = \Rest\Catalog\Basket::Add([
                    'ID' => $data['id'],
                    'QUANTITY' => $data['quantity'],
                    'SITE' => $data['site'],
                ]);

                $arResult['FIRST_ADD'] = 'Y';
            }

            $arResult['BASKET'] = \Rest\Catalog\Basket::getBasket();

            $result->setData((array)$arResult);
            //$result->addError(new Error('Вы не авторизованы как владелец этого списка желания'));
        }


        //Удаляем товар из корзины
        if($method == 'delete'){
            if(!$data['id'])
                $result->addError(new Error('Не заданы параметры'));

            $basket = \Bitrix\Sale\Basket::loadItemsForFUser(\Bitrix\Sale\Fuser::getId(), Context::getCurrent()->getSite());

            $items = $basket->getBasketItems();

            foreach ($items as $item) {
                if ($item->getProductId() == $data['id']) {
                    $item->delete();
                }
            }

            $basket->save();

            $arResult['BASKET'] = \Rest\Catalog\Basket::getBasket();
        }


        //Удаляем выбранные товары из корзины
        if($method == 'deleteChoosed'){

            if(!$data['id'])
                $result->addError(new Error('Не заданы параметры'));

            \Bitrix\Main\Loader::includeModule("sale");
            \Bitrix\Main\Loader::includeModule("catalog");

            $data['id'] = \Rest\Helper\Clean::cleanIntArray($data['id']);

            $basket = \Bitrix\Sale\Basket::loadItemsForFUser(\Bitrix\Sale\Fuser::getId(), Context::getCurrent()->getSite());

            $items = $basket->getBasketItems();

            foreach ($items as $item) {
                if (in_array($item->getProductId(),$data['id'])) {
                    $item->delete();
                }
            }

            $basket->save();

            $arResult['BASKET'] = \Rest\Catalog\Basket::getBasket();
        }


        //Очищаем корзину
        if($method == 'clean'){
            \Rest\Catalog\Basket::basketClean();
        }

        break;

    case 'product':
        if($Api->getMethod() == 'subscribe_add'){
            $ID = \Rest\Helper\Clean::cleanInt($data['id']);
            $NAME = \Rest\Helper\Clean::cleanString($data['name']);

            $subscribeManager = new \Bitrix\Catalog\Product\SubscribeManager;
            $contactTypes = $subscribeManager->contactTypes;

            $subscribeData = array(
                'USER_CONTACT' => $GLOBALS['USER']->GetEmail(),
                'ITEM_ID' => $ID, //ID товара
                'SITE_ID' => SITE_ID,
                'CONTACT_TYPE' => \Bitrix\Catalog\SubscribeTable::CONTACT_TYPE_EMAIL,
                'USER_ID' => $GLOBALS['USER']->GetID(),
            );

            $subscribeId = $subscribeManager->addSubscribe($subscribeData);

            if($subscribeId){
                $arResult['ID'] = $subscribeId;
                $arResult['ITEM_ID'] = $ID;
            }else{
                $errorObject = current($subscribeManager->getErrors());
                $errors = array('error' => true);
                if($errorObject)
                {
                    $arResult['message'] = $errorObject->getMessage();
                    if($errorObject->getCode() == $subscribeManager::ERROR_ADD_SUBSCRIBE_ALREADY_EXISTS)
                    {
                        $errors['setButton'] = true;
                    }
                }
            }
        }else if($Api->getMethod() == 'subscribe_remove'){
            $ID = \Rest\Helper\Clean::cleanInt($data['id']);
            $sub = \Rest\Helper\Clean::cleanInt($data['sub']);
            $NAME = \Rest\Helper\Clean::cleanString($data['name']);

            $subscribeManager = new \Bitrix\Catalog\Product\SubscribeManager;
            $contactTypes = $subscribeManager->contactTypes;

            $subscribeData = array(
                'userContact' => $GLOBALS['USER']->GetEmail(),
                'ITEM_ID' => $ID, //ID товара
                'SITE_ID' => SITE_ID,
                'CONTACT_TYPE' => \Bitrix\Catalog\SubscribeTable::CONTACT_TYPE_EMAIL,
                'USER_ID' => $GLOBALS['USER']->GetID(),
                'subscribeId' => $sub,
                'productId' => $ID,
                'unSubscribe' => 'Y',
            );
            $arResult = $subscribeData;
            $arResult['unsubscribe'] = $subscribeManager->unSubscribe($subscribeData);
        }

        $result->setData((array)$arResult);

        break;

    case 'vakancy':
        $method = $Api->getMethod();

        //Авторизация
        if($method == 'add'){
            $nedded = ['NAME', 'EMAIL'];
            foreach ($nedded as $v){
                if(!$data[$v])
                    $result->addError(new Error($v . ' not defined!'));
            }

            $arResult['NUMBER'] = 0;

            $arData['NAME']           = \Rest\Helper\Clean::cleanString($_POST['NAME']);
            $arData['EMAIL']          = \Rest\Helper\Clean::cleanString($_POST['EMAIL']);

            if(!$_POST['MAIL']){
                if(!empty($_FILES)){
                    $files = $_FILES['files'];
                    foreach ($files['size'] as $key => $v){
                        $arFiles[] = array(
                            'name' => $files['name'][$key],
                            'type' => $files['type'][$key],
                            'tmp_name' => $files['tmp_name'][$key],
                            'error' => $files['error'][$key],
                            'size' => $files['size'][$key],
                        );
                    }

                    $arData['FILES'] = $arFiles;
                }

                $arResult = \Rest\Iblock\Form::addVakancy($arData);
            }

            $arResult['NUMBER'] = 1;

            $result->setData((array)$arResult);
        }

        break;

    case 'faq':
        $method = $Api->getMethod();

        //Авторизация
        if($method == 'add'){
            $nedded = ['NAME', 'MESSAGE'];
            foreach ($nedded as $v){
                if(!$data[$v])
                    $result->addError(new Error($v . ' not defined!'));
            }

            $arResult['NUMBER'] = 0;

            $arData['NAME']           = \Rest\Helper\Clean::cleanString($_POST['NAME']);
            $arData['MESSAGE']        = \Rest\Helper\Clean::cleanString($_POST['MESSAGE']);

            if(!$_POST['MAIL']){
                $arResult = \Rest\Iblock\Form::addFaq($arData);
            }

            $arResult['NUMBER'] = 1;

            $result->setData((array)$arResult);
        }

        break;

    case 'form':
        $method = $Api->getMethod();

        //Покупка в 1 клик
        if($method == 'oneclick'){
            if(!$data['phone'])
                $result->addError(new Error('Не заданы параметры'));

            if($data['mail']){
                $arResult['NUMBER'] = 1;
            }else{
                $d = [
                    'name'          => \Rest\Helper\Clean::cleanString($data['name']),
                    'phone'         => \Rest\Helper\Clean::cleanString($data['phone']),
                    'PRODUCT_NAME'  => \Rest\Helper\Clean::cleanString($data['PRODUCT_NAME']),
                    'PRODUCT_LINK'  => \Rest\Helper\Clean::cleanString($data['PRODUCT_LINK']),
                    'PRODUCT_ID'    => \Rest\Helper\Clean::cleanString($data['PRODUCT_ID']),
                ];

                //$arResult = \Rest\Iblock\Form::addOneClick($d);

                $message = 'Товар: ' . $d['name'] . PHP_EOL;
                $message .= 'Ссылка на товар: ' . $d['PRODUCT_LINK'];

                $arData = [
                    'FORM' => 'Покупка в 1 клик',
                    'EMAIL' => 'oneclick@inno-implant.ru',
                    'NAME' => $d['name'],
                    'PHONE' => $d['phone'],
                    'COMMENT' => $message,
                    'ITEM' => $d['PRODUCT_ID'],
                ];

                \Rest\Catalog\Order::saveFakeOrder($arData);
            }

            $result->setData((array)$arResult);
        }

        break;

    default:
        $responseCode = 501;
}

if ($responseCode !== 200) {
    http_response_code($responseCode);
    exit;
}

header('Content-Type:application/json; charset=UTF-8');

if ($result->isSuccess()) {
    /** @noinspection PhpUnhandledExceptionInspection */
    echo Bitrix\Main\Web\Json::encode($result->getData(), JSON_UNESCAPED_UNICODE);
} else {
    /** @noinspection PhpUnhandledExceptionInspection */
    echo Bitrix\Main\Web\Json::encode(['errors' => $result->getErrorMessages()], JSON_UNESCAPED_UNICODE);
}
exit;