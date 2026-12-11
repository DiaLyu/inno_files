<?require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
if($_POST['order_id']) {
    \Bitrix\Main\Loader::includeModule('sale');
    $order = \Bitrix\Sale\Order::load($_POST['order_id']);
    $payments = $order->getPaymentCollection();
    $payment = $payments[0];
    $flagPaid = $payment->isPaid();
    $payment->setPaid('Y');

    $order->setField('STATUS_ID', 'P');
    $order->save();
}