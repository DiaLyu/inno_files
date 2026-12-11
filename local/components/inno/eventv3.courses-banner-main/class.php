<?php

use Bitrix\Main\Type\DateTime;

class EventV3CoursesBannerMain extends CBitrixComponent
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
        global $USER;
        /**
         * Получить курсы
         */
        $courseResult = \Inno\Main\Repository\Course::getInstance()->getMainBanners();

        $cards = [];
        $limit = $USER->IsAdmin() ? 50 : 3;
        foreach ($courseResult['cardsResult'] as $cardCourse) {
            $lectors = $cardCourse['LECTORS'];

            if(!empty($lectors))
                $lector = array_shift($lectors);

            $objDateTime = DateTime::createFromPhp(new \DateTime($cardCourse['DATE']));
            $objStartTime = DateTime::createFromPhp(new \DateTime($cardCourse['TIME_START']));
            $objEndTime = DateTime::createFromPhp(new \DateTime($cardCourse['TIME_END']));

            if (!empty($cardCourse['DATE_END'])) {
                $dateEnd = FormatDate('j', $objDateTime->getTimestamp()) . '-' . $cardCourse['DATE_END'] . FormatDate('.m.Y', $objDateTime->getTimestamp());
            } else {
                $dateEnd = FormatDate('j.m.Y', $objDateTime->getTimestamp());
            }

            $card = [
                'courseId' => $cardCourse['ID'],
                'labelText' => $cardCourse['NOTIFICATION_TEXT'],
                'innoeducation' => $cardCourse['SPECIAL_COURSE'],
                'image' => $cardCourse['PICTURE']['SRC'],
                'courseImage' => $cardCourse['COURSE_IMAGE'],
                'title' => $cardCourse['NAME'],
                'lector' => $lector['NAME'],
                'lectorImage' => $lector['PREVIEW_PICTURE']['SRC'],
                'lectorPosition' => $lector['LECTOR_POSITION_VALUE'],
                'lectorHref' => $lector['DETAIL_PAGE_URL'],
                'date_sort' => $cardCourse['DATE'],
                'date' => [
                    'year' => FormatDate('Y', $objDateTime->getTimestamp()),
                    'month' => FormatDate('n', $objDateTime->getTimestamp()),
                    'day' => FormatDate('j', $objDateTime->getTimestamp())
                ],
                'dateTimeForSending' => $dateEnd,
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
                'currency' => '₽',
                'href' => $cardCourse['DETAIL_PAGE_URL']

            ];
            $cards[] = $card;
        }

        unset($objDateTime);

        foreach ($courseResult['lectors'] as $lectorKey => $lector) {
            if ($lector['LECTOR_IS_HIDE_VALUE'] == 'Y') {
                unset($courseResult['lectors'][$lectorKey]);
            }
        }

        function date_compare_inno($element1, $element2) {
            $datetime1 = strtotime($element1['date_sort']);
            $datetime2 = strtotime($element2['date_sort']);
            return $datetime1 - $datetime2;
        }

        usort($cards, 'date_compare_inno');

        $cards = array_slice($cards, 0, $limit);


        return [
            'CARDS' => $cards,
            'COURSES' => $courseResult['courses'],
        ];
    }

    public function executeComponent()
    {
        $this->loadModules();
        $this->arResult = $this->getResult();

        $this->includeComponentTemplate();
    }
}
