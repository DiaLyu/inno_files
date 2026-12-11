<?php

class EventV3Lecturer extends CBitrixComponent
{
    private $logFile = 'lectorErrors.log';

    private function loadModules()
    {
        \Bitrix\Main\Loader::includeModule('iblock');
        \Bitrix\Main\Loader::includeModule('inno.main');
    }

    private function getResult()
    {
        global $APPLICATION;
        $request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest()->toArray();
        $code = $request['CODE'];
        $lector = \Bitrix\Iblock\Elements\ElementEducationLectorsTable::getList([
            'select' => [
                '*',
                'LECTOR_LABELS_VALUE' => 'LECTOR_LABELS.VALUE',
                'LECTOR_BIO_VALUE' => 'LECTOR_BIO.VALUE',
                'LECTOR_ABOUT_VALUE' => 'LECTOR_ABOUT.VALUE',
                'LECTOR_POSITION_VALUE' => 'LECTOR_POSITION.VALUE',
            ],
            'filter' => ['ACTIVE' => 'Y', 'CODE' => $code]
        ])->fetch();

        $previewPicture = CFile::GetFileArray($lector['PREVIEW_PICTURE']);
        $lector['PREVIEW_PICTURE'] = $previewPicture;

        $lector['LECTOR_LABELS_VALUE'] = unserialize($lector['LECTOR_LABELS_VALUE']);
        $lector['LECTOR_BIO_VALUE'] = unserialize($lector['LECTOR_BIO_VALUE']);
        $lector['LECTOR_ABOUT_VALUE'] = unserialize($lector['LECTOR_ABOUT_VALUE']);

        $cardsResult = \Inno\Main\Repository\Course::getInstance()->getByLectorId($lector['ID'])['cardsResult'];

        $iblock = \Bitrix\Iblock\IblockTable::getList(['filter' => ['CODE' => 'educationLectors']])->fetch();

        $ipropSectionValues = new \Bitrix\Iblock\InheritedProperty\ElementValues($iblock['ID'], $lector['ID']);
        $lector['SEO'] = $ipropSectionValues->getValues();

        if (!empty($lector['SEO'])) {

            $APPLICATION->SetPageProperty("title", $lector['SEO']['ELEMENT_META_TITLE']);
            $APPLICATION->SetPageProperty("description", $lector['SEO']['ELEMENT_META_DESCRIPTION']);
        }

        $cardsResultView = array_slice($cardsResult, 0, 9);
        $cardsResultHidden = array_slice($cardsResult, 9);

        $cardsResult = [
            'VIEW' => $cardsResultView,
            'HIDDEN' => $cardsResultHidden,
        ];

        return [
            'LECTOR' => $lector,
            'CARDS' => $cardsResult
        ];
    }

    public function executeComponent()
    {
        $this->loadModules();
        $this->arResult = $this->getResult();
        $this->includeComponentTemplate();
    }
}