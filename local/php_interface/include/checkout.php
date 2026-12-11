<?php
use Bitrix\Main\Event;
use Bitrix\Main\EventManager;
use Bitrix\Main\EventResult;
use Bitrix\Sale\ResultError;
use Inno\Main\Managers\Basket\CourseBasketProperties;
use Inno\Main\Managers\CheckoutDelivery;

// The component passes its signed parameters through to its separate AJAX endpoint.
AddEventHandler('sale', 'OnSaleComponentOrderCreated', static function ($order, &$userResult, $request, &$params, &$result, &$deliveries, &$payments) {
    if (($params['INNO_CHECKOUT'] ?? '') !== 'Y') {
        return;
    }

    $basket = $order->getBasket();
    unset($result['INNO_QUOTES'], $result['INNO_SCHEDULE']);
    $slotError = '';
    if (count($basket) > 0) {
        try {
            if (!\Bitrix\Main\Loader::includeModule('inno.main') || !\Bitrix\Main\Loader::includeModule('iblock')) {
                throw new \RuntimeException('Модуль расчёта заказа недоступен.');
            }
            if (defined('COURSES_IB')) CourseBasketProperties::fill($basket);
            $options = CheckoutDelivery::calculate($order);
            $quotes = array_column($options->delivery, null, 'type');
            $deliveryId = (int)($userResult['DELIVERY_ID'] ?? 0);
            // New services configured in the admin panel use their native rules and tariffs.
            $projectServices = [];
            foreach (['EMAIL', 'MYSELFSHIPPING', 'POSOGLASOVANIU', 'MAJOREXPRESS', 'SELFCOURIER',
                'DOSTAVISTA', 'DOSTAVISTAPLANE', 'FREESHIPPING'] as $name) {
                $projectServices[(int)($_ENV['ORDER_DELIVERY_' . $name . '_ID'] ?? 0)] = true;
            }
            $courseOnly = count($quotes) === 1 && isset($quotes[(int)($_ENV['ORDER_DELIVERY_EMAIL_ID'] ?? 0)]);
            if ($courseOnly || $options->type === 'user-distributor') {
                $deliveries = array_intersect_key($deliveries, $quotes);
            } else {
                $deliveries = array_diff_key($deliveries, array_diff_key($projectServices, $quotes));
            }
            $result['INNO_QUOTES'] = $quotes;
            if (isset($quotes[$deliveryId], $deliveries[$deliveryId])) {
                $quote = $quotes[$deliveryId];
                $allowed = CheckoutDelivery::paymentIds($options, $deliveryId, (int)$order->getPersonTypeId());
                $projectPayments = [23, 24];
                foreach (['CASH', 'CARD', 'SBP', 'INVOICE', 'POSOGLASOVANIU'] as $name) {
                    $projectPayments[] = (int)($_ENV['ORDER_PAYMENT_' . $name . '_ID'] ?? 0);
                }
                $payments = $options->type === 'user-distributor'
                    ? array_intersect_key($payments, array_flip($allowed))
                    : array_diff_key($payments, array_flip(array_diff($projectPayments, $allowed)));
                $price = (float)$quote['cost'];
                $props = $order->getPropertyCollection();
                $date = $props->getItemByOrderPropertyCode('DATE_DELIVERY');
                $interval = $props->getItemByOrderPropertyCode('DELIVERY_INTERVAL');
                if (in_array($deliveryId, [
                    (int)($_ENV['ORDER_DELIVERY_SELFCOURIER_ID'] ?? 0),
                    (int)($_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ID'] ?? 0),
                ], true)) {
                    $slots = $date && $interval ? CheckoutDelivery::slots($quote, $interval) : [];
                    $chosen = null;
                    foreach ($slots as &$slot) {
                        $slot['key'] = $deliveryId . '|' . $slot['date'] . '|' . $slot['value'];
                        if ($slot['key'] === $request->get('INNO_DELIVERY_SLOT')) $chosen = $slot;
                    }
                    unset($slot);
                    $result['INNO_SCHEDULE'] = [
                        'delivery' => $deliveryId, 'slots' => $slots, 'chosen' => $chosen['key'] ?? '',
                        'dateId' => $date?->getPropertyId(), 'intervalId' => $interval?->getPropertyId(),
                    ];
                    if ($chosen) {
                        $date->setValue($chosen['date']);
                        $interval->setValue($chosen['value']);
                        $price = $chosen['price'];
                    } else {
                        $slotError = $slots ? 'Выберите доступный интервал доставки.' : 'Для этой службы нет доступных интервалов доставки.';
                    }
                } elseif (!empty($quote['delivery_date']) && $date) {
                    $date->setValue($quote['delivery_date']);
                }

                foreach ($order->getShipmentCollection() as $shipment) {
                    if (!$shipment->isSystem() && (int)$shipment->getDeliveryId() === $deliveryId) {
                        $shipment->setBasePriceDelivery($price, true);
                    }
                }
                $order->doFinalAction(true);
                // The new section takes one external payment for the complete order.
                foreach ($order->getPaymentCollection() as $payment) {
                    $payment->setField('SUM', $order->getPrice());
                    $payments = array_intersect_key($payments, \Bitrix\Sale\PaySystem\Manager::getListWithRestrictions($payment));
                }
            }
        } catch (\Throwable $exception) {
            AddMessage2Log($exception->getMessage(), 'inno.checkout');
            $message = 'Не удалось рассчитать условия доставки. Обновите страницу или обратитесь к менеджеру.';
            $result['ERROR'][] = $message;
            $result['ERROR_SORTED']['MAIN'][] = $message;
            return;
        }
    }

    // Ask the component to rebuild the shipment/payment and recalculate totals
    // when its initial default is excluded by a project restriction.
    $serviceErrors = [];
    foreach (['DELIVERY_ID' => $deliveries, 'PAY_SYSTEM_ID' => $payments] as $field => $services) {
        if (!$services) {
            $serviceErrors[] = $field === 'DELIVERY_ID' ? 'Нет доступной службы доставки.' : 'Нет доступного способа оплаты.';
        } elseif (!isset($services[$userResult[$field] ?? 0])) {
            $userResult[$field] = array_key_first($services);
            $userResult['RECREATE_ORDER'] = true;
        }
    }
    foreach ($serviceErrors as $message) {
        $result['ERROR'][] = $message;
        $result['ERROR_SORTED']['MAIN'][] = $message;
    }

    $consent = $request->getPost('INNO_CONSENT') === 'Y';
    $requestedDelivery = (int)$request->getPost('DELIVERY_ID');
    $requestedPayment = (int)$request->getPost('PAY_SYSTEM_ID');
    EventManager::getInstance()->addEventHandler('sale', 'OnSaleOrderBeforeSaved', static function (Event $event) use ($order, $consent, $deliveries, $payments, $slotError, $requestedDelivery, $requestedPayment) {
        if ($event->getParameter('ENTITY') !== $order || $order->getId()) {
            return;
        }

        $properties = $order->getPropertyCollection();
        $phone = $properties->getItemByOrderPropertyCode('PHONE')?->getValue();
        $phone = is_string($phone) ? trim($phone) : '';
        $address = $properties->getItemByOrderPropertyCode('ADDRESS')?->getValue();
        $errors = $slotError === '' ? [] : [$slotError];
        if (!preg_match('/^\+?[0-9 ()-]+$/D', $phone) || !preg_match('/^[0-9]{10,15}$/D', preg_replace('/[^0-9]/', '', $phone))) {
            $errors[] = 'Введите номер телефона с кодом города или страны.';
        }
        if (!is_string($address) || trim($address) === '') {
            $errors[] = 'Укажите адрес получателя.';
        }
        if (!$consent) {
            $errors[] = 'Подтвердите согласие на обработку персональных данных.';
        }
        foreach ($order->getShipmentCollection() as $shipment) {
            if (!$shipment->isSystem() && (!isset($deliveries[$shipment->getDeliveryId()]) || $requestedDelivery !== (int)$shipment->getDeliveryId())) {
                $errors[] = 'Выберите доступную службу доставки.';
            }
        }
        foreach ($order->getPaymentCollection() as $payment) {
            if (!$payment->isInner() && (!isset($payments[$payment->getPaymentSystemId()]) || $requestedPayment !== (int)$payment->getPaymentSystemId())) {
                $errors[] = 'Выберите доступный способ оплаты.';
            }
        }
        if ($errors) {
            return new EventResult(EventResult::ERROR, new ResultError(implode(' ', $errors), 'INNO_CHECKOUT_REQUIRED'));
        }
    });
});

AddEventHandler('sale', 'OnSaleComponentOrderJsData', static function (&$result, &$params) {
    if (($params['INNO_CHECKOUT'] ?? '') !== 'Y' || empty($result['JS_DATA']['ORDER_PROP']['properties'])) {
        return;
    }

    $result['JS_DATA']['INNO_SCHEDULE'] = $result['INNO_SCHEDULE'] ?? null;
    foreach ($result['JS_DATA']['DELIVERY'] as &$delivery) {
        $quote = $result['INNO_QUOTES'][$delivery['ID']] ?? null;
        if (!$quote) continue;
        $delivery['PRICE'] = (float)$quote['cost'];
        if (($delivery['CHECKED'] ?? '') === 'Y') {
            $delivery['PRICE'] = $result['DELIVERY_PRICE'];
        }
        $delivery['PRICE_FORMATED'] = SaleFormatCurrency($delivery['PRICE'], $delivery['CURRENCY']);
        unset($delivery['DELIVERY_DISCOUNT_PRICE'], $delivery['DELIVERY_DISCOUNT_PRICE_FORMATED']);
        $delivery['PERIOD_TEXT'] = $quote['period'] ?? '';
        if (!empty($quote['additional_info']['address'])) {
            $delivery['INNO_PICKUP_INFO'] = array_values(array_intersect_key(
                $quote['additional_info'], array_flip(['title', 'address', 'worktime', 'info'])
            ));
        }
    }
    unset($delivery);

    foreach ($result['JS_DATA']['ORDER_PROP']['properties'] as &$property) {
        if (in_array($property['CODE'], ['PHONE', 'ADDRESS'], true)) {
            $property['REQUIRED'] = 'Y';
        }
    }
});

// Bring the current customer's saved address into an initially empty Bitrix profile.
AddEventHandler('sale', 'OnSaleComponentOrderProperties', static function (&$userResult, $request, &$params) {
    global $USER;
    if (($params['INNO_CHECKOUT'] ?? '') !== 'Y' || $request->isPost() || !$USER->IsAuthorized()
        || !\Bitrix\Main\Loader::includeModule('inno.main')) {
        return;
    }

    $personType = (int)$userResult['PERSON_TYPE_ID'];
    $address = \Inno\Main\Entity\AddressTable::getRow([
        'filter' => ['=user_id' => (int)$USER->GetID(), '=person_type' => $personType, '=deleted' => false],
        'order' => ['is_used' => 'DESC', 'id' => 'DESC'],
    ]);
    if (!$address) {
        return;
    }

    $fields = [
        'FIO' => 'person_name', 'CONTACT_PERSON' => 'person_name', 'PHONE' => 'person_phone',
        'EMAIL' => 'person_email', 'ADDRESS' => 'address', 'STREET' => 'address', 'CITY' => 'city',
        'OFFICE' => 'flat', 'COMPANY' => 'company_name', 'INN' => 'company_inn', 'KPP' => 'company_kpp',
        'BIK' => 'company_bik', 'RS' => 'company_bill', 'ADDRESS_NAME' => 'name',
    ];
    $properties = \Bitrix\Sale\Internals\OrderPropsTable::getList([
        'select' => ['ID', 'CODE'],
        'filter' => ['=PERSON_TYPE_ID' => $personType, '=ACTIVE' => 'Y', '@CODE' => array_keys($fields)],
    ]);
    while ($property = $properties->fetch()) {
        $id = $property['ID'];
        if (empty($userResult['ORDER_PROP'][$id]) && !empty($address[$fields[$property['CODE']]])) {
            $userResult['ORDER_PROP'][$id] = $address[$fields[$property['CODE']]];
        }
    }
});
