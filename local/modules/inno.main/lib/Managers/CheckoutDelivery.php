<?php
namespace Inno\Main\Managers;

use Bitrix\Iblock\ElementTable;
use Bitrix\Sale\Location\LocationTable;
use Bitrix\Sale\Order;
use Inno\Main\Controllers\OrderController;
use Inno\Main\DTO\Order\Form;

/** Project tariffs and appointment times for the native order component. */
final class CheckoutDelivery
{
    public static function calculate(Order $order): Form
    {
        $form = new Form();
        $form->addressId = 0;
        $form->address = self::address($order);
        $form->type = 'manager';
        if (isUserByDistributor($order->getUserId())) {
            $form->type = 'user-distributor';
        } elseif (isDistributor($order->getUserId())) {
            $form->type = 'distributor';
        }

        $basket = $order->getBasket();
        $ids = [];
        foreach ($basket as $item) {
            $ids[] = $item->getProductId();
        }
        $blocks = array_column(ElementTable::getList([
            'select' => ['ID', 'IBLOCK_ID'], 'filter' => ['@ID' => array_unique($ids)],
        ])->fetchAll(), 'IBLOCK_ID', 'ID');

        $items = [];
        $quantity = 0;
        foreach ($basket as $item) {
            $items[] = [
                'product_id' => (int)$item->getProductId(),
                'iblock_id' => (int)($blocks[$item->getProductId()] ?? 0),
                'total' => ['base' => $item->getBasePrice() * $item->getQuantity(), 'discount' => $item->getFinalPrice()],
            ];
            $quantity += $item->getQuantity();
        }
        $base = (float)$basket->getBasePrice();
        $price = (float)$basket->getPrice();
        $form->basket = ['items' => $items, 'totalCount' => $quantity, 'total' => [
            'base' => $base, 'discount' => $price, 'percent' => $base > 0 ? round(100 * ($base - $price) / $base) : 0,
        ]];
        if ($form->address && (int)($_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_INTERVAL_STEP'] ?? 0) <= 0) {
            throw new \RuntimeException('Не задан шаг интервалов доставки.');
        }
        $controller = new OrderController();
        $controller->calculateCheckoutOptions($form);
        if ($controller->getErrors()) {
            throw new \RuntimeException('Не удалось рассчитать условия доставки.');
        }
        return $form;
    }

    private static function address(Order $order): array
    {
        $props = $order->getPropertyCollection();
        $city = (string)$props->getItemByOrderPropertyCode('CITY')?->getValue();
        $region = (string)$props->getItemByOrderPropertyCode('REGION')?->getValue();
        $location = $props->getDeliveryLocation()?->getValue();
        if ($location) {
            $path = LocationTable::getPathToNodeByCode($location, [
                'select' => ['NAME_RU' => 'NAME.NAME', 'KIND' => 'TYPE.CODE'],
                'filter' => ['=NAME.LANGUAGE_ID' => 'ru'],
                'order' => ['LEFT_MARGIN' => 'ASC'],
            ]);
            while ($row = $path->fetch()) {
                if ($row['KIND'] === 'REGION') $region = $row['NAME_RU'];
                if (in_array($row['KIND'], ['CITY', 'VILLAGE'], true)) $city = $row['NAME_RU'];
            }
        }
        return $city !== '' ? ['city' => $city, 'region' => $region] : [];
    }

    /** Values are the persisted order property values, captions are for display. */
    public static function slots(array $quote, $intervalProperty): array
    {
        $slots = [];
        $enum = $intervalProperty && $intervalProperty->getProperty()['TYPE'] === 'ENUM';
        $values = [];
        if ($enum) {
            $variants = \CSaleOrderPropsVariant::GetList(['SORT' => 'ASC'], ['ORDER_PROPS_ID' => $intervalProperty->getPropertyId()]);
            while ($row = $variants->Fetch()) {
                $values[$row['NAME']] = (string)$row['VALUE'];
            }
        }
        foreach ($quote['additional_info'] ?? [] as $day) {
            if (!is_array($day) || empty($day['enabled'])) continue;
            foreach ($day['time'] ?? [] as $time) {
                if ($enum && !isset($values[$time])) continue;
                $slots[] = [
                    'date' => $day['date'], 'time' => $time, 'value' => $enum ? $values[$time] : $time,
                    'price' => (float)($day['cost'] ?? $quote['cost']),
                ];
            }
        }
        return $slots;
    }

    public static function paymentIds(Form $form, int $deliveryId, int $personType): array
    {
        if ($deliveryId === (int)($_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'] ?? 4)) {
            return [(int)($_ENV['ORDER_PAYMENT_POSOGLASOVANIU_ID'] ?? 0)];
        }
        $ids = [
            'ukassa' => 24, 'manager' => 23,
            'cash' => (int)($_ENV['ORDER_PAYMENT_CASH_ID'] ?? 0),
            'card' => (int)($_ENV['ORDER_PAYMENT_CARD_ID'] ?? 0),
            'sbp' => (int)($_ENV['ORDER_PAYMENT_SBP_ID'] ?? 0),
            'invoice' => (int)($_ENV['ORDER_PAYMENT_INVOICE_ID'] ?? 0),
        ];
        $allowed = [];
        foreach ($form->payments as $method) {
            if (!empty($method['personType']) && (int)$method['personType'] !== $personType) continue;
            if (in_array($deliveryId, $method['availableDelivery'] ?? [], true)) {
                $allowed[] = $ids[$method['type']] ?? 0;
            }
        }
        return $allowed;
    }
}
