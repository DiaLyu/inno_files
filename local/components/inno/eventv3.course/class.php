<?php
use Bitrix\Main\Application;

/** @global CMain $APPLICATION */
class EventV3Course extends CBitrixComponent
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
        global $APPLICATION, $lastModified;
        $request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest()->toArray();
        $code = $request['CODE'];

        $courseResult = \Inno\Main\Repository\Course::getInstance()->getByCode($code);

        if(!empty($courseResult)){
            $course = $courseResult['course'];
            $cardsResult = $courseResult['cardsResult'];
            $cardsResultView = array_slice($cardsResult, 0, 9);
            $cardsResultHidden = array_slice($cardsResult, 9);

            $cardsResult = [
                'VIEW' => $cardsResultView,
                'HIDDEN' => $cardsResultHidden,
            ];

            $pageTitle = $title = $desc = $course['NAME'];

            if (!empty($course['SEO'])) {
                $pageTitle = $course['SEO']['ELEMENT_PAGE_TITLE'];
                $title = $course['SEO']['ELEMENT_META_TITLE'];
                $desc = $course['SEO']['ELEMENT_META_DESCRIPTION'];
            }

            $APPLICATION->SetTitle($pageTitle);
            $APPLICATION->SetPageProperty('title',$title);
            $APPLICATION->SetPageProperty('description',$desc);

            $courseResult = [
                'ID'                        => $course['ID'],
                'NAME'                      => $course['NAME'],
                'TIMESTAMP_X' => $course['TIMESTAMP_X'],
                'QUANTITY' => $course['QUANTITY'],
                'QUANTITY_RESERVED' => $course['QUANTITY_RESERVED'],
                'AVAILABLE' => $course['AVAILABLE'],
                'BASE_PRICE' => $course['BASE_PRICE'],
                'CURRENCY' => $course['CURRENCY'],
                'IS_PLACE'                  => $course['IS_PLACE'],
                'ABOUT'                     => $course['COURSE_DESCIPTION'],
                'CONTACTS'                  => $course['CONTACTS']['TEXT'],
                'PROGRAM_TITLE'             => $course['PROGRAM_TITLE']['TEXT'],
                'PROGRAM_SUBTITLE'          => $course['PROGRAM_SUBTITLE']['TEXT'],
                'HTML_BANNER'               => $course['PROGRAM_HTML_BANNER']['TEXT'],
                'PROGRAM_BLOCK_CONTENT_1'   => $course['PROGRAM_CONTENT']['TEXT'],
                'PR_CONTENT'                => $course['PR_CONTENT'],
                'PROGRAM_BLOCK_CONTENT_2'   => $course['PROGRAM_CONTENT_2']['TEXT'],
                'PR_CONTENT_2'              => $course['PR_CONTENT_2'],
                'PROGRAM_BLOCK_CONTENT_3'   => $course['PROGRAM_CONTENT_3']['TEXT'],
                'LECTOR'                    => $course['BANNER_DESKTOP'] ? \CFile::GetPath($course['BANNER_DESKTOP']) : '',
                'PICTURE'                   => $course['COURSE_IMAGE'] ? \CFile::GetPath($course['COURSE_IMAGE']) : '',
                'CERTIFICATE_FILES'         => $course['CERTIFICATES'],
                'CERTIFICATE_DESCRIPTION'   => $course['CERTIFICATES_DESC']['TEXT'],
                'PHOTOGALLERY'              => $course['GALLERY'],
                'SEO_TEXT'                  => $course['SEO_TEXT']['TEXT'],
                'LECTORS'                   => $course['LECTORS'],
                'MTS_LINK'                  => $course['MTS_LINK'],
                'CARDS'                     => $cardsResult
            ];
        }
       
        $lastModified = $courseResult['TIMESTAMP_X'] ? strtotime($courseResult['TIMESTAMP_X']) : '';

        return [
            'COURSE' => $courseResult
        ];
    }

    public function executeComponent()
    {
        $this->loadModules();
        $this->arResult = $this->getResult();
        $this->includeComponentTemplate();
    }
}