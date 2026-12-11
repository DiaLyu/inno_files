<?php
// /local/ajax/get_legal_profile.php
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_STATISTIC', true);
define('DisableEventsCheck', true);

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;
use Bitrix\Main\UserTable;
use Bitrix\Sale\Internals\UserPropsTable;
use Bitrix\Sale\Internals\UserPropsValueTable;

Loader::includeModule('main');
Loader::includeModule('sale');

header('Content-Type: application/json; charset=UTF-8');

global $USER;
if (!$USER || !$USER->IsAuthorized()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'UNAUTHORIZED']);
    die();
}

$profileId = (int)($_REQUEST['profile_id'] ?? 0);

// --- helpers ---
$norm = static function ($v) {
    $v = trim((string)$v);
    $l = mb_strtolower($v);
    if ($v === '' || in_array($l, ['(неизвестно)','неизвестно','unknown','-'], true)) return '';
    return $v;
};
$onlyDigits = static function ($v) {
    return preg_replace('~\D+~u', '', (string)$v);
};
// попытка выделить дом из строки адреса; если не нашли — всё считаем улицей
$parseStreetHouse = static function ($address) {
    $address = trim((string)$address);
    if ($address === '') return ['', ''];

    // кейсы: "ул. Ленина, д. 10к2" / "Ленина 10/2" / "Ленина, 10к2" / "пр-т Мира дом 5"
    $patterns = [
        '~^(?P<street>.+?)[, ]+(?:д\.?|дом\s+)?(?P<house>\d+[\w/-]*)$~u',
        '~^(?P<street>.+?)\s+(?:д\.?|дом\s+)?(?P<house>\d+[\w/-]*)$~u',
    ];
    foreach ($patterns as $re) {
        if (preg_match($re, $address, $m)) {
            return [ trim($m['street']), trim($m['house']) ];
        }
    }
    return [$address, ''];
};

// --- 1) покупательский профиль (если указан) ---
$data = [];
if ($profileId > 0) {
    $profile = UserPropsTable::getRow([
        'filter' => ['=ID' => $profileId, '=USER_ID' => $USER->GetID()],
        'select' => ['ID']
    ]);
    if ($profile) {
        $rs = UserPropsValueTable::getList([
            'filter' => ['=USER_PROPS_ID' => $profileId],
            'select' => ['VALUE', 'PROP_CODE' => 'PROPERTY.CODE']
        ]);
        while ($row = $rs->fetch()) {
            $code = (string)$row['PROP_CODE'];
            if ($code !== '') $data[$code] = $norm($row['VALUE']);
        }
    }
}

// --- 2) фолбеки из пользователя ---
$u = UserTable::getList([
    'select' => [
        'LOGIN','EMAIL',
        'LAST_NAME','NAME','SECOND_NAME',
        'PERSONAL_MOBILE','PERSONAL_PHONE',
        'PERSONAL_COUNTRY','PERSONAL_STATE','PERSONAL_CITY','PERSONAL_ZIP','PERSONAL_STREET',
        'WORK_COMPANY',
        'UF_LEGAL_NAME','UF_INN','UF_KPP','UF_OGRN','UF_BIK','UF_RS_NUM','UF_BANK'
    ],
    'filter' => ['=ID' => $USER->GetID()],
    'limit'  => 1,
])->fetch() ?: [];

$fallback = [
    // реквизиты компании
    'COMPANY' => $norm($u['UF_LEGAL_NAME'] ?: ($u['WORK_COMPANY'] ?? '')),
    'INN'     => $norm($u['UF_INN'] ?? ''),
    'KPP'     => $norm($u['UF_KPP'] ?? ''),
    'OGRN'    => $norm($u['UF_OGRN'] ?? ''),
    'BIK'     => $norm($u['UF_BIK'] ?? ''),
    'RS'      => $norm($u['UF_RS_NUM'] ?? ''), // важное изменение: UF_RS_NUM
    'BANK'    => $norm($u['UF_BANK'] ?? ''),
    // контакты
    'PHONE'   => $norm($u['PERSONAL_MOBILE'] ?: ($u['PERSONAL_PHONE'] ?? '')),
    'EMAIL'   => $norm($u['EMAIL'] ?? ''),
    'LOGIN'   => $norm($u['LOGIN'] ?? ''),
    // адрес (части)
    'COUNTRY' => $norm($u['PERSONAL_COUNTRY'] ?? ''),
    'REGION'  => $norm($u['PERSONAL_STATE'] ?? ''),
    'CITY'    => $norm($u['PERSONAL_CITY'] ?? ''),
    'ZIP'     => $norm($u['PERSONAL_ZIP'] ?? ''),
    'ADDRESS' => $norm($u['PERSONAL_STREET'] ?? ''), // ОЖИДАЕТСЯ «улица, дом»
    // ФИО
    'LAST_NAME'   => $norm($u['LAST_NAME'] ?? ''),
    'NAME'        => $norm($u['NAME'] ?? ''),
    'SECOND_NAME' => $norm($u['SECOND_NAME'] ?? ''),
];

// склеиваем: что пусто в $data — заполняем из $fallback
foreach ($fallback as $code => $val) {
    if (!isset($data[$code]) || $data[$code] === '') {
        $data[$code] = $val ?: '';
    }
}

// --- 3) нормализация ---
if ($data['INN'] !== '') $data['INN'] = $onlyDigits($data['INN']);
if ($data['KPP'] !== '') $data['KPP'] = $onlyDigits($data['KPP']);
if ($data['BIK'] !== '') $data['BIK'] = $onlyDigits($data['BIK']);
if ($data['RS']  !== '') $data['RS']  = $onlyDigits($data['RS']);
if ($data['ZIP'] !== '') $data['ZIP'] = $onlyDigits($data['ZIP']);

if ($data['PHONE'] !== '') {
    $digits = $onlyDigits($data['PHONE']);
    $data['PHONE'] = ($digits ? '+'.$digits : '');
}

// --- 4) адрес: гарантируем STREET/HOUSE и ADDRESS="улица, дом" ---
$street = trim($data['STREET'] ?? '');
$house  = trim($data['HOUSE']  ?? '');
$addr   = trim($data['ADDRESS'] ?? '');

if ($street === '' && $addr !== '') {
    [$st, $hs] = $parseStreetHouse($addr);
    $street = $street ?: $st;
    $house  = $house  ?: $hs;
}
$data['STREET']  = $street;
$data['HOUSE']   = $house;
$data['ADDRESS'] = trim(implode(', ', array_filter([$street, $house], static function($x){ return $x !== ''; })));

// --- 5) ответ ---
echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);