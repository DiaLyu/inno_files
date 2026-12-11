<?require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
if($_POST["action"] == "changeStatus") {
    \Bitrix\Main\Loader::includeModule('sale');
    $order = \Bitrix\Sale\Order::load($_POST['order_id']);
    $payments = $order->getPaymentCollection();
    $payment = $payments[0];
    if($_POST['todo'] == "accept") {
        $order->setField('STATUS_ID', 'M');
    } elseif ($_POST['todo'] == "pay") {
        $order->setField('STATUS_ID', 'F');
        $payment->setPaid('Y');
    } elseif ($_POST['todo'] == "cancel") {
        $order->setField("CANCELED","Y");
        $order->setField("REASON_CANCELED",$_POST['text']);
    }
    $order->save();
}