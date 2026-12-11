<?require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
if($_POST["action"] == "add") {
    $productId = $_POST['item_id'];
    $quantity = $_POST['quantity'];

    Bitrix\Main\Loader::includeModule("catalog");

    $fields = [
        'PRODUCT_ID' => $productId,
        'QUANTITY' => $quantity,
    ];
    $r = Bitrix\Catalog\Product\Basket::addProduct($fields);
    if (!$r->isSuccess()) {
        var_dump($r->getErrorMessages());
    } else {
        print_r('Товар был добавлен в корзину');
    }
} elseif ($_POST['action'] == "repeat") {
    $data = $_POST['data_order'];

    Bitrix\Main\Loader::includeModule("catalog");

    foreach ($data as $order) {
        $fields = [
            'PRODUCT_ID' => $order['ID'],
            'QUANTITY' => $order['QUANTITY'],
        ];
        $r = Bitrix\Catalog\Product\Basket::addProduct($fields);
        if (!$r->isSuccess()) {
            $arLog[$order['ID']][] = $r->getErrorMessages();
        } else {
            $arLog[$order['ID']][] = 'Товар '.$order["ID"].' был добавлен в корзину';
        }
    }

    print_r(json_encode($arLog));
}