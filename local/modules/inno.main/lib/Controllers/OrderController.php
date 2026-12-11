<?php

namespace Inno\Main\Controllers;

use Bitrix\Currency\CurrencyManager;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\ArgumentTypeException;
use Bitrix\Main\Context;
use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\ActionFilter\ContentType;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Engine\JsonController;
use Bitrix\Main\Engine\JsonPayload;
use Bitrix\Main\Error;
use Bitrix\Main\InvalidOperationException;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\NotImplementedException;
use Bitrix\Main\NotSupportedException;
use Bitrix\Main\ObjectException;
use Bitrix\Main\ObjectNotFoundException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\SystemException;
use Bitrix\Main\Type\DateTime;
use Bitrix\Sale;
use Bitrix\Sale\Delivery;
use CSaleOrderPropsVariant;
use Devinsight\Major\WebClient;
use Devmakis\ProdCalendar\Cache\FileJsonCache;
use Devmakis\ProdCalendar\Calendar;
use Devmakis\ProdCalendar\Clients\Exceptions\ClientException;
use Devmakis\ProdCalendar\Clients\XmlCalendarClient;
use Devmakis\ProdCalendar\Country;
use Inno\Main\Actions\CalcMajorExpressDeliveryBaseWithCowellmediAction;
use Inno\Main\DTO\Order\Form;
use Inno\Main\Entity\AddressTable;
use Inno\Main\Entity\OrderCheckDeliveryQueueTable;
use Inno\Main\Managers\Basket\Basket;
use Inno\Main\Resource\Order\BasketResource;
use CUser;

class OrderController extends JsonController
{
    public function configureActions(): array
    {
        return [
            'addAddressUser' => [
                'prefilters' => [
                    new Authentication(),
                    new ContentType([ContentType::JSON])
                ]
            ],
            'getAddressesUser' => [
                'prefilters' => [
                    new Authentication()
                ]
            ],
            'getInnUser' => [
                'prefilters' => [
                    new Authentication()
                ]
            ],
            'editAddressUser' => [
                'prefilters' => [
                    new Authentication(),
                    new ContentType([ContentType::JSON])
                ]
            ],
            'deleteAddressUser' => [
                'prefilters' => [
                    new Authentication(),
                    new ContentType([ContentType::JSON])
                ]
            ],
            'initOrderForm' => [
                'prefilters' => [
                    new Authentication(),
                ]
            ],
            'initOrderFormDelivery' => [
                'prefilters' => [
                    new Authentication(),
                ]
            ],
            'saveOrder' => [
                'prefilters' => [
                    new Authentication(),
                ]
            ],
            'setUsedAddressesUser' => [
                'prefilters' => [
                    new Authentication(),
                ]
            ]
        ];
    }

    public function setUsedAddressesUserAction(JsonPayload $jsonPayload)
    {
        $data = $jsonPayload->getData();

        $id = $data['id'];
        return $this->setUsedAddress($id);
    }

    private function setUsedAddress($addressId)
    {
        $userId = CurrentUser::get()->getId();
        $resultGetList = AddressTable::getList(['filter' => ['user_id' => $userId]]);
        if ($resultGetList->getSelectedRowsCount() > 0) {
            $addresses = $resultGetList->fetchAll();
            foreach ($addresses as $address) {
                AddressTable::update($address['id'], ['is_used' => false, 'updated_at' => new DateTime()]);
            }
        }

        $resultUpdate = AddressTable::update($addressId, ['is_used' => true, 'updated_at' => new DateTime()]);

        if (!$resultUpdate->isSuccess()) {
            $this->addError(new Error('Не удалось обновить адрес'));
            foreach ($resultUpdate->getErrorMessages() as $errorMessage) {
                $this->addError(new Error($errorMessage));
            }
            return null;
        }
        return [];
    }

    public function addAddressUserAction(JsonPayload $jsonPayload)
    {
        $data = $jsonPayload->getData();

        $fields = $data['address'];
        $fields['user_id'] = CurrentUser::get()->getId();
        $fields['deleted'] = false;
        $fields['created_at'] = new DateTime();
        $fields['updated_at'] = new DateTime();

        // Проверяем на совпадение по ИНН с другими профилями
        $matches = AddressTable::getList([
            'filter' => [
                'company_inn' => $fields['company_inn'],
                '!user_id' => $fields['user_id'],
		'==deleted_at' => null,
            ],
        ])->fetchAll();

        if (!empty($matches) && $fields['person_type'] === 2){
            $this->addError(new Error('Данная компания зарегистрирована на другом аккаунте. Обратитесь к своему менеджеру, что бы восстановить пароль'));
            return [];
        }

        $addResult = AddressTable::add($fields);
        if ($addResult->isSuccess()) {
            $newAddress = AddressTable::getById($addResult->getId())->fetch();

            $this->setUsedAddress($newAddress['id']);

            return $newAddress;
        } else {
            foreach ($addResult->getErrorMessages() as $errorMessage) {
                $this->addError(new Error($errorMessage));
            }
        }
        return [];
    }

    public function getAddressesUserAction()
    {
        $resultGetList = AddressTable::getList(['order' => ['id' => 'desc'], 'filter' => ['user_id' => CurrentUser::get()->getId(), 'deleted' => false]]);
        if ($resultGetList->getSelectedRowsCount() > 0) {
            $addresses = $resultGetList->fetchAll();

            foreach ($addresses as $key => $address) {
                if (!empty($addresses[$key]['person_phone'])){
                    $parserPhone = Parser::getInstance();
                    // Сделал через регулярное выражение т.к. парсер битрикса по сути никак не форматирует номер
                    // или я неправильно им пользовался
                    $phoneNumber = preg_replace('/^(\+7|[78])/', '', $addresses[$key]['person_phone']);
                    $addresses[$key]['person_phone'] = $parserPhone->parse('+7' . $phoneNumber)->format();
                }

                if ($address['is_used'] == '1') {
                    $addresses[$key]['is_used'] = true;
                } else {
                    $addresses[$key]['is_used'] = false;
                }
            }
            return ['addresses' => $addresses];
        } else {
            //$this->addError(new Error('Addresses not found by current User'));
        }
        return [];
    }

    public function getInnUserAction()
    {
        $resultGetList = AddressTable::getList([
            'order' => ['id' => 'desc'],
            'filter' => [
                'user_id' => CurrentUser::get()->getId(),
                'deleted' => false,
                '!company_inn' => false,
                '!company_name' => false,
            ],
            'select' => [
                'company_name', 'company_inn', 'is_used',
            ],
        ]);
        if ($resultGetList->getSelectedRowsCount() > 0) {
            $addresses = $resultGetList->fetchAll();

            $innUnique = [];
            foreach ($addresses as $key => $address) {
                if (in_array($address['company_inn'], $innUnique)) {
                    unset($addresses[$key]);
                } else {
                    $innUnique[] = $address['company_inn'];
                }
            }

            return ['inns' => array_values($addresses)];
        }

        return [];
    }

    public function editAddressUserAction(JsonPayload $jsonPayload)
    {
        $data = $jsonPayload->getData();

        $fields = $data['address'];
        $fields['user_id'] = CurrentUser::get()->getId();
        $primaryKey = $fields['id'];
        unset($fields['id']);
        $fields['updated_at'] = new DateTime();

        // Проверяем на совпадение по ИНН с другими профилями
        $matches = AddressTable::getList([
            'filter' => [
                'company_inn' => $fields['company_inn'],
                '!user_id' => $fields['user_id'],
                '==deleted_at' => null,
            ],
        ])->fetchAll();

        if (!empty($matches) && $fields['person_type'] === 2){
            $this->addError(new Error('Данная компания зарегистрирована на другом аккаунте. Обратитесь к своему менеджеру, что бы восстановить пароль'));
            return [];
        }

        if (AddressTable::getById($primaryKey)->getSelectedRowsCount() > 0) {
            $updateResult = AddressTable::update($primaryKey, $fields);
            if ($updateResult->isSuccess()) {
                $this->setUsedAddress($updateResult->getId());
                return AddressTable::getById($updateResult->getId())->fetch();
            } else {
                foreach ($updateResult->getErrorMessages() as $errorMessage) {
                    $this->addError(new Error($errorMessage));
                }
            }
        } else {
            $this->addError(new Error('Addresses not found by current User'));
        }

        return [];
    }

    public function deleteAddressUserAction(JsonPayload $jsonPayload)
    {
        $data = $jsonPayload->getData();
        $fields = $data['address'];
        $fields['updated_at'] = new DateTime();
        $fields['deleted_at'] = new DateTime();
        $fields['deleted'] = true;
        $primaryKey = $fields['id'];
        unset($fields['id']);

        if (AddressTable::getById($primaryKey)->getSelectedRowsCount() > 0) {
            $updateResult = AddressTable::update($primaryKey, $fields);
            if ($updateResult->isSuccess()) {
                $userId = CurrentUser::get()->getId();
                $resultGetList = AddressTable::getList(['order' => ['id' => 'desc'], 'filter' => ['user_id' => $userId, 'deleted' => false]]);
                if ($resultGetList->getSelectedRowsCount() > 0) {
                    $addresses = $resultGetList->fetchAll();
                    foreach ($addresses as $address) {
                        AddressTable::update($address['id'], ['is_used' => false, 'updated_at' => new DateTime()]);
                    }
                }

                if (!empty($addresses[0])){
                    $this->setUsedAddress($addresses[0]['id']);
                }
                return AddressTable::getById($updateResult->getId())->fetch();
            } else {
                foreach ($updateResult->getErrorMessages() as $errorMessage) {
                    $this->addError(new Error($errorMessage));
                }
            }
        } else {
            //$this->addError(new Error('Addresses not found by current User'));
        }

        return [];
    }

    /**
     *
     * @throws ClientException
     * @throws ObjectPropertyException
     * @throws NotImplementedException
     * @throws ArgumentNullException
     * @throws ArgumentTypeException
     * @throws LoaderException
     * @throws InvalidOperationException
     * @throws ArgumentOutOfRangeException
     * @throws ArgumentException
     * @throws SystemException
     */
    public function initOrderFormAction()
    {
        $app = \Bitrix\Main\Application::getInstance();

        $addressId = $app->getCurrentRoute()->getParameterValue('addressId');

        $orderFormDTO = new Form();

        $orderFormDTO->type = 'manager';
        if (isUserByDistributor(CurrentUser::get()->getId())) {
            $orderFormDTO->type = 'user-distributor';
        } elseif (isDistributor(CurrentUser::get()->getId())) {
            $orderFormDTO->type = 'distributor';
        }

        $addresses = [];
        $resultAddressTableGetList = AddressTable::getList(
            [
                'order' => [
                    'id' => 'desc'
                ],
                'filter' => [
                    'user_id' => CurrentUser::get()->getId(),
                    'deleted' => false
                ]
            ]);
        if ($resultAddressTableGetList->getSelectedRowsCount() > 0) {
            $addresses = $resultAddressTableGetList->fetchAll();
        }

        $orderFormDTO->address = [];
        $orderFormDTO->addressId = 0;

        if (! empty($addressId)) {
            $this->setUsedAddress($addressId);
        }

        $resultAddressTableGetList = AddressTable::getList(
            [
                'filter' => [
                    'user_id' => CurrentUser::get()->getId(),
                    'is_used' => true,
                    'deleted' => false
                ]
            ]);
        if ($resultAddressTableGetList->getSelectedRowsCount() > 0) {
            $addresses = $resultAddressTableGetList->fetchAll();
        }

        if (! is_null($addresses[0])) {
            $orderFormDTO->address = $addresses[0];
            $orderFormDTO->addressId = (int) $addresses[0]['id'];
        }

        //\Rest\Log\Log::uLog($addresses, 'addresses::' . date('Y-m-d'));

        $basketManager = new Basket();
        $basketDTO = $basketManager->getDTOByCurrentUser();
        $orderFormDTO->basket = BasketResource::build($basketDTO);
       
        return $this->calculateCheckoutOptions($orderFormDTO);
    }

    /** Calculate the same options for the legacy API and a Bitrix order in progress. */
    public function calculateCheckoutOptions(Form $orderFormDTO): Form
    {
        $currencySymbolList = CurrencyManager::getSymbolList();
        $orderFormDTO->payments = [];
        $majorExpressDeliveryTime = 0;
        $returnDateDeliverySamoreturn = '';
        $isOnlyCoursesInCart = true; // предполагаем, что все курсы, пока не найдём обратное

        foreach ($orderFormDTO->basket['items'] as $item) {
            if ((int)$item['iblock_id'] !== (int)COURSES_IB) {
                // нашли не-курс — значит, корзина не состоит только из курсов
                $isOnlyCoursesInCart = false;
            }
        }

        $fileCacheCalendar = new FileJsonCache(
            $_SERVER['DOCUMENT_ROOT'] .
            '/local/modules/inno.main/calendar/calendar.xml', 15552000);
        $calendarClient = new XmlCalendarClient(Country::RUSSIA,
            $fileCacheCalendar);
        $calendar = new Calendar($calendarClient);

        // Major Express : begin

        if (! empty($orderFormDTO->address) &&
            $orderFormDTO->basket['totalCount'] > 0) {

            $majorNotShipping = false;

            $calcData = CalcMajorExpressDeliveryBaseWithCowellmediAction::get($orderFormDTO);
            
            $majorExpressPrice = 0;
            if ((float)$calcData['sum'] > 0) {
                $majorNotShipping = true;
                try {
                    if (Loader::includeModule('devinsight.major')) {
                        $tariff = WebClient::getInstance()->calc(
                            ['CITY_NAME' => $orderFormDTO->address['city']], 0, $calcData['quantity'], $calcData['sum']
                        );
                        if (empty($tariff['errorCode']) && is_numeric($tariff['Tariff'] ?? null)) {
                            $majorExpressPrice = (float)$tariff['Tariff'] + (float)($tariff['Insurance'] ?? 0);
                            $majorExpressDeliveryTime = (int)($tariff['DeliveryTime'] ?? 0);
                            $majorNotShipping = false;
                        }
                    }
                } catch (\Exception $exception) {
                    AddMessage2Log($exception->getMessage(), 'inno.delivery.major');
                }
            }

            $currentDateTime = new \DateTime();
            $nowTime = new \DateTimeImmutable();
            $compareTime = new \DateTimeImmutable(
                $_ENV['ORDER_DELIVERY_MAJOREXPRESS_WORKTIME']);

            // Если день рабочий
            try {
                $workerCalendar = $calendar->isNonWorking($currentDateTime);
            } catch (\Exception $e){
                $this->addError(new Error('Ошибка работы производственного календаря!'));
            }

            if (! $workerCalendar) {
                // И время до 14:00
                if ($nowTime < $compareTime) {
                    // То к дате доставки + текущий день
                    $addCountDay = $majorExpressDeliveryTime + 1;
                } else {
                    // То к дате доставки + текущий день + 1 рабочий день
                    $addCountDay = $majorExpressDeliveryTime + 2;
                }
                $currentBitrixDateTime = new DateTime();
                $addCountDayString = '' . $addCountDay . ' days';
                $currentBitrixDateTime->add($addCountDayString);
                $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
                $currentDateTime->setTimestamp($deliveryDateTimestamp);
                // Если день рабочий
                if (! $calendar->isNonWorking($currentDateTime)) {
                    $returnDateDeliveryMajorExpress = 'c ' .
                        FormatDate('j F', $currentBitrixDateTime);
                } else {
                    // Получить ближайший рабочий день от расчитанного
                    $deliveryDateTime = $calendar->nearestWorkingDate(
                        $currentDateTime);
                    $currentBitrixDateTime = DateTime::createFromPhp(
                        $deliveryDateTime);
                    $returnDateDeliveryMajorExpress = 'c ' .
                        FormatDate('j F', $currentBitrixDateTime);
                }
            } else {
                // Не рабочий день
                // Получить ближайший рабочий день от расчитанного
                $deliveryDateTime = $calendar->nearestWorkingDate(
                    $currentDateTime);
                $currentBitrixDateTime = DateTime::createFromPhp(
                    $deliveryDateTime);
                $addCountDay = $majorExpressDeliveryTime + 1;
                $addCountDayString = '' . $addCountDay . ' days';
                $currentBitrixDateTime->add($addCountDayString);
                $returnDateDeliveryMajorExpress = 'c ' .
                    FormatDate('j F', $currentBitrixDateTime);
            }
        } else {
            $majorNotShipping = true;
        }
        // Major Express : end
       
        
        // Нашим курьером : begin
        if (! empty($orderFormDTO->address) &&
            $orderFormDTO->basket['totalCount'] > 0) {
            /*
            $nowTime = new \DateTimeImmutable();
            $compareTime = new \DateTimeImmutable(
                $_ENV['ORDER_DELIVERY_SELFCOURIER_WORKTIME']);
            $currentDateTime = new \DateTime();

            // Если день рабочий
            // И время до 11:00
            if (! $calendar->isNonWorking($currentDateTime) && $nowTime < $compareTime) {
                $returnDateDeliveryHaveCurier = 'Сегодня';
                $returnDateDeliveryHaveCurierDateType = date('Y-m-d');
            } else {
                $currentBitrixDateTime = new DateTime();
                $currentBitrixDateTime->add('1 day');
                $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
                $currentDateTime->setTimestamp($deliveryDateTimestamp);
                // Если день рабочий
                if (! $calendar->isNonWorking($currentDateTime)) {
                    $returnDateDeliveryHaveCurier = 'c ' .
                        FormatDate('j F', $currentBitrixDateTime);
                    $returnDateDeliveryHaveCurierDateType = FormatDate('Y-m-d', $currentBitrixDateTime);
                } else {
                    $deliveryDateTime = $calendar->nearestWorkingDate(
                        $currentDateTime);
                    $currentBitrixDateTime = DateTime::createFromPhp(
                        $deliveryDateTime);
                    $returnDateDeliveryHaveCurier = 'c ' .
                        FormatDate('j F', $currentBitrixDateTime);
                    $returnDateDeliveryHaveCurierDateType = FormatDate('Y-m-d', $currentBitrixDateTime);
                }
            }
            */
            $nowTime = new DateTime();
            $nowTime->add('90 minutes'); // Чтобы было время собрать заказ

            $endTime = new DateTime();
            $endTime->add(
                $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ALLDAY'] . ' days');

            $array = [];

            $i = 0;
            while ($nowTime < $endTime) {
                $startWorkTime = new DateTime();
                $startWorkTime->setTime(
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_STARTWORK_HOUR'],
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_STARTWORK_MINUTE']);
                $endWorkTime = new DateTime();
                $endWorkTime->setTime(
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ENDWORK_HOUR'],
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ENDWORK_MINUTE']);

                $newItem = [
                    'displayDate' => $nowTime->format('d.m'),
                    'date' => $nowTime->format('d.m.Y'),
                    'enabled' => true,
                ];


                while ($startWorkTime < $endWorkTime) {
                    $startWorkTime->add(
                        $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_INTERVAL_STEP'] .
                        ' hour');
                    $firstTime = clone $startWorkTime;
                    $firstTimeFormat = $firstTime->format('H:i');
                    $startWorkTime->add(
                        $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_INTERVAL_BETWEEN'] .
                        ' hours');
                    $secondTime = clone $startWorkTime;
                    $secondTimeFormat = $secondTime->format('H:i');

                    $newItem['time'][] = $firstTimeFormat . ' - ' .
                        $secondTimeFormat;
                    $startWorkTime = $firstTime;
                }
            /*
                if ($orderFormDTO->basket['total']['discount'] > 10000 && $orderFormDTO->address['city'] == 'Москва' && $i > 0) {
                    //\Rest\Log\Log::uLog($orderFormDTO, 'order::' . date('Y-m-d'));
                    $newItem['cost'] = 0;
                    $newItem['totalWithDelivery'] = $orderFormDTO->basket['total']['discount'];
                }

                if ($orderFormDTO->basket['total']['discount'] > 10000 && $orderFormDTO->address['city'] == 'Москва' && $i == 0) {
                    $newItem['cost'] = (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_PRICE'];
                    $newItem['totalWithDelivery'] = $orderFormDTO->basket['total']['discount'] + (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_PRICE'];
                }
            */
                $array[] = $newItem;
                $nowTime->add('1 day');
                $i++;
            }

            foreach ($array as $keyDay => $day) {
                $dayDateTime = new \DateTime($day['date']);
                // Если день не рабочий, то деактивируем день
                if ($calendar->isNonWorking($dayDateTime)) {
                    $day['enabled'] = false;
                    $array[$keyDay] = $day;
                }
            }

            // Проверяем условие про конец рабочего дня
            $endWorkTimeArr = explode(':', $_ENV['ORDER_DELIVERY_DOSTAVISTA_WORKTIME']);
            if ((new DateTime()) > (new DateTime())->setTime($endWorkTimeArr[0], $endWorkTimeArr[1])){
                $array[0]['enabled'] = false;
            }

            // проверим текущий день
            $firstDay = $array[0];
            $nowTime = new \DateTimeImmutable();
            $nowTime = $nowTime->modify('+90 minutes');
            foreach ($firstDay['time'] as $keyPartTime => $partTime) {
                $timeStartEnd = explode(' - ', $partTime);
                $timeEndDateTime = new \DateTimeImmutable($timeStartEnd[0]);
                if ($nowTime > $timeEndDateTime) {
                    unset($firstDay['time'][$keyPartTime]);
                }
            }

            if (count($firstDay['time']) > 0) {
                $firstDay['time'] = array_values($firstDay['time']);
            } else {
                $firstDay['enabled'] = false;
            }

            $array[0] = $firstDay;
            $ourCuriersDates = $array;
            $returnDateDeliveryHaveCurierDateType = null;
            foreach ($ourCuriersDates as $day) {
                if ($day['enabled'] && !empty($day['time'])) {
                    $returnDateDeliveryHaveCurierDateType = \DateTimeImmutable::createFromFormat('!d.m.Y', $day['date'])->format('Y-m-d');
                    break;
                }
            }
            $array = [];
        }
        // Нашим курьером : end

        // Dostavista : begin
        if (! empty($orderFormDTO->address) && $orderFormDTO->basket['totalCount'] > 0) {
            $nowTime = new \DateTimeImmutable();
            $compareTime = new \DateTimeImmutable(
                $_ENV['ORDER_DELIVERY_DOSTAVISTA_WORKTIME']);
            $currentDateTime = new \DateTime();

            // Если день рабочий
            if (! $calendar->isNonWorking($currentDateTime)) {
                // И время до 17:00
                if ($nowTime < $compareTime) {
                    $returnDateDeliveryDostavista = 'Сегодня (как можно скорее)';
                    $deliveryDateDostavista = date('d-m-Y');
                } else {
                    $currentBitrixDateTime = new DateTime();
                    $currentBitrixDateTime->add('1 day');
                    $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
                    $currentDateTime->setTimestamp($deliveryDateTimestamp);
                    // Если день рабочий
                    if (! $calendar->isNonWorking($currentDateTime)) {
                        $returnDateDeliveryDostavista = 'c ' .
                            FormatDate('j F', $currentBitrixDateTime) . ' (как можно скорее)';
                        $deliveryDateDostavista = date('d-m-Y', $currentBitrixDateTime->getTimestamp());
                    } else {
                        $deliveryDateTime = $calendar->nearestWorkingDate(
                            $currentDateTime);
                        $currentBitrixDateTime = DateTime::createFromPhp(
                            $deliveryDateTime);
                        $returnDateDeliveryDostavista = 'c ' .
                            FormatDate('j F', $currentBitrixDateTime) . ' (как можно скорее)';
                        $deliveryDateDostavista = date('d-m-Y', $currentBitrixDateTime->getTimestamp());
                    }
                }
            }
            else {
                // Не рабочий день
                // Получить ближайший рабочий день от расчитанного
                $deliveryDateTime = $calendar->nearestWorkingDate($currentDateTime);
                $currentBitrixDateTime = DateTime::createFromPhp($deliveryDateTime);
                $returnDateDeliveryDostavista = 'c ' .
                    FormatDate('j F', $currentBitrixDateTime) . ' (как можно скорее)';
                $deliveryDateDostavista = date('d-m-Y', $currentBitrixDateTime->getTimestamp());
            }
        }
        // Dostavista : end

        // Dostavista Запланировать: begin
        if (! empty($orderFormDTO->address) && $orderFormDTO->basket['totalCount'] > 0) {
            $nowTime = new DateTime();
            $nowTime->add('90 minutes'); // Чтобы было время собрать заказ

            $endTime = new DateTime();
            $endTime->add(
                $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ALLDAY'] . ' days');

            $array = [];

            $i = 0;
            while ($nowTime < $endTime) {
                $startWorkTime = new DateTime();
                $startWorkTime->setTime(
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_STARTWORK_HOUR'],
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_STARTWORK_MINUTE']);
                $endWorkTime = new DateTime();
                $endWorkTime->setTime(
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ENDWORK_HOUR'],
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ENDWORK_MINUTE']);

                $newItem = [
                    'displayDate' => $nowTime->format('d.m'),
                    'date' => $nowTime->format('d.m.Y'),
                    'enabled' => true,
                ];


                while ($startWorkTime < $endWorkTime) {
                    $startWorkTime->add(
                        $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_INTERVAL_STEP'] .
                        ' hour');
                    $firstTime = clone $startWorkTime;
                    $firstTimeFormat = $firstTime->format('H:i');
                    $startWorkTime->add(
                        $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_INTERVAL_BETWEEN'] .
                        ' hours');
                    $secondTime = clone $startWorkTime;
                    $secondTimeFormat = $secondTime->format('H:i');

                    $newItem['time'][] = $firstTimeFormat . ' - ' .
                        $secondTimeFormat;
                    $startWorkTime = $firstTime;
                }

                if ($orderFormDTO->basket['total']['discount'] > 10000 && $orderFormDTO->address['city'] == 'Москва' && $i > 0) {
                    //\Rest\Log\Log::uLog($orderFormDTO, 'order::' . date('Y-m-d'));
                    $newItem['cost'] = 0;
                    $newItem['totalWithDelivery'] = $orderFormDTO->basket['total']['discount'];
                }

                if ($orderFormDTO->basket['total']['discount'] > 10000 && $orderFormDTO->address['city'] == 'Москва' && $i == 0) {
                    $newItem['cost'] = (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_PRICE'];
                    $newItem['totalWithDelivery'] = $orderFormDTO->basket['total']['discount'] + (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_PRICE'];
                }

                $array[] = $newItem;
                $nowTime->add('1 day');
                $i++;
            }

            foreach ($array as $keyDay => $day) {
                $dayDateTime = new \DateTime($day['date']);
                // Если день не рабочий, то деактивируем день
                if ($calendar->isNonWorking($dayDateTime)) {
                    $day['enabled'] = false;
                    $array[$keyDay] = $day;
                }
            }

            // Проверяем условие про конец рабочего дня
            $endWorkTimeArr = explode(':', $_ENV['ORDER_DELIVERY_DOSTAVISTA_WORKTIME']);
            if ((new DateTime()) > (new DateTime())->setTime($endWorkTimeArr[0], $endWorkTimeArr[1])){
                $array[0]['enabled'] = false;
            }

            // проверим текущий день
            $firstDay = $array[0];
            $nowTime = new \DateTimeImmutable();
            $nowTime = $nowTime->modify('+90 minutes');
            foreach ($firstDay['time'] as $keyPartTime => $partTime) {
                $timeStartEnd = explode(' - ', $partTime);
                $timeEndDateTime = new \DateTimeImmutable($timeStartEnd[0]);
                if ($nowTime > $timeEndDateTime) {
                    unset($firstDay['time'][$keyPartTime]);
                }
            }

            if (count($firstDay['time']) > 0) {
                $firstDay['time'] = array_values($firstDay['time']);
            } else {
                $firstDay['enabled'] = false;
            }

            $array[0] = $firstDay;
        }

        // Dostavista Запланировать: end

        // Самовывоз: begin
        if ($orderFormDTO->basket['totalCount'] > 0) {
            $nowTime = new \DateTimeImmutable();
            $compareTime = new \DateTimeImmutable(
                $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_WORKTIME']);
            $currentDateTime = new \DateTime();

            // Если день рабочий
            if (! $calendar->isNonWorking($currentDateTime)) {
                // И время до 17:30
                if ($nowTime < $compareTime) {
                    $returnDateDeliverySamoreturn = 'Сегодня и позже';
                } else {
                    $currentBitrixDateTime = new DateTime();
                    $currentBitrixDateTime->add('1 day');
                    $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
                    $currentDateTime->setTimestamp($deliveryDateTimestamp);
                    // Если день рабочий
                    if (! $calendar->isNonWorking($currentDateTime)) {
                        $returnDateDeliverySamoreturn = 'c ' .
                            FormatDate('j F', $currentBitrixDateTime);
                    } else {
                        $deliveryDateTime = $calendar->nearestWorkingDate(
                            $currentDateTime);
                        $currentBitrixDateTime = DateTime::createFromPhp(
                            $deliveryDateTime);
                        $returnDateDeliverySamoreturn = 'c ' .
                            FormatDate('j F', $currentBitrixDateTime);
                    }
                }
            }
        }
        // Самовывоз: end

        // Бесплатно: begin
        if (! empty($orderFormDTO->address) && $orderFormDTO->basket['totalCount'] > 0) {
            $currentBitrixDateTime = new DateTime();
            $currentBitrixDateTime->add('1 day');
            $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
            $currentDateTime->setTimestamp($deliveryDateTimestamp);
            // Если день рабочий
            if (! $calendar->isNonWorking($currentDateTime)) {
                $returnDateDeliveryFreeshipping = 'Завтра';
                $returnDateDeliveryFreeshippingTypeDate = FormatDate('Y-m-d', $currentBitrixDateTime);
            } else {
                $deliveryDateTime = $calendar->nearestWorkingDate(
                    $currentDateTime);
                $currentBitrixDateTime = DateTime::createFromPhp(
                    $deliveryDateTime);
                $returnDateDeliveryFreeshipping = 'c ' .
                    FormatDate('j F', $currentBitrixDateTime);
                $returnDateDeliveryFreeshippingTypeDate = FormatDate('Y-m-d', $currentBitrixDateTime);
            }
        }
        // Бесплатно: end

        if ($orderFormDTO->type == 'manager') {
            $orderFormDTO->delivery = [
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'],
                    'name' => 'По согласованию',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_PRICE'],
                    'currency' => $currencySymbolList['RUB'],
                    'period' => ''
                ],
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID'],
                    'name' => 'Самовывоз',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_PRICE'],
                    'currency' => $currencySymbolList['RUB'],
                    'period' => $returnDateDeliverySamoreturn,
                    'additional_info' => [
                        'title' => 'Из офиса «Инно Имплант PУ»',
                        'address' => 'Москва, ул. Большая Семеновская, 40с13',
                        'worktime' => 'пн-пт: с 09:00 - 18:00',
                        'info' => 'Проезд: м. Электрозаводская, бц «Агат», вход со стороны Золотой улицы'
                    ]
                ]
            ];

            if (($orderFormDTO->address['city'] ?? '') === 'Москва') {
                $orderFormDTO->delivery = array_merge($orderFormDTO->delivery,
                    [
                        [
                            'type' => (int) $_ENV['ORDER_DELIVERY_DOSTAVISTA_ID'],
                            'name' => 'Достависта',
                            //'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista_autumn.svg',
                            //'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista.svg',
                            'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista_new_year.png',
                            'cost' => $orderFormDTO->basket['total']['discount'] > 10000 ? 0 : (int) $_ENV['ORDER_DELIVERY_DOSTAVISTA_PRICE'],
                            'currency' => $currencySymbolList['RUB'],
                            'period' => $returnDateDeliveryDostavista,
                            'delivery_date' => $deliveryDateDostavista,
                        ]
                    ]);

                $orderFormDTO->delivery[] = [
                    'type' => (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ID'],
                    'name' => 'Запланировать Достависта',
                    //'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista_autumn.svg',
                    //'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista.svg',
                    'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista_new_year.png',
                    'cost' => $orderFormDTO->basket['total']['discount'] > 10000 ? 0 : (int) $_ENV['ORDER_DELIVERY_DOSTAVISTA_PRICE'],
                    'currency' => $currencySymbolList['RUB'],
                    'period' => '',
                    'additional_info' => $array
                ];

                $isUseFreeSheeping = false;
                if ($orderFormDTO->basket['total']['percent'] > 0 &&
                    $orderFormDTO->basket['total']['discount'] > 10000 &&
                    $calcData['sum_cowellmedi'] > 10000
                ) {
                    $isUseFreeSheeping = true;
                    $orderFormDTO->delivery = array_merge(
                        $orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_ID'],
                                'name' => 'Бесплатно',
                                'cost' => (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_PRICE'],
                                'currency' => $currencySymbolList['RUB'],
                                'period' => $returnDateDeliveryFreeshipping
                            ]
                        ]);
                } elseif ($orderFormDTO->basket['total']['percent'] == 0 &&
                    $orderFormDTO->basket['total']['base'] > 10000 &&
                    $calcData['sum_cowellmedi'] > 10000) {
                    $isUseFreeSheeping = true;
                    $orderFormDTO->delivery = array_merge(
                        $orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_ID'],
                                'name' => 'Бесплатно',
                                'cost' => (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_PRICE'],
                                'currency' => $currencySymbolList['RUB'],
                                'period' => $returnDateDeliveryFreeshipping
                            ]
                        ]);
                }

                if (($returnDateDeliveryFreeshippingTypeDate === $returnDateDeliveryHaveCurierDateType && !$isUseFreeSheeping) ||
                    $returnDateDeliveryFreeshippingTypeDate !== $returnDateDeliveryHaveCurierDateType
                ){
                    $orderFormDTO->delivery = array_merge($orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_SELFCOURIER_ID'],
                                'name' => 'Нашим курьером',
                                'logo' => '/local/templates/inno-2025/images/icons/delivery/courier.svg',
                                'cost' => $orderFormDTO->basket['total']['discount'] > 10000 ? 0 : (int) $_ENV['ORDER_DELIVERY_SELFCOURIER_PRICE'],
                                'currency' => $currencySymbolList['RUB'],
                                //'period' => $returnDateDeliveryHaveCurier,
                                'period' => '',
                                'additional_info' => $ourCuriersDates
                            ]
                        ]);
                }
            }
            elseif (in_array($orderFormDTO->address['region'] ?? '', ['Московская область', 'Центральный федеральный округ;Московская область'], true)) {

                if (! $majorNotShipping) {
                    $orderFormDTO->delivery = array_merge(
                        $orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                                'name' => 'Major Express',
                                'logo' => '/local/templates/inno-2025/images/icons/delivery/major.svg',
                                'cost' => $majorExpressPrice,
                                'currency' => $currencySymbolList['RUB'],
                                'period' => $returnDateDeliveryMajorExpress
                            ]
                        ]);
                }
            }
            elseif (!empty($orderFormDTO->address)) {
                if (! $majorNotShipping) {
                    //\Rest\Log\Log::uLog([$majorExpressPrice, $orderFormDTO], 'major3::' . date('Y-m-d'));
                    $orderFormDTO->delivery = array_merge(
                        $orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                                'name' => 'Major Express',
                                'logo' => '/local/templates/inno-2025/images/icons/delivery/major.svg',
                                'cost' => $majorExpressPrice,
                                'currency' => $currencySymbolList['RUB'],
                                'period' => $returnDateDeliveryMajorExpress
                            ]
                        ]);
                }
            }

            $orderFormDTO->payments[] = [
                'type' => 'ukassa',
                'name' => 'ЮKassa',
                'logo' => '/upload/ukassa.png',
                'personType' => '',
                'availableDelivery' => [
                    (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_ID'],
                    (int) $_ENV['ORDER_DELIVERY_SELFCOURIER_ID'],
                    (int) $_ENV['ORDER_DELIVERY_DOSTAVISTA_ID'],
                    (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ID'],
                    (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                    (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID'],
                    (int) $_ENV['ORDER_DELIVERY_EMAIL_ID']
                ]
            ];

            $orderFormDTO->payments[] = [
                'type' => 'cash',
                'name' => 'Наличными</br> <span class="subtext-one" style="display: none; font-size: 10px;">физ. лицо</span><span class="subtext-two" style="display: none; font-size: 10px;">(при получении)</span>',
                'logo' => '/local/templates/inno-2025/images/icons/payment/cash.svg',
                'personType' => 1,
                'availableDelivery' => [
                    (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_ID'],
                    (int) $_ENV['ORDER_DELIVERY_SELFCOURIER_ID'],
                    (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID']
                ]
            ];
            /*
            $orderFormDTO->payments[] = [
                'type' => 'card',
                'name' => 'Картой</br> <span class="subtext-one" style="display: none; font-size: 10px;">физ. лицо</span><span class="subtext-two" style="display: none; font-size: 10px;">(при получении)</span>',
                'logo' => '/local/templates/inno-2022/images/icons/payment/card.svg',
                'personType' => 1,
                'availableDelivery' => [
                    (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_ID'],
                    (int) $_ENV['ORDER_DELIVERY_SELFCOURIER_ID'],
                    (int) $_ENV['ORDER_DELIVERY_DOSTAVISTA_ID'],
                    (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ID'],
                    (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                    (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID']
                ]
            ];

            $orderFormDTO->payments[] = [
                'type' => 'sbp',
                'name' => 'СБП</br> <span class="subtext-one" style="display: none; font-size: 10px;">физ. лицо</span>',
                'logo' => '/local/templates/inno-2022/images/icons/payment/sbp.svg',
                'personType' => 1,
                'availableDelivery' => [
                    (int)$_ENV['ORDER_DELIVERY_DOSTAVISTA_ID'],
                    (int)$_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ID'],
                    (int)$_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                    (int)$_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID']
                ]
            ];
            */
            $orderFormDTO->payments[] = [
                'type' => 'invoice',
                'name' => 'Счет</br> <span class="subtext-one" style="display: none; font-size: 10px;">физ. лицо</span>',
                'logo' => '/local/templates/inno-2025/images/icons/payment/bill.svg',
                'personType' => 2,
                'availableDelivery' => [
                    (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_ID'],
                    (int) $_ENV['ORDER_DELIVERY_SELFCOURIER_ID'],
                    (int) $_ENV['ORDER_DELIVERY_DOSTAVISTA_ID'],
                    (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ID'],
                    (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                    (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID'],
                    (int) $_ENV['ORDER_DELIVERY_EMAIL_ID']
                ]
            ];

        }

        if ($orderFormDTO->type == 'distributor') {
            $orderFormDTO->delivery = [
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'],
                    'name' => 'По согласованию',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_PRICE'],
                    'period' => ''
                ],
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID'],
                    'name' => 'Самовывоз',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_PRICE'],
                    'currency' => $currencySymbolList['RUB'],
                    'period' => $returnDateDeliverySamoreturn,
                    'additional_info' => [
                        'title' => 'Из офиса «Инно Имплант PУ»',
                        'address' => 'Москва, ул. Большая Семеновская, 40с13',
                        'worktime' => 'пн-пт: с 09:00 - 18:00',
                        'info' => 'Проезд: м. Электрозаводская, бц «Агат», вход со стороны Золотой улицы'
                    ]
                ]
            ];

            if (! $majorNotShipping) {
                $orderFormDTO->delivery = array_merge($orderFormDTO->delivery,
                    [
                        [
                            'type' => (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                            'name' => 'Major Express',
                            'logo' => '/local/templates/inno-2025/images/icons/delivery/major.svg',
                            'cost' => $majorExpressPrice,
                            'currency' => $currencySymbolList['RUB'],
                            'period' => $returnDateDeliveryMajorExpress
                        ]
                    ]);
            }

            $orderFormDTO->payments = [];

            $orderFormDTO->payments[] = [
                'type' => 'ukassa',
                'name' => 'ЮKassa',
                'logo' => '/upload/ukassa.png',
                //'personType' => '',
                'availableDelivery' => [
                    (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                    (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'],
                    (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID']
                ]
            ];

            $orderFormDTO->payments[] = [
                'type' => 'invoice',
                'name' => 'Счет',
                'logo' => '/local/templates/inno-2025/images/icons/payment/bill.svg',
                'availableDelivery' => [
                    (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                    (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'],
                    (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID']
                ]
            ];

        }

        if ($orderFormDTO->type == 'user-distributor') {
            $orderFormDTO->delivery = [
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'],
                    'name' => 'По согласованию',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_PRICE'],
                    'period' => ''
                ]
            ];
            $orderFormDTO->payments = [];
        }

        // Если в корзине лежат ТОЛЬКО курсы выводим тольок доставку на почту
        if ($isOnlyCoursesInCart) {
            $orderFormDTO->delivery = [
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_EMAIL_ID'],
                    'name' => 'На электронную почту',
                    'cost' => 0,
                    // 'currency' => $currencySymbolList['RUB'],
                    'period' => '',
                    // 'additional_info' => [
                    //     'title' => 'Из офиса «Инно Имплант PУ»',
                    //     'address' => 'Москва, ул. Большая Семеновская, 40с13',
                    //     'worktime' => 'пн-пт: с 09:00 - 18:00',
                    //     'info' => 'Информация о приобретённом курсе будет отправлена на ваш Email'
                    // ]
                ]
            ];
        }

        //Если у нас в корзине есть набор (в 1С у него товары с разным НДС)
        //Запрещаем оплату по сбп и картой при наличии
        $existSpecialProduct=false;
        foreach ($orderFormDTO->basket['items']as $item) {
            if($item['product_id']==172613){ // Набор макси https://inno-implant.ru/catalog/tsifrovye-resheniya-inno-guide/navigatsionnye-nabory/nabor-frez-maxi/
                $existSpecialProduct=true;
            }
        }
        if($existSpecialProduct){
            foreach ($orderFormDTO->payments as $key=>$payment) {
                if($payment['type']=='sbp' || $payment['type']=='card'){
                    unset($orderFormDTO->payments[$key]);
                }
            }
            $orderFormDTO->payments=array_values($orderFormDTO->payments);
        }

        reset($orderFormDTO->payments);

        foreach ($orderFormDTO->delivery as $key => $delivery) {
            $totalBasket = $orderFormDTO->basket['total'];
            $totalBasket['base'] += (float) $delivery['cost'];
            $totalBasket['discount'] += (float) $delivery['cost'];
            $orderFormDTO->delivery[$key]['totalBasket'] = $totalBasket;
        }

        return $orderFormDTO;
    }


    /**
     *
     * @throws ClientException
     * @throws ObjectPropertyException
     * @throws NotImplementedException
     * @throws ArgumentNullException
     * @throws ArgumentTypeException
     * @throws LoaderException
     * @throws InvalidOperationException
     * @throws ArgumentOutOfRangeException
     * @throws ArgumentException
     * @throws SystemException
     */
    public function initOrderFormDeliveryAction()
    {

        $app                = \Bitrix\Main\Application::getInstance();
        $currencySymbolList = CurrencyManager::getSymbolList();

        $addressId          = $app->getCurrentRoute()->getParameterValue('addressId');
        $PRODUCT_ID         = $app->getCurrentRoute()->getParameterValue('id');

        $basketStorage      = \Bitrix\Sale\Basket\Storage::getInstance(\Bitrix\Sale\Fuser::getId(), \Bitrix\Main\Context::getCurrent()->getSite());

        $basket             = $basketStorage->getOrderableBasket();
        $basketItems        = $basket->getBasketItems(); // массив объектов Sale\BasketItem
        $deleted            = [];

        foreach ($basketItems as $basketItem) {
            $deleted[] = [
                'ID'        => $basketItem->getProductId(),
                'QUANTITY'  => $basketItem->getQuantity(),
            ];

            \Bitrix\Sale\Internals\BasketTable::delete($basketItem->getId());
        }

        if($PRODUCT_ID){
            $item = $basket->createItem('catalog', $PRODUCT_ID);
            $item->setFields(
                array(
                    'QUANTITY' => 1,
                    'CURRENCY' => CurrencyManager::getBaseCurrency(),
                    'LID' => SITE_ID,
                    'PRODUCT_PROVIDER_CLASS'=>'\CCatalogProductProvider',
                )
            );
        }

        $basket->save();

        $orderFormDTO       = new Form();

        $orderFormDTO->type = 'manager';
        if (isUserByDistributor(CurrentUser::get()->getId())) {
            $orderFormDTO->type = 'user-distributor';
        } elseif (isDistributor(CurrentUser::get()->getId())) {
            $orderFormDTO->type = 'distributor';
        }

        $addresses = [];
        $resultAddressTableGetList = AddressTable::getList(
            [
                'order' => [
                    'id' => 'desc'
                ],
                'filter' => [
                    'user_id' => CurrentUser::get()->getId(),
                    'deleted' => false
                ]
            ]);
        if ($resultAddressTableGetList->getSelectedRowsCount() > 0) {
            $addresses = $resultAddressTableGetList->fetchAll();
        }

        $orderFormDTO->address = [];
        $orderFormDTO->addressId = 0;

        if (! empty($addressId)) {
            $this->setUsedAddress($addressId);
        }

        $resultAddressTableGetList = AddressTable::getList(
            [
                'filter' => [
                    'user_id' => CurrentUser::get()->getId(),
                    'is_used' => true,
                    'deleted' => false
                ]
            ]);
        if ($resultAddressTableGetList->getSelectedRowsCount() > 0) {
            $addresses = $resultAddressTableGetList->fetchAll();
        }

        if (! is_null($addresses[0])) {
            $orderFormDTO->address = $addresses[0];
            $orderFormDTO->addressId = (int) $addresses[0]['id'];
        }

        $basketManager = new Basket();
        $basketDTO = $basketManager->getDTOByCurrentUser();
        $orderFormDTO->basket = BasketResource::build($basketDTO);

        $fileCacheCalendar = new FileJsonCache(
            $_SERVER['DOCUMENT_ROOT'] .
            '/local/modules/inno.main/calendar/calendar.xml', 15552000);
        $calendarClient = new XmlCalendarClient(Country::RUSSIA,
            $fileCacheCalendar);
        $calendar = new Calendar($calendarClient);

        // Major Express : begin

        if (! empty($orderFormDTO->address) &&
            $orderFormDTO->basket['totalCount'] > 0) {

            $majorNotShipping = false;

            $calcData = CalcMajorExpressDeliveryBaseWithCowellmediAction::get($orderFormDTO);

            if ($calcData['sum'] !== 0){
                Loader::includeModule('devinsight.major');
                $majorExpressAPIClient = WebClient::getInstance();
                $calcResultMajorExpress = $majorExpressAPIClient->calc(
                    [
                        'CITY_NAME' => $orderFormDTO->address['city']
                    ], 0, $calcData['quantity'],
                    $calcData['sum']);

                if(isset($calcResultMajorExpress['errorCode']) &&  $calcResultMajorExpress['errorCode'] =='notDeliveryCity'){
                    $majorExpressPrice = 0;
                    $majorNotShipping = true;
                }
                $majorExpressPrice = $calcResultMajorExpress['Tariff'] +
                $calcResultMajorExpress['Insurance'];
                $majorExpressDeliveryTime = $calcResultMajorExpress['DeliveryTime'];
            } else {
                $majorExpressPrice = 0;
            }


            $currentDateTime = new \DateTime();
            $nowTime = new \DateTimeImmutable();
            $compareTime = new \DateTimeImmutable(
                $_ENV['ORDER_DELIVERY_MAJOREXPRESS_WORKTIME']);

            // Если день рабочий
            try {
                $workerCalendar = $calendar->isNonWorking($currentDateTime);
            } catch (\Exception $e){
                $this->addError(new Error('Ошибка работы производственного календаря!'));
            }

            if (! $workerCalendar) {
                // И время до 14:00
                if ($nowTime < $compareTime) {
                    // То к дате доставки + текущий день
                    $addCountDay = $majorExpressDeliveryTime + 1;
                } else {
                    // То к дате доставки + текущий день + 1 рабочий день
                    $addCountDay = $majorExpressDeliveryTime + 2;
                }
                $currentBitrixDateTime = new DateTime();
                $addCountDayString = '' . $addCountDay . ' days';
                $currentBitrixDateTime->add($addCountDayString);
                $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
                $currentDateTime->setTimestamp($deliveryDateTimestamp);
                // Если день рабочий
                if (! $calendar->isNonWorking($currentDateTime)) {
                    $returnDateDeliveryMajorExpress = 'c ' .
                        FormatDate('j F', $currentBitrixDateTime);
                } else {
                    // Получить ближайший рабочий день от расчитанного
                    $deliveryDateTime = $calendar->nearestWorkingDate(
                        $currentDateTime);
                    $currentBitrixDateTime = DateTime::createFromPhp(
                        $deliveryDateTime);
                    $returnDateDeliveryMajorExpress = 'c ' .
                        FormatDate('j F', $currentBitrixDateTime);
                }
            } else {
                // Не рабочий день
                // Получить ближайший рабочий день от расчитанного
                $deliveryDateTime = $calendar->nearestWorkingDate(
                    $currentDateTime);
                $currentBitrixDateTime = DateTime::createFromPhp(
                    $deliveryDateTime);
                $addCountDay = $majorExpressDeliveryTime + 1;
                $addCountDayString = '' . $addCountDay . ' days';
                $currentBitrixDateTime->add($addCountDayString);
                $returnDateDeliveryMajorExpress = 'c ' .
                    FormatDate('j F', $currentBitrixDateTime);
            }
        } else {
            $majorNotShipping = true;
        }

        // Major Express : end


        // Нашим курьером : begin
        if (! empty($orderFormDTO->address) && $orderFormDTO->basket['totalCount'] > 0) {
            $nowTime = new \DateTimeImmutable();
            $compareTime = new \DateTimeImmutable(
                $_ENV['ORDER_DELIVERY_SELFCOURIER_WORKTIME']);
            $currentDateTime = new \DateTime();

            // Если день рабочий
            // И время до 11:00
            if (! $calendar->isNonWorking($currentDateTime) && $nowTime < $compareTime) {
                $returnDateDeliveryHaveCurier = 'Сегодня';
                $returnDateDeliveryHaveCurierDateType = date('Y-m-d');
            } else {
                $currentBitrixDateTime = new DateTime();
                $currentBitrixDateTime->add('1 day');
                $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
                $currentDateTime->setTimestamp($deliveryDateTimestamp);
                // Если день рабочий
                if (! $calendar->isNonWorking($currentDateTime)) {
                    $returnDateDeliveryHaveCurier = 'c ' .
                        FormatDate('j F', $currentBitrixDateTime);
                    $returnDateDeliveryHaveCurierDateType = FormatDate('Y-m-d', $currentBitrixDateTime);
                } else {
                    $deliveryDateTime = $calendar->nearestWorkingDate(
                        $currentDateTime);
                    $currentBitrixDateTime = DateTime::createFromPhp(
                        $deliveryDateTime);
                    $returnDateDeliveryHaveCurier = 'c ' .
                        FormatDate('j F', $currentBitrixDateTime);
                    $returnDateDeliveryHaveCurierDateType = FormatDate('Y-m-d', $currentBitrixDateTime);
                }
            }
        }
        // Нашим курьером : end

        // Dostavista : begin
        if (! empty($orderFormDTO->address) && $orderFormDTO->basket['totalCount'] > 0) {
            $nowTime = new \DateTimeImmutable();
            $compareTime = new \DateTimeImmutable(
                $_ENV['ORDER_DELIVERY_DOSTAVISTA_WORKTIME']);
            $currentDateTime = new \DateTime();

            // Если день рабочий
            if (! $calendar->isNonWorking($currentDateTime)) {
                // И время до 17:00
                if ($nowTime < $compareTime) {
                    $returnDateDeliveryDostavista = 'Сегодня (как можно скорее)';
                    $deliveryDateDostavista = date('d-m-Y');
                } else {
                    $currentBitrixDateTime = new DateTime();
                    $currentBitrixDateTime->add('1 day');
                    $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
                    $currentDateTime->setTimestamp($deliveryDateTimestamp);
                    // Если день рабочий
                    if (! $calendar->isNonWorking($currentDateTime)) {
                        $returnDateDeliveryDostavista = 'c ' .
                            FormatDate('j F', $currentBitrixDateTime) . ' (как можно скорее)';
                        $deliveryDateDostavista = date('d-m-Y', $currentBitrixDateTime->getTimestamp());
                    } else {
                        $deliveryDateTime = $calendar->nearestWorkingDate(
                            $currentDateTime);
                        $currentBitrixDateTime = DateTime::createFromPhp(
                            $deliveryDateTime);
                        $returnDateDeliveryDostavista = 'c ' .
                            FormatDate('j F', $currentBitrixDateTime) . ' (как можно скорее)';
                        $deliveryDateDostavista = date('d-m-Y', $currentBitrixDateTime->getTimestamp());
                    }
                }
            }
            else {
                // Не рабочий день
                // Получить ближайший рабочий день от расчитанного
                $deliveryDateTime = $calendar->nearestWorkingDate($currentDateTime);
                $currentBitrixDateTime = DateTime::createFromPhp($deliveryDateTime);
                $returnDateDeliveryDostavista = 'c ' .
                    FormatDate('j F', $currentBitrixDateTime) . ' (как можно скорее)';
                $deliveryDateDostavista = date('d-m-Y', $currentBitrixDateTime->getTimestamp());
            }
        }
        // Dostavista : end

        // Dostavista Запланировать: begin
        if (! empty($orderFormDTO->address) && $orderFormDTO->basket['totalCount'] > 0) {
            $nowTime = new DateTime();
            $nowTime->add('90 minutes'); // Чтобы было время собрать заказ

            $endTime = new DateTime();
            $endTime->add(
                $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ALLDAY'] . ' days');

            $array = [];

            $i = 0;
            while ($nowTime < $endTime) {
                $startWorkTime = new DateTime();
                $startWorkTime->setTime(
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_STARTWORK_HOUR'],
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_STARTWORK_MINUTE']);
                $endWorkTime = new DateTime();
                $endWorkTime->setTime(
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ENDWORK_HOUR'],
                    $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ENDWORK_MINUTE']);

                $newItem = [
                    'displayDate' => $nowTime->format('d.m'),
                    'date' => $nowTime->format('d.m.Y'),
                    'enabled' => true,
                ];


                while ($startWorkTime < $endWorkTime) {
                    $startWorkTime->add(
                        $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_INTERVAL_STEP'] .
                        ' hour');
                    $firstTime = clone $startWorkTime;
                    $firstTimeFormat = $firstTime->format('H:i');
                    $startWorkTime->add(
                        $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_INTERVAL_BETWEEN'] .
                        ' hours');
                    $secondTime = clone $startWorkTime;
                    $secondTimeFormat = $secondTime->format('H:i');

                    $newItem['time'][] = $firstTimeFormat . ' - ' .
                        $secondTimeFormat;
                    $startWorkTime = $firstTime;
                }

                if ($orderFormDTO->basket['total']['discount'] > 10000 && $orderFormDTO->address['city'] == 'Москва' && $i > 0) {
                    //\Rest\Log\Log::uLog($orderFormDTO, 'order::' . date('Y-m-d'));
                    $newItem['cost'] = 0;
                    $newItem['totalWithDelivery'] = $orderFormDTO->basket['total']['discount'];
                }

                if ($orderFormDTO->basket['total']['discount'] > 10000 && $orderFormDTO->address['city'] == 'Москва' && $i == 0) {
                    $newItem['cost'] = (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_PRICE'];
                    $newItem['totalWithDelivery'] = $orderFormDTO->basket['total']['discount'] + (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_PRICE'];
                }

                $array[] = $newItem;
                $nowTime->add('1 day');
                $i++;
            }

            foreach ($array as $keyDay => $day) {
                $dayDateTime = new \DateTime($day['date']);
                // Если день не рабочий, то деактивируем день
                if ($calendar->isNonWorking($dayDateTime)) {
                    $day['enabled'] = false;
                    $array[$keyDay] = $day;
                }
            }

            // Проверяем условие про конец рабочего дня
            $endWorkTimeArr = explode(':', $_ENV['ORDER_DELIVERY_DOSTAVISTA_WORKTIME']);
            if ((new DateTime()) > (new DateTime())->setTime($endWorkTimeArr[0], $endWorkTimeArr[1])){
                $array[0]['enabled'] = false;
            }

            // проверим текущий день
            $firstDay = $array[0];
            $nowTime = new \DateTimeImmutable();
            $nowTime->add(\DateInterval::createFromDateString('90 minutes'));
            foreach ($firstDay['time'] as $keyPartTime => $partTime) {
                $timeStartEnd = explode(' - ', $partTime);
                $timeEndDateTime = new \DateTimeImmutable($timeStartEnd[0]);
                if ($nowTime > $timeEndDateTime) {
                    unset($firstDay['time'][$keyPartTime]);
                }
            }

            if (count($firstDay['time']) > 0) {
                $firstDay['time'] = array_values($firstDay['time']);
            } else {
                $firstDay['enabled'] = false;
            }

            $array[0] = $firstDay;
        }

        // Dostavista Запланировать: end
        // Самовывоз: begin
        if ($orderFormDTO->basket['totalCount'] > 0) {
            $nowTime = new \DateTimeImmutable();
            $compareTime = new \DateTimeImmutable(
                $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_WORKTIME']);
            $currentDateTime = new \DateTime();

            // Если день рабочий
            if (! $calendar->isNonWorking($currentDateTime)) {
                // И время до 17:30
                if ($nowTime < $compareTime) {
                    $returnDateDeliverySamoreturn = 'Сегодня и позже';
                } else {
                    $currentBitrixDateTime = new DateTime();
                    $currentBitrixDateTime->add('1 day');
                    $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
                    $currentDateTime->setTimestamp($deliveryDateTimestamp);
                    // Если день рабочий
                    if (! $calendar->isNonWorking($currentDateTime)) {
                        $returnDateDeliverySamoreturn = 'c ' .
                            FormatDate('j F', $currentBitrixDateTime);
                    } else {
                        $deliveryDateTime = $calendar->nearestWorkingDate(
                            $currentDateTime);
                        $currentBitrixDateTime = DateTime::createFromPhp(
                            $deliveryDateTime);
                        $returnDateDeliverySamoreturn = 'c ' .
                            FormatDate('j F', $currentBitrixDateTime);
                    }
                }
            }
        }
        // Самовывоз: end

        // Бесплатно: begin
        if (! empty($orderFormDTO->address) && $orderFormDTO->basket['totalCount'] > 0) {
            $currentBitrixDateTime = new DateTime();
            $currentBitrixDateTime->add('1 day');
            $deliveryDateTimestamp = $currentBitrixDateTime->getTimestamp();
            $currentDateTime->setTimestamp($deliveryDateTimestamp);
            // Если день рабочий
            if (! $calendar->isNonWorking($currentDateTime)) {
                $returnDateDeliveryFreeshipping = 'Завтра';
                $returnDateDeliveryFreeshippingTypeDate = FormatDate('Y-m-d', $currentBitrixDateTime);
            } else {
                $deliveryDateTime = $calendar->nearestWorkingDate(
                    $currentDateTime);
                $currentBitrixDateTime = DateTime::createFromPhp(
                    $deliveryDateTime);
                $returnDateDeliveryFreeshipping = 'c ' .
                    FormatDate('j F', $currentBitrixDateTime);
                $returnDateDeliveryFreeshippingTypeDate = FormatDate('Y-m-d', $currentBitrixDateTime);
            }
        }
        // Бесплатно: end

        if ($orderFormDTO->type == 'manager') {

            $orderFormDTO->delivery = [
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'],
                    'name' => 'По согласованию',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_PRICE'],
                    'currency' => $currencySymbolList['RUB'],
                    'period' => ''
                ],
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID'],
                    'name' => 'Самовывоз',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_PRICE'],
                    'currency' => $currencySymbolList['RUB'],
                    'period' => $returnDateDeliverySamoreturn,
                    'additional_info' => [
                        'title' => 'Из офиса «Инно Имплант PУ»',
                        'address' => 'Москва, ул. Большая Семеновская, 40с13',
                        'worktime' => 'пн-пт: с 09:00 - 18:00',
                        'info' => 'Проезд: м. Электрозаводская, бц «Агат», вход со стороны Золотой улицы'
                    ]
                ]
            ];

            if ($orderFormDTO->address['city'] == 'Москва') {
                $orderFormDTO->delivery = array_merge($orderFormDTO->delivery,
                    [
                        [
                            'type' => (int) $_ENV['ORDER_DELIVERY_DOSTAVISTA_ID'],
                            'name' => 'Достависта',
                            //'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista_autumn.svg',
                            //'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista.svg',
                            'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista_new_year.png',
                            'cost' => (int) $_ENV['ORDER_DELIVERY_DOSTAVISTA_PRICE'],
                            'currency' => $currencySymbolList['RUB'],
                            'period' => $returnDateDeliveryDostavista,
                            'delivery_date' => $deliveryDateDostavista,
                        ]
                    ]);

                $orderFormDTO->delivery[] = [
                    'type' => (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ID'],
                    'name' => 'Запланировать Достависта',
                    //'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista_autumn.svg',
                    //'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista.svg',
                    'logo' => '/local/templates/inno-2025/images/icons/delivery/dostavista_new_year.png',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_PRICE'],
                    'currency' => $currencySymbolList['RUB'],
                    'period' => '',
                    'additional_info' => $array
                ];

                $isUseFreeSheeping = false;
                if ($orderFormDTO->basket['total']['percent'] > 0 &&
                    $orderFormDTO->basket['total']['discount'] > 10000 &&
                    $calcData['sum_cowellmedi'] > 10000
                ) {
                    $isUseFreeSheeping = true;
                    $orderFormDTO->delivery = array_merge(
                        $orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_ID'],
                                'name' => 'Бесплатно',
                                'cost' => (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_PRICE'],
                                'currency' => $currencySymbolList['RUB'],
                                'period' => $returnDateDeliveryFreeshipping
                            ]
                        ]);
                } elseif ($orderFormDTO->basket['total']['percent'] == 0 &&
                    $orderFormDTO->basket['total']['base'] > 10000 &&
                    $calcData['sum_cowellmedi'] > 10000) {
                    $isUseFreeSheeping = true;
                    $orderFormDTO->delivery = array_merge(
                        $orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_ID'],
                                'name' => 'Бесплатно',
                                'cost' => (int) $_ENV['ORDER_DELIVERY_FREESHIPPING_PRICE'],
                                'currency' => $currencySymbolList['RUB'],
                                'period' => $returnDateDeliveryFreeshipping
                            ]
                        ]);
                }

                if (($returnDateDeliveryFreeshippingTypeDate === $returnDateDeliveryHaveCurierDateType && !$isUseFreeSheeping) ||
                    $returnDateDeliveryFreeshippingTypeDate !== $returnDateDeliveryHaveCurierDateType
                ){
                    $orderFormDTO->delivery = array_merge($orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_SELFCOURIER_ID'],
                                'name' => 'Нашим курьером',
                                'logo' => '/local/templates/inno-2025/images/icons/delivery/courier.svg',
                                'cost' => (int) $_ENV['ORDER_DELIVERY_SELFCOURIER_PRICE'],
                                'currency' => $currencySymbolList['RUB'],
                                'period' => $returnDateDeliveryHaveCurier
                            ]
                        ]);
                }
            }
            elseif ($orderFormDTO->address['region'] == 'Московская область' ||
                $orderFormDTO->address['region'] == 'Центральный федеральный округ;Московская область') {

                if (! $majorNotShipping) {
                    $orderFormDTO->delivery = array_merge(
                        $orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                                'name' => 'Major Express',
                                'logo' => '/local/templates/inno-2025/images/icons/delivery/major.svg',
                                'cost' => $majorExpressPrice,
                                'currency' => $currencySymbolList['RUB'],
                                'period' => $returnDateDeliveryMajorExpress
                            ]
                        ]);
                }
            }
            elseif (!empty($orderFormDTO->address)) {
                if (! $majorNotShipping) {
                    $orderFormDTO->delivery = array_merge(
                        $orderFormDTO->delivery,
                        [
                            [
                                'type' => (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                                'name' => 'Major Express',
                                'logo' => '/local/templates/inno-2025/images/icons/delivery/major.svg',
                                'cost' => $majorExpressPrice,
                                'currency' => $currencySymbolList['RUB'],
                                'period' => $returnDateDeliveryMajorExpress
                            ]
                        ]);
                }
            }
        }

        if ($orderFormDTO->type == 'distributor') {
            $orderFormDTO->delivery = [
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'],
                    'name' => 'По согласованию',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_PRICE'],
                    'period' => ''
                ],
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_ID'],
                    'name' => 'Самовывоз',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_MYSELFSHIPPING_PRICE'],
                    'currency' => $currencySymbolList['RUB'],
                    'period' => $returnDateDeliverySamoreturn,
                    'additional_info' => [
                        'title' => 'Из офиса «Инно Имплант PУ»',
                        'address' => 'Москва, ул. Большая Семеновская, 40с13',
                        'worktime' => 'пн-пт: с 09:00 - 18:00',
                        'info' => 'Проезд: м. Электрозаводская, бц «Агат», вход со стороны Золотой улицы'
                    ]
                ]
            ];
            if (! $majorNotShipping) {
                $orderFormDTO->delivery = array_merge($orderFormDTO->delivery,
                    [
                        [
                            'type' => (int) $_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID'],
                            'name' => 'Major Express',
                            'logo' => '/local/templates/inno-2025/images/icons/delivery/major.svg',
                            'cost' => $majorExpressPrice,
                            'currency' => $currencySymbolList['RUB'],
                            'period' => $returnDateDeliveryMajorExpress
                        ]
                    ]);
            }
        }

        if ($orderFormDTO->type == 'user-distributor') {
            $orderFormDTO->delivery = [
                [
                    'type' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID'],
                    'name' => 'По согласованию',
                    'cost' => (int) $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_PRICE'],
                    'period' => ''
                ]
            ];
        }


        //Если у нас в корзине есть набор (в 1С у него товары с разным НДС)
        //Запрещаем оплату по сбп и картой при наличии
        $existSpecialProduct=false;
        foreach ($orderFormDTO->basket['items']as $item) {
            if($item['product_id']==172613){ // Набор макси https://inno-implant.ru/catalog/tsifrovye-resheniya-inno-guide/navigatsionnye-nabory/nabor-frez-maxi/
                $existSpecialProduct=true;
            }
        }

        foreach ($orderFormDTO->delivery as $key => $delivery) {
            $totalBasket = $orderFormDTO->basket['total'];
            $totalBasket['base'] += (float) $delivery['cost'];
            $totalBasket['discount'] += (float) $delivery['cost'];
            $orderFormDTO->delivery[$key]['totalBasket'] = $totalBasket;
        }

        if(!empty($deleted)){
            $basketStorage      = \Bitrix\Sale\Basket\Storage::getInstance(\Bitrix\Sale\Fuser::getId(), \Bitrix\Main\Context::getCurrent()->getSite());

            $basket             = $basketStorage->getOrderableBasket();
            $basketItems        = $basket->getBasketItems(); // массив объектов Sale\BasketItem

            foreach ($basketItems as $basketItem) {
                \Bitrix\Sale\Internals\BasketTable::delete($basketItem->getId());
            }

            foreach ($deleted as $arItem){
                $item = $basket->createItem('catalog', $arItem['ID']);
                $item->setFields(
                    array(
                        'QUANTITY' => $arItem['QUANTITY'],
                        'CURRENCY' => CurrencyManager::getBaseCurrency(),
                        'LID' => SITE_ID,
                        'PRODUCT_PROVIDER_CLASS'=>'\CCatalogProductProvider',
                    )
                );
            }

            $basket->save();
        }

        return $orderFormDTO;
    }

    /**
     * @throws ArgumentOutOfRangeException
     * @throws ObjectPropertyException
     * @throws ArgumentException
     * @throws ObjectNotFoundException
     * @throws NotImplementedException
     * @throws ArgumentNullException
     * @throws ArgumentTypeException
     * @throws LoaderException
     * @throws SystemException
     * @throws ObjectException
     * @throws NotSupportedException
     * @throws \Exception
     */
    public function saveOrderAction(JsonPayload $jsonPayload)
    {
        Loader::includeModule("sale");
        Loader::includeModule("catalog");

        $data = $jsonPayload->getData();
        if (!empty($data['order'])) {
            $siteId = Context::getCurrent()->getSite();
            $currencyCode = CurrencyManager::getBaseCurrency();
            $userId = CurrentUser::get()->getId();
            $order = \Bitrix\Sale\Order::create($siteId, $userId);
            $order->setField('CURRENCY', $currencyCode);

            $comment = '';
            if (!empty($data['order']['selectInn'])){
                $comment .= "ИНН: " . $data['order']['selectInn'] . "\r\n";
            }
            $comment .= $data['order']['comment'] . "\r\n";



            $order->setField('COMMENTS', $comment);

            $personType = 'manager';
            if (isUserByDistributor(CurrentUser::get()->getId())) {
                $personType = 'user-distributor';
            } elseif (isDistributor(CurrentUser::get()->getId())) {
                $personType = 'distributor';
            }

            if ((int)$data['order']['addressId'] > 0) {
                $resultGetList = AddressTable::getList(['filter' => ['user_id' => $userId, 'id' => $data['order']['addressId']]]);
                if ($resultGetList->getSelectedRowsCount() > 0) {
                    $address = $resultGetList->fetch();

                    $resultUpdate = AddressTable::update($address['id'], ['is_used' => true]);

                    if (!$resultUpdate->isSuccess()) {
                        $this->addError(new Error('Не удалось обновить адрес'));
                    }
                }
            }

            if (!empty($address)) {
                $order->setPersonTypeId($address['person_type']);
            } else {
                $order->setPersonTypeId(1);
            }

            $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), $siteId)->getOrderableItems();

            \Inno\Main\Managers\Basket\CourseBasketProperties::fill($basket); // добавляет свойства курсов к элементам заказа

            $setBasketResult = $order->setBasket($basket);
            if (!$setBasketResult->isSuccess()) {
                foreach ($setBasketResult->getErrorMessages() as $errorMessage) {
                    $this->addError(new Error($errorMessage));
                }
            }

            $orderFormDTO = new Form();

            $basketManager = new Basket();
            $basketDTO = $basketManager->getDTOByCurrentUser();
            $orderFormDTO->basket = BasketResource::build($basketDTO);

            $propertyCollection = $order->getPropertyCollection();

            $cityID = \Rest\Location\Location::getLocationCodeByName($address['city']);

            if($cityID)
                $propertyCollection->getItemByOrderPropertyCode('LOCATION')->setValue($cityID);

            if (!empty($address)) {
                if ($address['person_type'] == 1) {
                    $propertyCollection->getItemByOrderPropertyCode('FIO')->setValue($address['person_name']);
                    $propertyCollection->getItemByOrderPropertyCode('EMAIL')->setValue($address['person_email']);
                    $propertyCollection->getItemByOrderPropertyCode('PHONE')->setValue($address['person_phone']);
                    $propertyCollection->getItemByOrderPropertyCode('ADDRESS')->setValue($address['address']);
                    $propertyCollection->getItemByOrderPropertyCode('STREET')->setValue($address['address']);
                    $propertyCollection->getItemByOrderPropertyCode('CITY')->setValue($address['city']);
                    $propertyCollection->getItemByOrderPropertyCode('OFFICE')->setValue($address['flat']);
                    $propertyCollection->getItemByOrderPropertyCode('ADDRESS_NAME')->setValue($address['name']);
                }

                if ($address['person_type'] == 2) {
                    $propertyCollection->getItemByOrderPropertyCode('COMPANY')->setValue($address['company_name']);
                    $propertyCollection->getItemByOrderPropertyCode('INN')->setValue($address['company_inn']);
                    $propertyCollection->getItemByOrderPropertyCode('KPP')->setValue($address['company_kpp']);
                    $propertyCollection->getItemByOrderPropertyCode('KPP')->setValue($address['company_kpp']);
                    $propertyCollection->getItemByOrderPropertyCode('CONTACT_PERSON')->setValue($address['person_name']);
                    $propertyCollection->getItemByOrderPropertyCode('EMAIL')->setValue($address['person_email']);
                    $propertyCollection->getItemByOrderPropertyCode('PHONE')->setValue($address['person_phone']);
                    $propertyCollection->getItemByOrderPropertyCode('ADDRESS')->setValue($address['address']);
                    $propertyCollection->getItemByOrderPropertyCode('STREET')->setValue($address['address']);
                    $propertyCollection->getItemByOrderPropertyCode('CITY')->setValue($address['city']);
                    $propertyCollection->getItemByOrderPropertyCode('OFFICE')->setValue($address['flat']);
                    $propertyCollection->getItemByOrderPropertyCode('BIK')->setValue($address['company_bik']);
                    $propertyCollection->getItemByOrderPropertyCode('RS')->setValue($address['company_bill']);
                    $propertyCollection->getItemByOrderPropertyCode('ADDRESS_NAME')->setValue($address['name']);
                }
            }
            else {
                $user = CurrentUser::get();
                $arUser = CUser::GetByID($user->getId())->Fetch();
                $propertyCollection->getItemByOrderPropertyCode('FIO')->setValue($user->getFullName());
                $propertyCollection->getItemByOrderPropertyCode('EMAIL')->setValue($user->getEmail());
                if(!empty($arUser['PERSONAL_PHONE'])){
                    $propertyCollection->getItemByOrderPropertyCode('PHONE')->setValue($arUser['PERSONAL_PHONE']);
                }else{
                    $propertyCollection->getItemByOrderPropertyCode('PHONE')->setValue($arUser['WORK_PHONE']);
                }
            }

            $shipmentCollection = $order->getShipmentCollection();
            $shipment = $shipmentCollection->createItem();
            $service = Delivery\Services\Manager::getById($data['order']['deliveryId']);

            $deliveryPrice = 0;
            switch ($data['order']['deliveryId']) {
                case (int)$_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_ID']:
                    $deliveryPrice = (int)$_ENV['ORDER_DELIVERY_DOSTAVISTAPLANE_PRICE'];
                    $propsIntervalId = $propertyCollection->getItemByOrderPropertyCode('DELIVERY_INTERVAL')->getPropertyId();
                    if (!empty($data['order']['delivery_interval'])) {
                        $propsIntervalVariant = CSaleOrderPropsVariant::GetList(
                            [],
                            ['ORDER_PROPS_ID' => $propsIntervalId, 'NAME' => $data['order']['delivery_interval']]
                        )->Fetch();
                        if (isset($propsIntervalVariant['VALUE'])) {
                            $propertyCollection->getItemByOrderPropertyCode('DELIVERY_INTERVAL')->setValue($propsIntervalVariant['VALUE']);
                        } else {
                            $arFields = [
                                "ORDER_PROPS_ID" => $propsIntervalId,
                                "NAME" => $data['order']['delivery_interval'],
                                "VALUE" => md5($data['order']['delivery_interval']),
                            ];
                            $propsIntervalValueId = CSaleOrderPropsVariant::Add($arFields);
                            $propsInterval = CSaleOrderPropsVariant::GetByID($propsIntervalValueId);
                            $propertyCollection->getItemByOrderPropertyCode('DELIVERY_INTERVAL')->setValue($propsInterval['VALUE']);
                        }
                    } else {
                        $this->addError(new Error('Не выбран интервал доставки!'));
                        return null;
                    }

                    if (!empty($data['order']['delivery_date'])) {
                        $propertyCollection->getItemByOrderPropertyCode('DATE_DELIVERY')->setValue($data['order']['delivery_date']);
                    } else {
                        $this->addError(new Error('Не выбран интервал доставки!'));
                        return null;
                    }
                    break;
                case (int)$_ENV['ORDER_DELIVERY_SELFCOURIER_ID']:
                    $deliveryPrice = $orderFormDTO->basket['total']['discount'] > 10000 ? 0 : $_ENV['ORDER_DELIVERY_SELFCOURIER_PRICE'];

                    $propsIntervalId = $propertyCollection->getItemByOrderPropertyCode('DELIVERY_INTERVAL')->getPropertyId();
                    if (!empty($data['order']['delivery_interval'])) {
                        $propsIntervalVariant = CSaleOrderPropsVariant::GetList(
                            [],
                            ['ORDER_PROPS_ID' => $propsIntervalId, 'NAME' => $data['order']['delivery_interval']]
                        )->Fetch();
                        if (isset($propsIntervalVariant['VALUE'])) {
                            $propertyCollection->getItemByOrderPropertyCode('DELIVERY_INTERVAL')->setValue($propsIntervalVariant['VALUE']);
                        } else {
                            $arFields = [
                                "ORDER_PROPS_ID" => $propsIntervalId,
                                "NAME" => $data['order']['delivery_interval'],
                                "VALUE" => md5($data['order']['delivery_interval']),
                            ];
                            $propsIntervalValueId = CSaleOrderPropsVariant::Add($arFields);
                            $propsInterval = CSaleOrderPropsVariant::GetByID($propsIntervalValueId);
                            $propertyCollection->getItemByOrderPropertyCode('DELIVERY_INTERVAL')->setValue($propsInterval['VALUE']);
                        }
                    }

                    if (!empty($data['order']['delivery_date'])) {
                        $propertyCollection->getItemByOrderPropertyCode('DATE_DELIVERY')->setValue($data['order']['delivery_date']);
                    } else {
                        $this->addError(new Error('Ошибка. Не указана дата доставки!'));
                        return null;
                    }
                    break;
                case (int)$_ENV['ORDER_DELIVERY_POSOGLASOVANIU_ID']:
                    $deliveryPrice = $orderFormDTO->basket['total']['discount'] > 10000 ? 0 : $_ENV['ORDER_DELIVERY_POSOGLASOVANIU_PRICE'];
                    break;
                case (int)$_ENV['ORDER_DELIVERY_DOSTAVISTA_ID']:
                    $deliveryPrice = $orderFormDTO->basket['total']['discount'] > 10000 ? 0 : $_ENV['ORDER_DELIVERY_DOSTAVISTA_PRICE'];
                    if (!empty($data['order']['delivery_date'])) {
                        $propertyCollection->getItemByOrderPropertyCode('DATE_DELIVERY')->setValue($data['order']['delivery_date']);
                    } else {
                        $this->addError(new Error('Ошибка. Не указана дата доставки!'));
                        return null;
                    }
                    break;
                case (int)$_ENV['ORDER_DELIVERY_MAJOREXPRESS_ID']:
                    if (!empty($address)) {
                        $basketManager = new Basket();
                        $basketDTO = $basketManager->getDTOByCurrentUser();
                        $basketDTOResource = BasketResource::build($basketDTO);
                        Loader::includeModule('devinsight.major');
                        $majorExpressAPIClient = WebClient::getInstance();

                        $orderFormDTO = new Form();
                        $orderFormDTO->basket = $basketDTOResource;
                        $calcData = CalcMajorExpressDeliveryBaseWithCowellmediAction::get($orderFormDTO);
                        if ($calcData['sum'] !== 0){
                            $calcResultMajorExpress = $majorExpressAPIClient->calc(['CITY_NAME' => $address['city']], 0, $calcData['quantity'], $calcData['sum']);
                        }else{
                            $calcResultMajorExpress = 0;
                        }
                        
                        $deliveryPrice = $calcResultMajorExpress['Tariff'] +
                            $calcResultMajorExpress['Insurance'];

                    } else {
                        $this->addError(new Error('Не выбран адрес доставки!'));
                        return null;
                    }

                    break;
            }

            // $basketManager = new Basket();
            // $basketDTO = $basketManager->getDTOByCurrentUser();

            $orderSumm = 0;
            if ($basketDTO->total['discount'] > 0) {
                $orderSumm += (float)$basketDTO->total['discount'];
            } else {
                $orderSumm += (float)$basketDTO->total['base'];
            }

            if ($orderSumm > 10000 && $address['city'] == 'Москва' && $data['order']['deliveryId'] == 54) {
                $delivery_date = $data['order']['delivery_date'];

                $zavtra = date("d.m.Y");
                if(strtotime($delivery_date) != strtotime($zavtra)){
                    $deliveryPrice = 0;
                }
            }

            $shipment->setFields(array(
                'DELIVERY_ID' => $service['ID'],
                'DELIVERY_NAME' => $service['NAME'],
                'BASE_PRICE_DELIVERY' => $deliveryPrice,
                'CUSTOM_PRICE_DELIVERY' => 'Y'
            ));

            $shipmentItemCollection = $shipment->getShipmentItemCollection();
            foreach ($basket->getOrderableItems() as $basketItem) {
                $shipmentItem = $shipmentItemCollection->createItem($basketItem);
                $shipmentItem->setQuantity($basketItem->getQuantity());
            }

            $paymentCollection = $order->getPaymentCollection();
            //$payment = $paymentCollection->createItem();

            switch ($data['order']['paymentId']) {
                case 'cash':
                    $paymentId = (int)$_ENV['ORDER_PAYMENT_CASH_ID'];
                    break;
                case 'card':
                    $paymentId = (int)$_ENV['ORDER_PAYMENT_CARD_ID'];
                    break;
                case 'sbp':
                    $paymentId = (int)$_ENV['ORDER_PAYMENT_SBP_ID'];
                    break;
                case 'invoice':
                    $paymentId = (int)$_ENV['ORDER_PAYMENT_INVOICE_ID'];
                    break;
                case 'manager':
                    $paymentId = 23;
                    break;
                case 'ukassa':
                    $paymentId = 24;
                    break;
                default:
                    $paymentId = 0;
                    if ($data['order']['deliveryId'] == 4) {
                        $paymentId = (int)$_ENV['ORDER_PAYMENT_POSOGLASOVANIU_ID'];
                    }
                    break;
            }

            $payedSum = $deliveryPrice;
            if ($basketDTO->total['discount'] > 0) {
                $payedSum += (float)$basketDTO->total['discount'];
            } else {
                $payedSum += (float)$basketDTO->total['base'];
            }

            $paySystemService = Sale\PaySystem\Manager::getObjectById($paymentId);
            if (!is_null($paySystemService)) {
                $payment = $paymentCollection->createItem($paySystemService);
                $payment->setField('SUM', $payedSum);
            } else {
                $this->addError(new Error('Не выбран способ оплаты!'));
                return null;
            }

            if($paymentId == 24){
                $collection         = $order->getPropertyCollection();
                $propTarif          = $collection->getItemByOrderPropertyId(75);
                if($propTarif)
                    $propTarif->setValue('Y');

                $propTarif          = $collection->getItemByOrderPropertyId(76);
                if($propTarif)
                    $propTarif->setValue('Y');
            }

            if (!empty($data['order']['comment'])) {
                $comment = htmlspecialchars(strip_tags($data['order']['comment']));
                $order->setField('USER_DESCRIPTION', $comment);
            }

            $order->doFinalAction(true);
            $resultOrderSave = $order->save();
            if (!$resultOrderSave->isSuccess()) {
                foreach ($resultOrderSave->getErrorMessages() as $errorMessage) {
                    $this->addError(new Error($errorMessage));
                }
            } else {
                $orderId = $order->getId();

                if ($orderId > 0) {
                    OrderCheckDeliveryQueueTable::add(['order_id' => $orderId]);
                    return [
                        'redirect' => '/personal/cart/order/?ORDER_ID=' . $orderId . '&paymentPage=prepare'
                    ];
                }
            }
        } else {
            $this->addError(new Error('Нет данных о заказе!'));
        }
        return null;
    }
}
