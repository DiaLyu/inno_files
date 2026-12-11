<?php

namespace Inno\Main\Controllers;

use Bitrix\Currency\CurrencyManager;
use Bitrix\Main\Context;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Engine\JsonController;
use Bitrix\Main\Engine\JsonPayload;
use Bitrix\Main\Error;
use Bitrix\Main\Loader;
use Bitrix\Main\Security\Random;
use Bitrix\Main\UserTable;
use Bitrix\Sale;
use CIBlockElement;
use CUser;
use Inno\Main\Repository\Course;

/**
 * Лёгкий чекаут для покупки курсов (инфоблок "courses") без обязательной авторизации.
 * В отличие от Inno\Main\Controllers\OrderController не требует доставки/адресной книги:
 * курс — не физический товар, оплата сразу после оформления.
 *
 * Если запрос пришёл от уже авторизованного пользователя (например, страницу
 * /education/order/ открыли напрямую по старой ссылке), заказ всё равно привязывается
 * к его реальному аккаунту, а не к гостевому, найденному/созданному по email из формы —
 * иначе заказ не попал бы в его "Историю заказов".
 */
class CourseOrderController extends JsonController
{
    public function configureActions(): array
    {
        return [
            'buy' => [
                'prefilters' => [],
            ],
        ];
    }

    public function buyAction(JsonPayload $jsonPayload)
    {
        Loader::includeModule('sale');
        Loader::includeModule('catalog');
        Loader::includeModule('iblock');

        $data = $jsonPayload->getData();

        $name = trim((string)($data['name'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $comment = trim((string)($data['comment'] ?? ''));

        if ($name === '' || $phone === '' || $email === '') {
            $this->addError(new Error('Заполните ФИО, телефон и email'));
            return null;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->addError(new Error('Некорректный email'));
            return null;
        }

        $siteId = Context::getCurrent()->getSite() ?: SITE_ID;

        $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), $siteId)->getOrderableItems();

        if ($basket->isEmpty()) {
            $this->addError(new Error('Корзина пуста'));
            return null;
        }

        if (!$this->basketContainsOnlyCourses($basket)) {
            $this->addError(new Error('В корзине есть товары, недоступные для оформления без регистрации'));
            return null;
        }

        \Inno\Main\Managers\Basket\CourseBasketProperties::fill($basket); // добавляет свойства курса к элементам заказа

        $userId = CurrentUser::get()->getId() ?: $this->resolveGuestUser($name, $phone, $email);
        if (!$userId) {
            return null;
        }

        $order = Sale\Order::create($siteId, $userId);
        $order->setField('CURRENCY', CurrencyManager::getBaseCurrency());
        $order->setPersonTypeId(1);

        $setBasketResult = $order->setBasket($basket);
        if (!$setBasketResult->isSuccess()) {
            foreach ($setBasketResult->getErrorMessages() as $errorMessage) {
                $this->addError(new Error($errorMessage));
            }
            return null;
        }

        $propertyCollection = $order->getPropertyCollection();
        foreach (['FIO' => $name, 'EMAIL' => $email, 'PHONE' => $phone] as $code => $value) {
            $property = $propertyCollection->getItemByOrderPropertyCode($code);
            if ($property) {
                $property->setValue($value);
            }
        }

        if ($comment !== '') {
            $order->setField('USER_DESCRIPTION', $comment);
        }

        $shipmentCollection = $order->getShipmentCollection();
        $shipment = $shipmentCollection->createItem();

        $deliveryId = (int)($_ENV['ORDER_DELIVERY_EMAIL_ID'] ?? 0);
        $deliveryService = $deliveryId ? Sale\Delivery\Services\Manager::getById($deliveryId) : null;

        $shipment->setFields([
            'DELIVERY_ID' => $deliveryService['ID'] ?? 0,
            'DELIVERY_NAME' => $deliveryService['NAME'] ?? 'Без доставки',
            'BASE_PRICE_DELIVERY' => 0,
            'CUSTOM_PRICE_DELIVERY' => 'Y',
        ]);

        $shipmentItemCollection = $shipment->getShipmentItemCollection();
        foreach ($basket as $basketItem) {
            $shipmentItem = $shipmentItemCollection->createItem($basketItem);
            $shipmentItem->setQuantity($basketItem->getQuantity());
        }

        $paymentId = (int)($_ENV['ORDER_PAYMENT_UKASSA_ID'] ?? 24);
        $paySystemService = Sale\PaySystem\Manager::getObjectById($paymentId);
        if (is_null($paySystemService)) {
            $this->addError(new Error('Не настроена оплата'));
            return null;
        }

        $paymentCollection = $order->getPaymentCollection();
        $payment = $paymentCollection->createItem($paySystemService);
        $payment->setField('SUM', $order->getPrice());

        $order->doFinalAction(true);

        $resultOrderSave = $order->save();
        if (!$resultOrderSave->isSuccess()) {
            foreach ($resultOrderSave->getErrorMessages() as $errorMessage) {
                $this->addError(new Error($errorMessage));
            }
            return null;
        }

        return [
            'redirect' => '/personal/cart/order/?ORDER_ID=' . $order->getId(),
        ];
    }

    private function basketContainsOnlyCourses(Sale\BasketBase $basket): bool
    {
        $courseIblockId = Course::getInstance()->getIblockId();

        $productIds = [];
        foreach ($basket as $basketItem) {
            $productIds[] = (int)$basketItem->getProductId();
        }
        $productIds = array_unique($productIds);

        if (empty($productIds)) {
            return false;
        }

        $foundInCourses = [];
        $res = CIBlockElement::GetList([], ['ID' => $productIds, 'IBLOCK_ID' => $courseIblockId], false, false, ['ID']);
        while ($el = $res->Fetch()) {
            $foundInCourses[] = (int)$el['ID'];
        }

        return count($foundInCourses) === count($productIds);
    }

    private function resolveGuestUser(string $name, string $phone, string $email): ?int
    {
        $existing = UserTable::getList([
            'filter' => ['=EMAIL' => $email, '=ACTIVE' => 'Y'],
            'select' => ['ID'],
            'limit' => 1,
        ])->fetch();

        if (!empty($existing['ID'])) {
            return (int)$existing['ID'];
        }

        $nameParts = preg_split('/\s+/', $name, 3);
        $lastName = $nameParts[0] ?? '';
        $firstName = $nameParts[1] ?? $lastName;
        $secondName = $nameParts[2] ?? '';

        $password = Random::getString(10);

        $user = new CUser();
        $userId = $user->Add([
            'LOGIN' => $email,
            'EMAIL' => $email,
            'NAME' => $firstName,
            'LAST_NAME' => $lastName,
            'SECOND_NAME' => $secondName,
            'PERSONAL_PHONE' => $phone,
            'PASSWORD' => $password,
            'CONFIRM_PASSWORD' => $password,
            'ACTIVE' => 'Y',
            'LID' => Context::getCurrent()->getSite() ?: SITE_ID,
        ]);

        if (!$userId) {
            $this->addError(new Error($user->LAST_ERROR ?: 'Не удалось зарегистрировать покупателя'));
            return null;
        }

        return (int)$userId;
    }
}
