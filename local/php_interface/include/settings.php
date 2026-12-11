<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

define("CATALOG_IB", 4);
define("COURSES_IB", 77);
define("CATALOG_TYPE_IB", 'catalog');
define("CATALOG_API_CODE", 'catalog');

define("MAIN_PHONE", '8 800 707 303 7'); //Для вывода
define("PHONE_SRC", '88007073037'); //Для ссылки

define("LOG_FILENAME", $_SERVER["DOCUMENT_ROOT"]."/work_log.txt");

define("CITY_ID_CHEL", 1147);
define("CITY_NAME_CHEL", 'Челябинск');

define('IB_STATUS_HISTORY', 11);

define("RE_SITE_KEY", "6Lc3AxIUAAAAAL0AyVWvzFdtbcUklg0w7oE9gZf_");
define("RE_SEC_KEY", "6Lc3AxIUAAAAAA0TlFLeWm21wbVE4x3GbjuNU1hH");

//recaptcha v3
define("RE_V3_SITE_KEY", "6Ld4UNAZAAAAAL5l7_TnN7i3WNYpiW1lKa-4FXdo");
define("RE_V3_SEC_KEY", "6Ld4UNAZAAAAAB_RpBCXgTsEfYs6JIrzGuBM4--3");

class Settings{

    const SMS_AUTH_EXPIRE_TIME_MIN = 5 * 60;
    const IBLOCK_ID_BANNERS_MAIN_SITE = 57;

    const IBLOCK_ID_EVENTS_NEW = 56;
    const IBLOCK_ID_NEWS = 13;
    const IBLOCK_ID_CATALOG = 4;
    const IBLOCK_ID_OFFERS = 36;

    // Количество элементов в разделе
    const SECTION_ELEMENT_COUNT = 210;
    public static $EXCHANGE_SET_PAID = [
        15,17, 21, 22
    ];

    public static array $ELEMENT_PROP_STRUCTURE_SORT_BY_SORT = ['PROPERTY_TIP_VALUE'];
}