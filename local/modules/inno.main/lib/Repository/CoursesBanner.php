<?php

namespace Inno\Main\Repository;

use Bitrix\Iblock\Elements\ElementEducationV4SliderTable;
use Bitrix\Iblock\IblockTable;
use Bitrix\Main\SystemException;
use CFile;
use Inno\Main\Traits\SingletonTrait;

class CoursesBanner
{
    use SingletonTrait;

    private int $iblockId;

    private $entityBanner;

    private function __construct()
    {
        $iblock = IblockTable::getList(['select' => ['ID'], 'filter' => ['CODE' => 'educationV4Slider']])->fetch();
        if (!empty($iblock)) {
            $this->iblockId = $iblock['ID'];
        } else {
            throw new SystemException('Не создан инфоблок с кодом educationV4Slider');
        }
        $this->compileEntity();
    }

    private function compileEntity(): void
    {

        $this->entityBanner = \Bitrix\Iblock\Model\Section::compileEntityByIblock($this->iblockId);
    }

    public function getLeftBanner()
    {
        return $this->entityBanner::getList([
            'select' => ['*'],
            'filter' => [
                'ACTIVE' => 'Y',
                'CODE' => 'leftBanner'
            ],
            'cache' => [
                'ttl' => 3600,
                'cache_joins' => true
            ]
        ])->fetch();
    }

    public function getRightBanner()
    {
        $banner = $this->entityBanner::getList([
            'select' => ['*'],
            'order' => ['SORT' => 'ASC'],
            'filter' => [
                'ACTIVE' => 'Y',
                'CODE' => 'rightBanner'
            ],
            'cache' => [
                'ttl' => 3600,
                'cache_joins' => true
            ]
        ])->fetch();

        if (!empty($banner)) {
            $slides = ElementEducationV4SliderTable::getList(
                [
                    'select' => ['ID', 'PREVIEW_PICTURE', 'PREVIEW_TEXT'],
                    'order' => ['SORT' => 'ASC'],
                    'filter' => ['ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => $banner['ID'], '>DATE_START.VALUE' => ConvertDateTime(date('d.m.Y'), "YYYY-MM-DD")." 00:00:00"]
                ]
            )->fetchAll();

            if (!empty($slides)) {
                foreach ($slides as $slideKey => $slide) {
                    if (empty($slide['PREVIEW_PICTURE'])) {
                        unset($slides[$slideKey]);
                        continue;
                    }
                    $previewPicture = CFile::GetFileArray($slide['PREVIEW_PICTURE']);
                    $slides[$slideKey]['PREVIEW_PICTURE'] = $previewPicture;
                }
            }
        }

        $banner['SLIDER'] = $slides;

        return $banner;
    }
}