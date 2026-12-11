<?
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
//header('Access-Control-Allow-Origin: *');
//header('Access-Control-Allow-Methods: *');
//header('Access-Control-Allow-Headers: *');
if($USER->IsAuthorized()) {
    $arUser = CUser::GetByID($USER->GetID())->Fetch();
    $text = 'Клиент: ' . $USER->GetFullName() . PHP_EOL;

    if($USER->GetEmail())
        $text .= 'Почта: ' . $USER->GetEmail() . PHP_EOL;

    if($arUser['PERSONAL_PHONE'])
        $text .= 'Телефон: ' . $arUser['PERSONAL_PHONE'] . PHP_EOL;

    $topic = \Rest\Helper\Clean::cleanString($_REQUEST['topic']);
    $message = \Rest\Helper\Clean::cleanString($_REQUEST['message']);

    if($message)
        $text .= 'Сообщение: ' . $message . PHP_EOL;

    if ($arDistributor = isUserByDistributor()) {
        $arFields = [
            'CLIENT_TYPE' => 'клиента дистрибьютора',
            'CLIENT' => "[".$arUser['LOGIN']."] ".$arUser['NAME']." ".$arUser['LAST_NAME'],
            'TOPIC' => $topic,
            'TEXT' => $text,
            'RECIPIENT_EMAIL' => $arDistributor['USER']['EMAIL'],
            'MAIN_PHONE' => MAIN_PHONE
        ];
        //\Rest\Log\Log::uLog([$_REQUEST, $arFields], 'mail::' . date('Y-m-d'));
        CEvent::Send('MAIL_ALL','s1',$arFields,'N',125);
        die(json_encode(['status' => 'ok']));
    }
    else{

        $arFields = [
            'CLIENT_TYPE' => 'клиента',
            'CLIENT' => "[".$arUser['LOGIN']."] ".$arUser['NAME']." ".$arUser['LAST_NAME'],
            'TOPIC' => $topic,
            'TEXT' => $text,
            'RECIPIENT_EMAIL' => !empty($arUser['UF_MANAGER_EMAIL'])?$arUser['UF_MANAGER_EMAIL']:'info@inno-implant.ru',
            'MAIN_PHONE' => MAIN_PHONE
        ];
        //\Rest\Log\Log::uLog([$_REQUEST, $arFields], 'mail::' . date('Y-m-d'));
        CEvent::Send('MAIL_ALL','s1',$arFields,'N',125);
        die(json_encode(['status' => 'ok']));
    }
}
die(json_encode(['status' => 'error','message' => 'Произошла ошибка, обратитесь к администрации']));
