<?php

use Invoice\Payment\InvoiceProcessing;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
include(GetLangFileName(dirname(__FILE__) . "/", "/payment.php"));

$id = $orderNumber = CSalePaySystemAction::GetParamValue("ORDER_ID");

if ($id == null) {
    $id = @$_GET['ORDER_ID'];
}

//include("InvoiceProcessing.php");
\Bitrix\Main\Loader::includeModule('invoice.payment.utf8');

$processing = new InvoiceProcessing();

try {
    if ($_REQUEST['paymentPage'] === 'prepare'){
        $link = $processing->createPayment($id);
    }

    $order = \Bitrix\Sale\Order::load($id);

    require_once($_SERVER['DOCUMENT_ROOT'] . '/local/modules/invoice.payment.utf8/templates/template_base.php');

} catch (Exception $ex) {
    echo "Ошибка при создании платежа, обратитесь к администратору";
}

?>


