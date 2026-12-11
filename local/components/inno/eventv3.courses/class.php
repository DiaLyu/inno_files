<?php

use Bitrix\Iblock\Elements\ElementEducationV4FAQTable;
use Bitrix\Main\Type\DateTime;
use Inno\Main\Repository\CoursesBanner;
use CFile;

class EventV3Courses extends CBitrixComponent
{
    private $logFile = 'lectorsErrors.log';

    private function loadModules()
    {
        \Bitrix\Main\Loader::includeModule('iblock');
        \Bitrix\Main\Loader::includeModule('inno.main');
    }

    /**
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     * @throws \Bitrix\Main\ArgumentException
     * @throws Exception
     */
    private function getResult()
    {
        global $lastModified;
        $rightBanner = [];

        /**
         * Получить курсы
         */
        $courseResult = \Inno\Main\Repository\Course::getInstance()->getByDateYear();

        if(!empty($courseResult['courses'])){
            foreach ($courseResult['courses'] as $course){
                if(!$course['BANNER_ON_EDU'])
                    continue;

                $objDateTime = DateTime::createFromPhp(new \DateTime($course['DATE']));
                $objStartTime = DateTime::createFromPhp(new \DateTime($course['TIME_START']));
                $objEndTime = DateTime::createFromPhp(new \DateTime($course['TIME_END']));

                $from = FormatDate('G', $objStartTime->getTimestamp()) . ':' . FormatDate('i', $objStartTime->getTimestamp());
                $to = FormatDate('G', $objEndTime->getTimestamp()) . ':' . FormatDate('i', $objEndTime->getTimestamp());

                if($course['BANNER_ON_EDU']){
                    $rightBanner[] = [
                        'NAME'                      => $course['NAME'],
                        'SORT'                      => $course['SORT'],
                        'IS_PLACE'                  => $course['IS_PLACE'],
                        'BANNER_DESKTOP'            => $course['BANNER_DESKTOP'] ? \CFile::GetPath($course['BANNER_DESKTOP']) : '',
                        'BANNER_TEXT'               => $course['BANNER_TEXT'],
                        'BANNER_LINK'               => '/education/' . $course['CODE'] . '/',
                        'BANNER_MOBILE'             => $course['BANNER_MOBILE'] ? \CFile::GetPath($course['BANNER_MOBILE']) : '',
                        'BANNER_MAIN_BTN_NAME'      => $course['BANNER_MAIN_BTN_NAME'],
                        'DATE'                      => FormatDate('d F Y', $objDateTime->getTimestamp()),
                        'TIMESTAMP'                 => $objDateTime->getTimestamp(),
                        'BANNER_EDU_BTN_NAME'       => $course['BANNER_EDU_BTN_NAME'],
                        'PRICE'                     => (int)$course['PRICE'] > 0 ? \CurrencyFormat((int)$course['PRICE'], 'RUB') : 0,
                        'ACTUAL_PRICE'              => (int)$course['ACTUAL_PRICE'] > 0 ? \CurrencyFormat((int)$course['ACTUAL_PRICE'], 'RUB') : 0,
                        'LOCATION'                  => $course['LOCATION'],
                        'FROM'                      => $from,
                        'TO'                        => $to,
                    ];
                }
            }

            usort($rightBanner, function($a, $b) {
                return $a['TIMESTAMP'] - $b['TIMESTAMP'];
            });
        }

        $latestTimestamp = null;

        foreach ($courseResult['cardsResult'] as $item) {
            if (!$latestTimestamp || strtotime($item['TIMESTAMP_X']) > strtotime($latestTimestamp)) {
                $latestTimestamp = $item['TIMESTAMP_X'];
            }
        }

        if ($latestTimestamp){
            $lastModified = strtotime($latestTimestamp);
        }

        /**
         * Получить баннеры
         */
        $leftBanner = CoursesBanner::getInstance()->getLeftBanner();
        //$rightBanner = CoursesBanner::getInstance()->getRightBanner();

        $cards = [];
        foreach ($courseResult['cardsResult'] as $cardCourse) {
            $lectors = $cardCourse['LECTORS'];

            if (!empty($lectors))
                $lector = array_shift($lectors);

            $objDateTime = DateTime::createFromPhp(new \DateTime($cardCourse['DATE']));
            $objStartTime = DateTime::createFromPhp(new \DateTime($cardCourse['TIME_START']));
            $objEndTime = DateTime::createFromPhp(new \DateTime($cardCourse['TIME_END']));

            $dateDay = FormatDate('j', $objDateTime->getTimestamp());

            $mini_lector_image = CFile::ResizeImageGet($lector['PREVIEW_PICTURE'], array('width'=>172, 'height'=>172), BX_RESIZE_IMAGE_PROPORTIONAL_ALT, true);

            $card = [
                'courseId' => $cardCourse['ID'],
                'labelText' => $cardCourse['NOTIFICATION_TEXT'],
                'innoeducation' => $cardCourse['SPECIAL_COURSE'] ? true : false,
                'innobasic' => $cardCourse['COURSE_INNOBASIC'] ? true : false,
                'innopro' => $cardCourse['COURSE_INNOPRO'] ? true : false,
                'innoonline' => $cardCourse['COURSE_INNOONLINE'] ? true : false,
                'foralllevels' => $cardCourse['COURSE_FOR_ALL_LEVELS'] ? true : false,
                'image' => $cardCourse['COURSE_IMAGE'] ? \CFile::GetPath($cardCourse['COURSE_IMAGE']) : '',
                'title' => $cardCourse['NAME'],
                'lector' => $lector['NAME'],
                //'lectorImage' => $lector['PREVIEW_PICTURE']['SRC'],
                'lectorImage' => $mini_lector_image['src'],
                'lectorPosition' => $lector['LECTOR_POSITION_VALUE'],
                'lectorHref' => $lector['DETAIL_PAGE_URL'],
                'date' => [
                    'year' => FormatDate('Y', $objDateTime->getTimestamp()),
                    'month' => FormatDate('n', $objDateTime->getTimestamp()),
                    'day' => $dateDay
                ],
                'date_end' => $cardCourse['DATE_END'],
                'dateTimeForSending' => FormatDate('d.m.Y', $objDateTime->getTimestamp()),
                'time' => [
                    'from' => [
                        'hour' => FormatDate('G', $objStartTime->getTimestamp()),
                        'minutes' => intval(FormatDate('i', $objStartTime->getTimestamp())),
                    ],
                    'to' => [
                        'hour' => FormatDate('G', $objEndTime->getTimestamp()),
                        'minutes' => intval(FormatDate('i', $objEndTime->getTimestamp())),
                    ]
                ],
                'city' => $cardCourse['CITY'],
                'price' => $cardCourse['PRICE'],
                'actual_price' => $cardCourse['ACTUAL_PRICE'],
                'actual_price_description' => $cardCourse['ACTUAL_PRICE_DESCRIPTION'],
                'is_place' => $cardCourse['IS_PLACE'] ? 'Y' : 'N',
                'mts_link' => $cardCourse['MTS_LINK'],
                'quantity' => $cardCourse['QUANTITY'],
                'available' => $cardCourse['AVAILABLE'],
                'adress' => $cardCourse['ADDRESS'],
                'currency' => '₽',
                'href' => $cardCourse['DETAIL_PAGE_URL']

            ];

            $cards[] = $card;
        }

        usort($cards, function($a, $b) {
            return strtotime($a['dateTimeForSending']) - strtotime($b['dateTimeForSending']);
        });

        $faq = ElementEducationV4FAQTable::getList(['filter' => ['ACTIVE' => true]])->fetchAll();

        unset($objDateTime);

        $monthes = [];
        $monthLimit = 12;

        $monthIndex = 1;
        while ($monthIndex <= $monthLimit) {
            $objDateTime = DateTime::createFromPhp(new \DateTime('first day of this month'));

            if ($monthIndex - 1 > 0) {
                $addInterval = "+" . $monthIndex - 1 . "months";
                $objDateTime->add($addInterval);
            }

            $startWeekDay = FormatDate('w', (new \DateTime(FormatDate('Y-m-01', $objDateTime->getTimestamp())))->getTimestamp());
            if ($startWeekDay == 0) {
                $startWeekDay = 7;
            }
            $month = [
                'year' => FormatDate('Y', $objDateTime->getTimestamp()),
                'monthNum' => FormatDate('n', $objDateTime->getTimestamp()),
                'daysCount' => FormatDate('t', $objDateTime->getTimestamp()),
                'startWeekDay' => $startWeekDay,
                'courses' => "coursesByMonth[" . FormatDate('n', $objDateTime->getTimestamp()) . "] ? coursesByMonth[" . FormatDate('n', $objDateTime->getTimestamp()) . "] : []",
            ];
            $monthes[] = $month;
            $monthIndex++;
        }

        foreach ($courseResult['lectors'] as $lectorKey => $lector) {
            if ($lector['LECTOR_IS_HIDE_VALUE'] == 'Y') {
                unset($courseResult['lectors'][$lectorKey]);
            }
        }

        return [
            'BANNERS' => [
                'LEFT' => $leftBanner,
                'RIGHT' => $rightBanner
            ],
            'CARDS' => $cards,
            'CARDS_JSON' => \Bitrix\Main\Web\Json::encode($cards),
            'LECTORS' => $courseResult['lectors'],
            'FAQ' => $faq,
            'COURSES' => $courseResult['courses'],
            'COURSES_ALL' => $this->getAllCourses(),
            'MONTHES' => $monthes
        ];
    }

    //Получаем ссылки на все активные курсы, в том числе прошедшие
    private function getAllCourses()
    {
        $arAll = [];

        \Bitrix\Main\Loader::includeModule('iblock');

        $elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('courses');

        $query = new \Bitrix\Main\Entity\Query($elementsEntity);
        $query
            ->setFilter(['ACTIVE' => 'Y'])
            ->setSelect([
                'ID',
                'NAME',
                'ACTIVE',
                'CODE',
            ])
            ->setOrder(['ID' => 'ASC']);

        $result = $query->exec();

        while ($el = $result->fetch()) {
            $ID = $el['ID'];

            $arAll[$ID]['ID'] = $ID;
            $arAll[$ID]['NAME'] = $el['NAME'];
            $arAll[$ID]['CODE'] = $el['CODE'];
            $arAll[$ID]['DETAIL_PAGE_URL'] = '/education/' . $el['CODE'] . '/'; //Генерируем ссылку сами, так быстрее
        }

        return $arAll;
    }

    public function executeComponent()
    {
        $this->loadModules();
        $this->arResult = $this->getResult();

        $this->includeComponentTemplate();
    }
}
