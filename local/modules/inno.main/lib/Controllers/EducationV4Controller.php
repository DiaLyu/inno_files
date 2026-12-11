<?php

namespace Inno\Main\Controllers;

use Bitrix\Iblock\Elements\ElementCoursesTable;
use Bitrix\Iblock\IblockTable;
use Bitrix\Iblock\SectionTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;
use Bitrix\Main\Loader;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\Type\DateTime;
use CEvent;

class EducationV4Controller extends Controller
{

    /*public function __construct(Request $request = null)
    {
        parent::__construct($request);
    }*/

    public function configureActions(): array
    {
        return [
            'modalQuestions' => [
                'prefilters' => [
                ],
            ],
            'courseOrder' => [
                'prefilters' => [
                ],
            ]
        ];
    }

    public function modalQuestionsAction()
    {
        $formData['name'] = $this->request->getPost('name');
        $formData['phone'] = $this->request->getPost('phone');

        CEvent::Send('EVENTS', 's1', $formData, 'N', 133);
    }

    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws \DateMalformedStringException
     */
    public function courseOrderAction()
    {

        Loader::includeModule('inno.main');

        $requestData = json_decode(file_get_contents('php://input'), true);

        $requestData['id'] = $this->request->getPost('id');
        $requestData['date'] = $this->request->getPost('date');
        $requestData['name'] = $this->request->getPost('name');
        $requestData['phone'] = $this->request->getPost('phone');
        $requestData['email'] = $this->request->getPost('email');


        $courseObj = ElementCoursesTable::getList(
            [
                'select' => [
                    '*',
                    'EDUCATIONS_COURSES_CITIES.ELEMENT',
                    'EDUCATIONS_COURSES_DATE',
                    'EDUCATIONS_COURSES_TIME_START',
                    'EDUCATIONS_COURSES_TIME_END',
                    'EDUCATIONS_COURSES_ACTIONS.ELEMENT',
                    'EDUCATIONS_COURSES_PRICE',
                    'EDUCATIONS_COURSES_SPECIAL_COURSE.ITEM',
                    'EDUCATIONS_COURSES_IS_NOTIFICATION.ITEM',
                    'EDUCATIONS_COURSES_NOTIFICATION_TEXT',
                    'EDUCATIONS_COURSES_ADDRESS',
                    'LECTOR.ELEMENT',
                    'NAME',
                ],
                'filter' => [
                    'ID' => $requestData['id'],
                    'ACTIVE' => 'Y'
                ],
                'cache' => [
                    'ttl' => 3600,
                    'cache_joins' => true
                ]
            ]);

        if ($courseObj->getSelectedRowsCount() > 0) {
            $course = $courseObj->fetchObject();
            $iblockId = $course->getIblockId();
            $iblock = IblockTable::getById($iblockId)->fetchObject();

            $course->getEducationsCoursesAddress()->fill();
            $address = $course->getEducationsCoursesAddress()->getValue();
            $city = $course->getEducationsCoursesCities()->getElement()->getName();
            $lectors = $course->getLector()->getElement()->getName();
            $name = $course->getName();

            $linkTemplate = $iblock->getDetailPageUrl();

            $courseFields = [
                'ID' => $course->getId(),
                'CODE' => $course->getCode(),
            ];

            $linkStr = \CIBlock::ReplaceDetailUrl(
                $linkTemplate,
                $courseFields,
                false,
                false
            );

            $link = "https://" . $_SERVER['SERVER_NAME'] . $linkStr;

            $dateValue = $course->fillEducationsCoursesDate()->getValue();
            $dateFormatted = '';

            if ($dateValue) {
                $dateFormatted = date('d.m.Y',strtotime($dateValue)
                );
            }

            $courseDescItems = [];
            $description = '';

            $res = \CIBlockElement::GetProperty(
                $course->getIblockId(),
                $course->getId(),
                ['sort' => 'asc'],
                ['CODE' => 'COURSE_DESC']
            );

            if ($prop = $res->Fetch()) {
                if (!empty($prop['VALUE'])) {
                    $value = $prop['VALUE'];
                    if (is_array($value)) {
                        $courseDescItems = [
                            'TITLE' => $value['TITLE'] ?? '',
                            'TXT' => $value['TXT'] ?? '',
                        ];

                        $description = $courseDescItems['TITLE'] . $courseDescItems['TXT'];
                    }
                }
            }

            // Массив данных для админа
            $arFields = [
                'DATE' => $dateFormatted,
                'ADDRESS' => $address,
                'FIO' => $requestData['name'],
                'PHONE' => $requestData['phone'],
                'EMAIL' => $requestData['email'],
                'CITY' => $city,
                'LINK' => $link,
                'EVENT_NAME' => $name,
            ];

            // Массив данных для письма клиенту
            $arClientFields = [
                'DATE' => $dateFormatted,
                'ADDRESS' => $city . ', '.$address,
                'EMAIL' => $requestData['email'],
                'LINK' => $link,
                'EVENT_NAME' => $name,
                'DESCRIPTION' => $description,
                'SPEAKERS' => $lectors
            ];

            CEvent::Send('EVENTS', 's1', $arFields, 'N', 129);
            CEvent::Send('EVENTS', 's1', $arClientFields, 'N', 130);
            return true;
        } else {
            $this->addError(new Error('Курс не найден.'));
            return null;
        }
    }
}