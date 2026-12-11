<?php namespace Rest\Catalog;

use Bitrix\Main\Context,
    Bitrix\Currency\CurrencyManager,
    Bitrix\Sale\PaySystem,
    Bitrix\Main\Engine\CurrentUser,
    Bitrix\Main\Type\DateTime,
    Devmakis\ProdCalendar\Cache\FileJsonCache,
    Devmakis\ProdCalendar\Calendar,
    Devmakis\ProdCalendar\Clients\XmlCalendarClient,
    Devmakis\ProdCalendar\Country;

use Bitrix\Highloadblock as HL;

/**
 * Класс для работы с разделаами
 */
class Order {
    /**
     * Формирование фейкового заказа
     * @return array
     */
    public static function saveFakeOrder($arData = []) {
        if(empty($arData))
            return;

        //$user_id = $GLOBALS['USER']->GetID();
        $user_id = 2912; //Авто пользователь дев
        //$user_id = 2967; //Авто пользователь прод

        $DELIVERY_ID = 4;
        $PAYMENT_ID = 23;
        $QUANTITY = 1;

        $formName = $arData['FORM'];

        \Bitrix\Main\Loader::includeModule("sale");
        \Bitrix\Main\Loader::includeModule("catalog");

        $siteId = Context::getCurrent()->getSite();
        $currencyCode = \Bitrix\Currency\CurrencyManager::getBaseCurrency();

        $adress = 'Требуется уточнение';

        // Создаёт новый заказ
        $order = \Bitrix\Sale\Order::create($siteId, $user_id);

        $order->setPersonTypeId(1);

        $order->setField('CURRENCY', $currencyCode);

        if ($arData['COMMENT']) {
            $order->setField('USER_DESCRIPTION', $arData['COMMENT']); // Устанавливаем поля комментария покупателя
        }

        if($arData['ITEM'] > 0){
            //$siteID = \Bitrix\Main\Context::getCurrent()->getSite();
            $basket = \Bitrix\Sale\Basket::create(SITE_ID);

            $item = $basket->createItem('catalog', $arData['ITEM']);
            $item->setFields(
                array(
                    'QUANTITY' => $QUANTITY,
                    'CURRENCY' => $currencyCode,
                    'LID' => SITE_ID,
                    'PRODUCT_PROVIDER_CLASS'=>'\CCatalogProductProvider',
                )
            );

            $newBasketItems[] = $item;

            // привязываем корзину к заказу
            $order->setBasket($basket);
        }

        $shipmentCollection = $order->getShipmentCollection();
        $shipment = $shipmentCollection->createItem(
            \Bitrix\Sale\Delivery\Services\Manager::getObjectById($DELIVERY_ID)
        );
        $shipmentItemCollection = $shipment->getShipmentItemCollection();

        foreach ($shipmentCollection as $shipment) {
            if (!$shipment->isSystem()) {
                foreach ($newBasketItems as $newBasketItem) {
                    /** @var \Bitrix\Sale\Shipment $shipment */
                    $shipmentItemCollection = $shipment->getShipmentItemCollection();
                    $shipmentItem = $shipmentItemCollection->createItem($newBasketItem);
                    $shipmentItem->setQuantity($item->getQuantity());
                }
                break;
            }
        }

        $paymentCollection = $order->getPaymentCollection();
        $payment = $paymentCollection->createItem();
        $paySystemService = PaySystem\Manager::getObjectById($PAYMENT_ID);
        $payment->setFields(array(
            'PAY_SYSTEM_ID' => $paySystemService->getField("PAY_SYSTEM_ID"),
            'PAY_SYSTEM_NAME' => $paySystemService->getField("NAME"),
        ));

        $order->setField('PRICE', 1);

        // Устанавливаем свойства
        $propertyCollection = $order->getPropertyCollection();
        $count = 0;
        foreach ($propertyCollection as $property)
        {
            if($property->getField('CODE') == 'PHONE' && $arData['PHONE']) {
                $property->setValue($arData['PHONE']);
            }
            if($property->getField('CODE') == 'ADDRESS') {
                $property->setValue($adress);
            }
            if($property->getField('CODE') == 'FORM_TEXT' && $arData['FORM']) {
                $property->setValue($formName);
            }
            if($arData['NAME'] && $property->getField('CODE') == 'FIO') {
                $property->setValue($arData['NAME']);
            }
            if($property->getField('CODE') == 'EMAIL' && $arData['EMAIL']) {
                $property->setValue($arData['EMAIL']);
            }

            /*if($count == 4) {
                break;
            }*/
        }

        if($arData['PHONE']){
            $phoneProp = $propertyCollection->getPhone();
            if($phoneProp)
                $phoneProp->setValue($arData['PHONE']);
        }

        if($arData['NAME']){
            $nameProp = $propertyCollection->getPayerName();
            if ($nameProp)
                $nameProp->setValue($arData['NAME']);
        }

        $addrPropValue  = $propertyCollection->getAddress();
        if($addrPropValue)
            $addrPropValue->setValue($adress);

        if($arData['EMAIL']){
            $emailPropValue = $propertyCollection->getUserEmail();
            if($emailPropValue)
                $emailPropValue->setValue($arData['EMAIL']);
        }

        if(\CModule::IncludeModule("inno.main"))        {
            // Сохраняем
            $order->doFinalAction(true);
            $result = $order->save();
            $orderId = $order->getId();
        }
    }

    public static function OnSaleComponentOrderResultPreparedHandler($order, &$userResult, $request, &$params, &$arResult)
    {
        global $USER;
        if (!$USER || !$USER->IsAuthorized() || (($params['INNO_CHECKOUT'] ?? '') === 'Y' && $request->isPost())) {
            return;
        }

        // Берём реквизиты из профиля (включая UF_*)
        $u = \Bitrix\Main\UserTable::getList([
            'select' => [
                'ID',
                'WORK_COMPANY',               // фолбек для COMPANY
                'UF_LEGAL_NAME',              // Юр. название (если есть)
                'UF_INN','UF_KPP','UF_OGRN',
                'UF_BIK','UF_RS_NUM','UF_BANK'
            ],
            'filter' => ['=ID' => $USER->GetID()],
            'limit'  => 1,
        ])->fetch();

        if (!$u) {
            return;
        }

        // Источник значений из профиля
        $src = [
            'COMPANY' => $u['UF_LEGAL_NAME'] ?: $u['WORK_COMPANY'],
            'INN'     => $u['UF_INN'] ?? null,
            'KPP'     => $u['UF_KPP'] ?? null,
            'OGRN'    => $u['UF_OGRN'] ?? null,
            'BIK'     => $u['UF_BIK'] ?? null,
            'RS'      => $u['UF_RS_NUM'] ?? null, // ВАЖНО: UF_RS_NUM
            'BANK'    => $u['UF_BANK'] ?? null,
        ];

        $legalPropCodes = ['COMPANY','INN','KPP','OGRN','BIK','RS','BANK'];

        // Хелпер: заполнить только пустые значения, только если это юр.лицо
        $prefill = static function(array &$props) use ($src, $legalPropCodes) {
            if (empty($props)) return;

            // Считаем, что выбран "юр. лицо", если в текущем наборе есть хотя бы одно из нужных полей
            $hasLegal = false;
            foreach ($props as $p) {
                if (!empty($p['CODE']) && in_array($p['CODE'], $legalPropCodes, true)) {
                    $hasLegal = true; break;
                }
            }
            if (!$hasLegal) return;

            foreach ($props as &$p) {
                $code = $p['CODE'] ?? null;
                if (!$code || !array_key_exists($code, $src)) continue;

                // уже есть значение?
                $hasValue = false;
                if (array_key_exists('VALUE', $p)) {
                    $v = $p['VALUE'];
                    if (is_array($v))   $hasValue = implode('', array_map('strval', $v)) !== '';
                    else                $hasValue = (string)$v !== '';
                }

                if (!$hasValue && !empty($src[$code])) {
                    $p['VALUE'] = is_array($p['VALUE'] ?? null) ? [$src[$code]] : $src[$code];
                }
            }
            unset($p);
        };


        // Новый шаблон (sale.order.ajax): JS_DATA -> ORDER_PROP -> properties
        if (!empty($arResult['JS_DATA']['ORDER_PROP']['properties']) && is_array($arResult['JS_DATA']['ORDER_PROP']['properties'])) {
            $props =& $arResult['JS_DATA']['ORDER_PROP']['properties'];
            $prefill($props);
        }

        // Старые структуры (на всякий случай)
        foreach (['USER_PROPS_Y','USER_PROPS_N'] as $sect) {
            if (!empty($arResult['ORDER_PROP'][$sect]) && is_array($arResult['ORDER_PROP'][$sect])) {
                $props =& $arResult['ORDER_PROP'][$sect];
                $prefill($props);
            }
        }
    }

    //Добавить/обновить свойство заказа
    public static function addOrderProperty($prop_id, $value, $order)
    {
        if (!strlen($prop_id)) {
            return false;
        }
        if (\CModule::IncludeModule('sale')) {
            if ($arOrderProps = \CSaleOrderProps::GetByID($prop_id)) {
                $db_vals = \CSaleOrderPropsValue::GetList(array(), array('ORDER_ID' => $order, 'ORDER_PROPS_ID' => $arOrderProps['ID']));
                if ($arVals = $db_vals->Fetch()) {
                    return \CSaleOrderPropsValue::Update($arVals['ID'], array(
                        'NAME' => $arVals['NAME'],
                        'CODE' => $arVals['CODE'],
                        'ORDER_PROPS_ID' => $arVals['ORDER_PROPS_ID'],
                        'ORDER_ID' => $arVals['ORDER_ID'],
                        'VALUE' => $value
                    ));
                } else {
                    return \CSaleOrderPropsValue::Add(array(
                        'NAME' => $arOrderProps['NAME'],
                        'CODE' => $arOrderProps['CODE'],
                        'ORDER_PROPS_ID' => $arOrderProps['ID'],
                        'ORDER_ID' => $order,
                        'VALUE' => $value
                    ));
                }
            }
        }
    }

    //Если клиент является клиентом дистрибьютора запишем это в заказ и HL
    public static function OnOrderSaveHandler($orderId, $arFields, $arOrder, $isNew)
    {
        // имя физ.лица для 1с
        global $USER;
        $order = \Bitrix\Sale\Order::load($orderId);
        $propertyCollection = $order->getPropertyCollection();

        if ($isNew){
            if ($arFields['PERSON_TYPE_ID'] == 1) {
                $l = $USER->GetParam("LAST_NAME");

                $needSave = true;
                $propName1C = $propertyCollection->getItemByOrderPropertyId(44);

                $propName1C->setValue($l . " " . $USER->GetParam("FIRST_NAME") . " " . $USER->GetParam("SECOND_NAME") . "");

                if ($lab = GetLaboratory()) {
                    $propLab = $propertyCollection->getItemByOrderPropertyId(52);
                    $propName1C->setValue($lab['ID']);
                }

                if (in_array($arFields['PAY_SYSTEM_ID'], \Settings::$EXCHANGE_SET_PAID)) {
                    $propPaid = $propertyCollection->getItemByOrderPropertyId(76);
                    $propPaid->setValue("Y");
                }
            } elseif ($arFields['PERSON_TYPE_ID'] == 2) {
                if ($lab = GetLaboratory()) {
                    $propLab = $propertyCollection->getItemByOrderPropertyId(52);
                    $propName1C->setValue($lab['ID']);
                    $needSave = true;
                }

                if (in_array($arFields['PAY_SYSTEM_ID'], \Settings::$EXCHANGE_SET_PAID)) {
                    $propPaid = $propertyCollection->getItemByOrderPropertyId(75);
                    $propPaid->setValue('Y');
                    $needSave = true;
                }
            }
        }

        // Переформатирование даты, сохранять всегда
        $needSave = true;
        $arProps = [61, 62];
        foreach ($arProps as $prop) {
            $propInDB = $propertyCollection->getItemByOrderPropertyId($prop);
            if ($propInDB) {
                $val = $propInDB->getValue();
                if (!empty($val)){
                    $propInDB->setValue(date("d-m-Y", strtotime($val)));
                } elseif (empty($val) && $arFields['DELIVERY_ID'] === 53){
                    $propInDB->setValue(date("d-m-Y"));
                }
            }
        }

        if (substr_count($order->getField('COMMENTS'), 'Номер заказа') == 0){
            $commentStr = 'Номер заказа: ' . $orderId . ".\r\n";
        }

        $commentStr .= $order->getField('COMMENTS');
        $order->setField('COMMENTS', $commentStr);

        if ($needSave) {
            $order->save();
        }
    }

    //Если клиент является клиентом дистрибьютора запишем это в заказ и HL
    public static function removeConverterXMLID($ID, $arFields, $arOrder, $isNew)
    {
        $basket = \Bitrix\Sale\Order::load($ID)->getBasket();

        foreach ($basket as $basketItem) {
            $XML_ID = $basketItem->getField("PRODUCT_XML_ID");
            $arTmp = explode('#', $XML_ID);
            if (count($arTmp) > 1) {
                $correctXmlId = $arTmp[1];
                $basketItem->setField("PRODUCT_XML_ID", $correctXmlId);
                $basketItem->save();
            }

        }
    }

    //Если клиент является клиентом дистрибьютора запишем это в заказ и HL
    public static function AddOrderByDistributor($ID, $arFields, $arOrder, $isNew)
    {
        if (isUserByDistributor($arFields['USER_ID']) && $isNew) {
            $arFields['PERSON_TYPE_ID'] == 1 ? $distributorProp = 59 : $distributorProp = 58;

            self::addOrderProperty($distributorProp, $arFields['USER_ID'], $ID);
            if ($arOrder['ORDER_PROP'][10]) {
                $arDistributor = getDistributor($arFields['USER_ID']);
                self:: addOrderProperty(60, $arOrder['ORDER_PROP'][10], $ID);
                self::addOrderProperty(10, $arDistributor['PROPERTY_INN_VALUE'], $ID);
            }

            \CModule::IncludeModule("highloadblock");

            $hlblock = HL\HighloadBlockTable::getById(1)->fetch();
            $entity = HL\HighloadBlockTable::compileEntity($hlblock);
            $obj = $entity->getDataClass();

            foreach ($arOrder['BASKET_ITEMS'] as $arItem) {
                $result = array(
                    'UF_ORDER_ID' => $ID,
                    'UF_USER_ID' => $arFields['USER_ID'],
                    'UF_ITEM_ID' => $arItem['PRODUCT_ID'],
                    'UF_ITEM_NAME' => $arItem['NAME'],
                    'UF_ITEM_URL' => $arItem['DETAIL_PAGE_URL'],
                    'UF_ITEM_PRICE' => $arItem['PRICE'],
                    'UF_QUANTITY' => $arItem['QUANTITY'],
                    'UF_BASE_PRICE' => $arItem['BASE_PRICE']
                );
                $resultAdd = $obj::add($result);
            }
        }
    }

    //Способ оплаты и доставки в комментарий менеджера
    public static function OnSaleOrderBeforeSavedHandler(\Bitrix\Main\Event $event)
    {
        /** @var Order $order */
        $order = $event->getParameter("ENTITY");

        $personType = 'Клиент';
        if (isUserByDistributor(CurrentUser::get()->getId())) {
            $personType = 'Представитель';
        } elseif (isDistributor(CurrentUser::get()->getId())) {
            $personType = 'дистрибьютор';
        }

        if (empty($order->getId())) {
            $arPaySys = \CSalePaySystem::GetByID($order->getField('PAY_SYSTEM_ID'));
            $arDelivID = $order->getField("DELIVERY_ID");
            $arDelivSys = \Bitrix\Sale\Delivery\Services\Manager::getById($arDelivID);

            $propertyCollection = $order->getPropertyCollection();
            $arProperty = $propertyCollection->getArray();
            $address = '';
            foreach ($arProperty['properties'] as $prop) {

                if ($prop['CODE'] == 'STREET') $address .= $prop['VALUE'][0];
                if ($prop['CODE'] == 'HOUSE') $address .= ', д. ' . $prop['VALUE'][0];
                if ($prop['CODE'] == 'OFFICE') $address .= ', кв/офис ' . $prop['VALUE'][0];
                if ($prop['CODE'] == 'PHONE') $phone = $prop['VALUE'][0];
                if ($prop['CODE'] == 'EMAIL') $email = $prop['VALUE'][0];
                if ($prop['CODE'] == 'FIO' || $prop['CODE'] == 'CONTACT_PERSON') $fio = $prop['VALUE'][0];
                if ($prop['CODE'] == 'DATE_DELIVERY') {
                    if ($arDelivID == 55){
                        $currentDateTime = new \DateTime();
                        $fileCacheCalendar = new FileJsonCache(
                            $_SERVER['DOCUMENT_ROOT'] . '/local/modules/inno.main/calendar/calendar.xml', 3600);
                        $calendarClient = new XmlCalendarClient(Country::RUSSIA,
                            $fileCacheCalendar);
                        $calendar = new Calendar($calendarClient);
                        $currentBitrixDateTime = new DateTime();

                        $currentBitrixDateTime->add('1 day');
                        $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
                        $currentDateTime->setTimestamp($deliveryDateTimestamp);
                        // Если день рабочий
                        if (! $calendar->isNonWorking($currentDateTime)) {
                            $dateDelivery = $currentDateTime->format('d-m-Y');
                        } else {
                            $deliveryDateTime = $calendar->nearestWorkingDate(
                                $currentDateTime);
                            $currentBitrixDateTime = DateTime::createFromPhp(
                                $deliveryDateTime);
                            $dateDelivery = $currentBitrixDateTime->format('d-m-Y');
                        }

                        if ($order->getPersonTypeId() === 1){ // физ. лицо
                            $propertyCollection->getItemByOrderPropertyId(61)->setValue($dateDelivery);
                        } else {
                            $propertyCollection->getItemByOrderPropertyId(62)->setValue($dateDelivery);
                        }
                    }
                    else {
                        $dateDelivery = $prop['VALUE'][0]
                            ? date("d-m-Y", strtotime($prop['VALUE'][0]))
                            : null;
                    }
                }
                if ($prop['CODE'] == 'DELIVERY_INTERVAL') {
                    $deliveryInterval = $prop['OPTIONS'][$prop['VALUE'][0]] ?? '';
                }
            }

            $str = 'Тип клиента: ' . $personType . "\r\n";
            $str .= 'Способ оплаты на сайте: ' . $arPaySys['NAME'] . "\r\n";

            if ($arDelivSys['ID'] != 1){
                $str .= 'Адрес доставки на сайте: ' . $address . "\r\n";
            }

            $str .= 'Способ доставки на сайте: ' . $arDelivSys['NAME'] . "\r\n";

            if (!empty($dateDelivery)){
                $str .= 'Когда доставить: ' . $dateDelivery . ' ' . $deliveryInterval . "\r\n";
            }

            $str .= 'Контактное лицо: ' . $fio . "\r\n";
            $str .= 'Телефон: ' . $phone . "\r\n";
            $str .= 'Email: ' . $email . "\r\n";

            $order->setField('COMMENTS',  $str);

            $event->addResult(
                new \Bitrix\Main\EventResult(
                    \Bitrix\Main\EventResult::SUCCESS, $order
                )
            );
        }
    }

    //Заказы дистрибьютора не попадают в 1С
    public static function OnBeforeOrderAddHandler(&$arFields)
    {
        //https://tracker.dev9.ru/issues/851#note-7
        //чтобы заказы не выгружались в 1С от клиентов дитсрибьютера
        if (isUserByDistributor()) {
            $arFields['SITE_ID'] = 's2';
            $arFields['LID'] = 's2';
        }

        $city_id = $arFields['ORDER_PROP']['18'] ?: $arFields['ORDER_PROP']['6'];
        //if ($city_id){
            $arLocs = \CSaleLocation::GetByID($city_id, LANGUAGE_ID);
            if (empty($arLocs['CITY_NAME_ORIG'])) {
                global $APPLICATION;
                $APPLICATION->ThrowException('Местоположение обязательно для заполнения.');
                return false;
            }
        //}
    }

    public static function OnSaleCheckPrepareDataHandler($data, $checkType)
    {
        $logFile = $_SERVER['DOCUMENT_ROOT'] . '/upload/check_prepare_log.txt';

        // Функция для логирования
        $log = function ($message, $context = []) use ($logFile) {
            $line = date('Y-m-d H:i:s') . ' | ' . $message;
            if (!empty($context)) {
                $line .= ' | ' . print_r($context, true);
            }
            $line .= PHP_EOL . str_repeat('-', 80) . PHP_EOL;
            file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
        };

        try {
            if (!is_array($data) || empty($data['PRODUCTS'])) {
                $log('EARLY RETURN: data is not array or PRODUCTS is empty');
                return $data;
            }

            if (!\Bitrix\Main\Loader::includeModule('iblock')) {
                $log('ERROR: Failed to include module iblock');
                return $data;
            }

            foreach ($data['PRODUCTS'] as $index => &$item) {
                $basketItem = $item['ENTITY'] ?? null;

                if (!$basketItem || !method_exists($basketItem, 'getProductId')) {
                    continue;
                }

                $productId = (int)$basketItem->getProductId();
                $iblockId = (int)\CIBlockElement::GetIBlockByID($productId);

                if ($iblockId !== COURSES_IB) {
                    continue;
                }

                // Получаем свойства даты и времени
                $element = \CIBlockElement::GetList(
                    [],
                    [
                        'IBLOCK_ID' => COURSES_IB,
                        'ID' => $productId,
                    ],
                    false,
                    false,
                    [
                        'ID',
                        'PROPERTY_EDUCATIONS_COURSES_DATE',
                        'PROPERTY_EDUCATIONS_COURSES_TIME_START',
                    ]
                )->Fetch();

                $date = trim($element['PROPERTY_EDUCATIONS_COURSES_DATE_VALUE'] ?? '');
                $time = trim($element['PROPERTY_EDUCATIONS_COURSES_TIME_START_VALUE'] ?? '');

                $dateTimePart = '';
                if ($date || $time) {
                    $dateTimePart = ' ' . trim($date . ' ' . $time);
                }

                $originalName = $item['NAME'] ?? '';
                $newName = 'Участие в мероприятии «' . $originalName . '»' . $dateTimePart;
                $item['NAME'] = mb_substr($newName, 0, 128);
                // $item['PAYMENT_OBJECT'] = 'service';
            }
            unset($item);

            return $data;

        } catch (\Throwable $e) {
            $log('!!! EXCEPTION !!!', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $data;
        }
    }
}