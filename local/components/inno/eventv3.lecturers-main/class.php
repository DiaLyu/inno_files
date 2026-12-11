<?php

class EventV3Lecturers extends CBitrixComponent
{
    private $logFile = 'lectorsErrors.log';

    private function loadModules()
    {
        \Bitrix\Main\Loader::includeModule('iblock');
    }

    private function getResult()
    {
        try {
            $allLectors = \Bitrix\Iblock\Elements\ElementEducationLectorsTable::getList([
                'order' => [
                    'SORT' => 'ASC'
                ],
                'select' => [
                    '*',
                    'LECTOR_IS_HIDE_VALUE' => 'LECTOR_IS_HIDE.ITEM.XML_ID',
                    'LECTOR_POSITION_VALUE' => 'LECTOR_POSITION.VALUE',
                    'DETAIL_PAGE_URL' => 'IBLOCK.DETAIL_PAGE_URL'
                ],
                'filter' => [
                    'ACTIVE' => 'Y',
                    '!LECTOR_IS_HIDE_VALUE' => 'Y'
                ],
                'cache' => [
                    'ttl' => 3600
                ]
            ])->fetchAll();
        } catch (\Bitrix\Main\ObjectPropertyException|\Bitrix\Main\ArgumentException|\Bitrix\Main\SystemException $e) {
            \Bitrix\Main\Diag\Debug::dumpToFile($e->getMessage(), $this->logFile);
        }

        foreach ($allLectors as $lectorArKey => $lector) {
            $allLectors[$lectorArKey]['DETAIL_PAGE_URL'] = \CIBlock::ReplaceDetailUrl($lector['DETAIL_PAGE_URL'], $lector, true, false);
            $previewPicture = CFile::GetFileArray($lector['PREVIEW_PICTURE']);
            $allLectors[$lectorArKey]['PREVIEW_PICTURE'] = $previewPicture;
        }


        return [
            'LECTORS' => $allLectors
        ];
    }

    public function executeComponent()
    {
        $this->loadModules();
        $this->arResult = $this->getResult();

        $this->includeComponentTemplate();
    }
}