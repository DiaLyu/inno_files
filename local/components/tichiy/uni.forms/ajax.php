<? $data = json_decode(file_get_contents('php://input'), true);

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Result;
use Bitrix\Main\Error;

$_REQUEST = $data;

$responseCode = 404;

/*
$sessid = $data['sessid'] ?: $_POST['sessid'];
if ($sessid != bitrix_sessid()) {
    http_response_code(401);
    exit;
}
*/

$result = new Result;

if(\Rest\Helper\Check::isAjax())
{
    $responseCode = 200;

    //Load form
    if(!$data['name'])
        $result->addError(new Error('Не заданы параметры'));

    $form = \Rest\Helper\Clean::cleanString($data['name']);

    ob_start();

    include_once ('form/' . $form . '.php');

    $form = ob_get_contents();

    ob_end_clean();

    $arResult['form'] = $form;

    $result->setData((array)$arResult);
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