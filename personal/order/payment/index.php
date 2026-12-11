<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
require($_SERVER["DOCUMENT_ROOT"] . '/local/modules/invoice.payment.utf8/invoice/InvoiceProcessing.php');
require($_SERVER["DOCUMENT_ROOT"] . '/local/modules/invoice.payment.utf8/lib/RestClient.php');
require($_SERVER["DOCUMENT_ROOT"] . '/local/modules/invoice.payment.utf8/lib/CREATE_PAYMENT.php');
require($_SERVER["DOCUMENT_ROOT"] . '/local/modules/invoice.payment.utf8/lib/common/ORDER.php');
require($_SERVER["DOCUMENT_ROOT"] . '/local/modules/invoice.payment.utf8/lib/common/SETTINGS.php');
require($_SERVER["DOCUMENT_ROOT"] . '/local/modules/invoice.payment.utf8/lib/common/ITEM.php');
use Invoice\Payment\InvoiceProcessing;

/**
 * @global \CMain $APPLICATION ;
 */

\CModule::IncludeModule("sale");
\CModule::IncludeModule("catalog");

$APPLICATION->SetTitle("Оплата заказа");
$id = \CSalePaySystemAction::GetParamValue("ORDER_ID");

if ($id == null) {
    $id = @$_GET['ORDER_ID'];
}
$order = \Bitrix\Sale\Order::load($id);
$paymentCollection = $order->getPaymentCollection();

foreach ($paymentCollection as $payment) {
    // Перенаправляем на СБП
    if ($payment->getField('PAY_SYSTEM_ID') == $_ENV['ORDER_PAYMENT_SBP_ID']){
        $processing = new InvoiceProcessing();
        die('<script>window.location.replace("' . $processing->createPayment($id) . '")</script>');
    }
}
?>
<?php $APPLICATION->IncludeComponent(
    "bitrix:sale.order.payment",
    "",
    array()
); ?>
<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_after.php"); ?>
