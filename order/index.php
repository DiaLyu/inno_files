<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

$APPLICATION->SetTitle('Оформление заказа');
$APPLICATION->SetPageProperty('container_class', 'full-width');
$APPLICATION->SetPageProperty('left-sidebar_class', 'hide');
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/main.css');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/order.css');
?>
<h1 class="header">Оформление заказа</h1>
<?php
if (is_file($_SERVER['DOCUMENT_ROOT'] . '/includes/func/manager_new.php')) {
    include $_SERVER['DOCUMENT_ROOT'] . '/includes/func/manager_new.php';
}

$APPLICATION->IncludeComponent('bitrix:sale.order.ajax', 'inno_checkout', [
    'INNO_CHECKOUT' => 'Y',
    'INNO_PICKUP_ID' => (int)($_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID'] ?? 1),
    'INNO_AGREEMENT_ID' => (int)($_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'] ?? 4),
    'PATH_TO_BASKET' => '/basket/',
    'PATH_TO_PERSONAL' => '/personal/order/',
    'PATH_TO_PAYMENT' => '/order/payment.php',
    'ACTION_VARIABLE' => 'soa-action',
    'SET_TITLE' => 'N',
    'ALLOW_AUTO_REGISTER' => 'Y',
    'ALLOW_USER_PROFILES' => 'Y',
    'ALLOW_NEW_PROFILE' => 'Y',
    'PAY_FROM_ACCOUNT' => 'N',
    'ALLOW_APPEND_ORDER' => 'N',
    'DELIVERY_TO_PAYSYSTEM' => 'd2p',
    'DELIVERY_NO_AJAX' => 'Y',
    'SHOW_NOT_CALCULATED_DELIVERIES' => 'N',
    'PRODUCT_COLUMNS_VISIBLE' => ['PREVIEW_PICTURE', 'PROPS', 'PRICE_FORMATED', 'QUANTITY', 'SUM_FORMATED'],
    'SHOW_ORDER_BUTTON' => 'always',
    'SHOW_TOTAL_ORDER_BUTTON' => 'Y',
    'SHOW_PAY_SYSTEM_LIST_NAMES' => 'Y',
    'SHOW_DELIVERY_LIST_NAMES' => 'Y',
    'SERVICES_IMAGES_SCALING' => 'adaptive',
    'SKIP_USELESS_BLOCK' => 'N',
    'SHOW_COUPONS' => 'Y',
    'TEMPLATE_THEME' => 'blue',
]);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
