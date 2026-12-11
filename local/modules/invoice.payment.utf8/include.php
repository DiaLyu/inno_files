<?php

Bitrix\Main\Loader::registerAutoLoadClasses(
    'invoice.payment.utf8',
    [
        "Invoice\Payment\Common\ITEM" => 'lib/common/ITEM.php',
        "Invoice\Payment\Common\ORDER" => 'lib/common/ORDER.php',
        "Invoice\Payment\Common\PAYMENT_METHOD" => 'lib/common/PAYMENT_METHOD.php',
        "Invoice\Payment\Common\REFUND_INFO" => 'lib/common/REFUND_INFO.php',
        "Invoice\Payment\Common\SETTINGS" => 'lib/common/SETTINGS.php',
        "Invoice\Payment\CLOSE_PAYMENT" => 'lib/CLOSE_PAYMENT.php',
        "Invoice\Payment\CREATE_PAYMENT" => 'lib/CREATE_PAYMENT.php',
        "Invoice\Payment\CREATE_REFUND" => 'lib/CREATE_REFUND.php',
        "Invoice\Payment\CREATE_TERMINAL" => 'lib/CREATE_TERMINAL.php',
        "Invoice\Payment\GET_PAYMENT" => 'lib/GET_PAYMENT.php',
        "Invoice\Payment\GET_PAYMENT_BY_ORDER" => 'lib/GET_PAYMENT_BY_ORDER.php',
        "Invoice\Payment\GET_REFUND" => 'lib/GET_REFUND.php',
        "Invoice\Payment\GET_TERMINAL" => 'lib/GET_TERMINAL.php',
        "Invoice\Payment\PaymentInfo" => 'lib/PaymentInfo.php',
        "Invoice\Payment\RefundInfo" => 'lib/RefundInfo.php',
        "Invoice\Payment\RestClient" => 'lib/RestClient.php',
        "Invoice\Payment\TerminalInfo" => 'lib/TerminalInfo.php',
        "Invoice\Payment\InvoiceProcessing" => 'invoice/InvoiceProcessing.php',
    ]
);