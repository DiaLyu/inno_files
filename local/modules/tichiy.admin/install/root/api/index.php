<?
$data = json_decode(file_get_contents('php://input'), true);

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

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