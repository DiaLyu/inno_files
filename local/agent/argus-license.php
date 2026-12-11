<?php
/**
 * Argus — агент проверки лицензии 1С-Битрикс.
 * Установка: залить в /local/agent/argus-license.php в корне сайта.
 * Токен ниже уже вписан Argus'ом — тот же секрет указан в мониторе.
 * Опц.: если авто-детект даты не сработает (expires_at: null),
 * впишите дату вручную в ARGUS_LICENSE_EXPIRES ('YYYY-MM-DD').
 * Обычно дата лежит в опции main:~support_finish_date.
 */

const ARGUS_TOKEN = '3033c582a6dab768713a03200e5d1e738f3d89dd85bfaf4c';
const ARGUS_LICENSE_EXPIRES = '';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$provided = argus_token_from_request();
if ($provided === '' || !hash_equals(ARGUS_TOKEN, $provided)) {
    http_response_code(403);
    echo json_encode(['argus' => 'bitrix-license', 'error' => 'unauthorized']);
    exit;
}

$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim($_SERVER['DOCUMENT_ROOT'], '/') : __DIR__;
$prolog = $docRoot . '/bitrix/modules/main/include/prolog_before.php';
if (!is_file($prolog)) {
    http_response_code(500);
    echo json_encode(['argus' => 'bitrix-license', 'active' => false, 'message' => 'Bitrix core not found']);
    exit;
}
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('PUBLIC_AJAX_MODE', true);
define('SKIP_EVENTS', true);
define('DisableEventsCheck', true);
require $prolog;

$active = defined('LICENSE_KEY') && strlen((string)LICENSE_KEY) > 10;

echo json_encode([
    'argus' => 'bitrix-license',
    'active' => (bool)$active,
    'expires_at' => argus_detect_expiry(),
    'edition' => argus_detect_edition(),
    'last_updated_at' => argus_detect_last_update(),
], JSON_UNESCAPED_UNICODE);
exit;

function argus_token_from_request(): string
{
    $headers = function_exists('getallheaders') ? array_change_key_case(getallheaders(), CASE_LOWER) : [];
    if (!empty($headers['x-argus-token'])) {
        return trim((string)$headers['x-argus-token']);
    }
    $auth = $headers['authorization'] ?? ($_SERVER['HTTP_AUTHORIZATION'] ?? '');
    if (stripos($auth, 'bearer ') === 0) {
        return trim(substr($auth, 7));
    }
    if (!empty($_SERVER['HTTP_X_ARGUS_TOKEN'])) {
        return trim((string)$_SERVER['HTTP_X_ARGUS_TOKEN']);
    }
    return '';
}

function argus_detect_expiry(): ?string
{
    if (ARGUS_LICENSE_EXPIRES !== '') {
        return ARGUS_LICENSE_EXPIRES;
    }
    if (!class_exists('COption')) {
        return null;
    }
    // Основной вариант: дата окончания поддержки/обновлений лицензии.
    $raw = COption::GetOptionString('main', '~support_finish_date', '');
    $iso = argus_parse_date($raw);
    if ($iso !== null) {
        return $iso;
    }
    // Запасной вариант: значение выглядит как '<hash>.YYYY-MM-DD'.
    $raw = COption::GetOptionString('main', '~PARAM_FINISH_DATE', '');
    if ($raw !== '' && preg_match('/(\d{4}-\d{2}-\d{2})$/', $raw, $m)) {
        return $m[1];
    }
    return null;
}

function argus_detect_edition(): ?string
{
    if (!class_exists('COption')) {
        return null;
    }
    $name = trim(COption::GetOptionString('main', '~license_name', ''));
    return $name !== '' ? $name : null;
}

function argus_detect_last_update(): ?string
{
    if (!class_exists('COption')) {
        return null;
    }
    // Unix-поле совпадает с админкой ("Обновления были установлены");
    // строка update_system_update в части сборок отстаёт — она фолбэк.
    $unix = trim(COption::GetOptionString('main', 'update_system_update_time', ''));
    if (ctype_digit($unix) && (int)$unix > 0) {
        return date('c', (int)$unix);
    }
    $human = trim(COption::GetOptionString('main', 'update_system_update', ''));
    if ($human !== '') {
        $dt = DateTime::createFromFormat('d.m.Y H:i:s', $human)
            ?: DateTime::createFromFormat('d.m.Y', $human);
        if ($dt instanceof DateTime) {
            return $dt->format('c');
        }
        $ts = strtotime($human);
        if ($ts !== false) {
            return date('c', $ts);
        }
    }
    return null;
}

function argus_parse_date($raw): ?string
{
    $raw = trim((string)$raw);
    if ($raw === '') {
        return null;
    }
    if (ctype_digit($raw) && strlen($raw) >= 9) {
        $ts = (int)$raw;
        return $ts > 0 ? gmdate('Y-m-d', $ts) : null;
    }
    $ts = strtotime($raw);
    return $ts !== false ? gmdate('Y-m-d', $ts) : null;
}
