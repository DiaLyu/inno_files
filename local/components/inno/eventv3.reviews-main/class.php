<?php

use Bitrix\Iblock\IblockTable;

class EventV3Reviews extends CBitrixComponent
{
    private $logFile = 'kursErrors.log';

    private function loadModules()
    {
        \Bitrix\Main\Loader::includeModule('iblock');
        \Bitrix\Main\Loader::includeModule('inno.main');
    }

    /**
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     * @throws Exception
     */
    private function getResult()
    {
        $arFilter = [
            'ACTIVE' => 'Y'
        ];

        if($this->arParams['COURSE_ID'])
            $arFilter['EDUCATION_REVIEWS_COURSE_ID'] = $this->arParams['COURSE_ID'];

        $reviews = \Bitrix\Iblock\Elements\ElementEducationV4ReviewsTable::getList([
            'select' => [
                '*',
                'EDUCATION_REVIEWS_RATING_VALUE'    => 'EDUCATION_REVIEWS_RATING.ITEM.VALUE',
                'EDUCATION_REVIEWS_COURSE_ID'       => 'EDUCATION_REVIEWS_COURSE.ELEMENT.ID',
                'EDUCATION_REVIEWS_COURSE_CODE'     => 'EDUCATION_REVIEWS_COURSE.ELEMENT.CODE',
                'EDUCATION_REVIEWS_COURSE_NAME'     => 'EDUCATION_REVIEWS_COURSE.ELEMENT.NAME'
            ],
            'filter' => $arFilter
        ])->fetchAll();

        foreach ($reviews as &$review) {
            $review['PREVIEW_PICTURE']  = CFile::GetFileArray($review['PREVIEW_PICTURE']);
            $review['SECTION_CODE']     = $review['EDUCATION_REVIEWS_COURSE_CODE'];
            $review['DETAIL_PAGE_URL']  = '/education/' . $review['CODE'] . '/';
        }

        return [
            'ITEMS' => $reviews
        ];
    }

    public function executeComponent()
    {
        $this->loadModules();
        $this->arResult = $this->getResult();
        $this->includeComponentTemplate();
    }
}