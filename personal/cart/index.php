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
    <h1 class="header">Корзина <span class="cart-products-count"></span></h1>
<?php require($_SERVER['DOCUMENT_ROOT'] . '/includes/func/manager_new.php'); ?>
    <div class="d--policy d--privacy d--privacy-row">
        Оформляя заказ, вы принимаете <a href="/legal/inno_public_offer.pdf" target="_blank">Публичную оферту</a>. Возвраты — по <a href="/legal/inno_refund_policy.pdf" target="_blank">Политике возврата денежных средств</a>.
    </div>
    <div id="cart-container"></div>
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
		let cm = new CartManager(".order-total", "#cart-container", ".cart-products-count", dah);
		let rpm = new RecommendedProductsManager(".recommended-products", dah);
		
		$(document).ready(function () {
			cm.Init();
			rpm.Init();
		});
	</script>

<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>