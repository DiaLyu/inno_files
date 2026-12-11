<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
$APPLICATION->IncludeComponent('bitrix:sale.order.payment', '', []);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
