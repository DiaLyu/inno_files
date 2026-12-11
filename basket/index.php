<?php
/**
 * @global CMain $APPLICATION
 */

$META_TURBO_RELOAD = true;
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetPageProperty("container_class", "full-width");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetPageProperty('left-sidebar_class', 'hide');

$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addJs(SITE_TEMPLATE_PATH . '/js/main.js');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/main.css');

$asset->addJs(SITE_TEMPLATE_PATH . '/js/basket.js');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/basket.css');

$APPLICATION->SetTitle("Корзина");

?>
    <h1 class="header">Корзина </h1>
<?php if (is_file($_SERVER['DOCUMENT_ROOT'] . '/includes/func/manager_new.php')) { include $_SERVER['DOCUMENT_ROOT'] . '/includes/func/manager_new.php'; } ?>
    <div class="d--policy d--privacy d--privacy-row">
        Оформляя заказ, вы принимаете <a href="/legal/inno_public_offer.pdf" target="_blank">Публичную оферту</a>. Возвраты — по <a href="/legal/inno_refund_policy.pdf" target="_blank">Политике возврата денежных средств</a>.
    </div>
    <?php
    $APPLICATION->IncludeComponent('bitrix:sale.basket.basket', 'inno_checkout', [
        'PATH_TO_ORDER' => '/order/',
        'COLUMNS_LIST' => ['PREVIEW_PICTURE', 'PROPS', 'PRICE', 'QUANTITY', 'SUM', 'DELETE', 'DELAY'],
        'COLUMNS_LIST_MOBILE' => ['PREVIEW_PICTURE', 'PROPS', 'PRICE', 'QUANTITY', 'SUM', 'DELETE', 'DELAY'],
        'TOTAL_BLOCK_DISPLAY' => ['bottom'],
        'OFFERS_PROPS' => [],
        'SET_TITLE' => 'N',
        'USE_DYNAMIC_SCROLL' => 'N',
        'SHOW_FILTER' => 'Y',
        'USE_GIFTS' => 'N',
        'HIDE_COUPON' => 'N',
        'CORRECT_RATIO' => 'Y',
        'AUTO_CALCULATION' => 'Y',
        'TEMPLATE_THEME' => 'blue',
    ]);
    ?>
    <div class="recommended-products"></div>
    <div class="cart-notice">
        Заказы принимаются автоматически в круглосуточном режиме. Полученные заказы комплектуются и упаковываются
        сотрудниками компании с понедельника по пятницу с 9:00 до 18:00 по Московскому времени.
        <hr/>
        <div class="cart-notice-warning">
            Если заказ был оформлен после 14:00, его укомплектование, упаковка и отправка переносится на следующий
            рабочий день.
        </div>
        <hr/>
        Для территории Москвы сверхсрочные заказы (доставка в день заказа) обрабатываются в рабочие дни только до 11:00.
    </div>

	<script>
        BX.ready(function () {
            new RecommendedProductsManager(".recommended-products", dah).Init();
        });
    </script>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"; ?>
