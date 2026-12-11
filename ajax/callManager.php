<? require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
/**
 * Created by PhpStorm.
 * User: evgenius
 * Date: 2021-05-21
 * Time: 16:49
 */
$arUser = CUser::GetByID($USER->GetID())->Fetch();

$text = "Пользователь: ".$arUser['NAME'].' '.$arUser['LAST_NAME']."<br/>";
if(!empty($arUser['WORK_COMPANY'])) {
    $text .= "Компания: " . $arUser['WORK_COMPANY'] . "<br/>";
}
$text .= "E-mail: ".$arUser['EMAIL']."<br/>";
$text .= "Телефон: ".$arUser['WORK_PHONE'];
if(!empty($arUser['WORK_PHONE']) && !empty($arUser['PERSONAL_PHONE'])){
    $text .= " , ";
}
$text .= $arUser['PERSONAL_PHONE'];

$arFields = [
    'TEXT' => $text,
    'TOPIC' => 'Клиент попросил связаться с ним',
];

if($arDistributor = isUserByDistributor()) {
    $arFields['EMAIL'] = $arDistributor['USER']['EMAIL'];
}
else if(
    !empty($arUser['UF_MANAGER_NAME'])
    &&!empty($arUser['UF_MANAGER_PHONE'])
    &&!empty($arUser['UF_MANAGER_EMAIL'])
) {
    $arFields['EMAIL'] = $arUser['UF_MANAGER_EMAIL'];
}

if($arFields['EMAIL']) {
    if (CEvent::Send("SALE_TICKET_ACCESS", "s1", $arFields, 'N', 127)) {
        print(json_encode(['status' => 'ok'], JSON_PRETTY_PRINT));
    } else {
        print(json_encode(['status' => 'error'], JSON_PRETTY_PRINT));
    }
}
