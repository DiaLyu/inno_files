<?php

namespace Inno\Main\Repository;

use Bitrix\Iblock\Elements\ElementCoursesTable;
use Bitrix\Iblock\IblockTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Diag\Debug;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\Type\DateTime;
use CFile;
use Inno\Main\Traits\SingletonTrait;
use Bitrix\Catalog\ProductTable;
use Bitrix\Catalog\PriceTable;
use Bitrix\Main\Entity\ReferenceField;
use Bitrix\Main\ORM\Query\Join;

class Course
{
    use SingletonTrait;

    private int $iblockId;
    private string $courseDetailPageUrl;
    private $entityCourse;

    /**
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentException
     */
    private function __construct()
    {
        $iblock = IblockTable::getList(['select' => ['ID', 'DETAIL_PAGE_URL'], 'filter' => ['CODE' => 'courses']])->fetch();
        if (!empty($iblock)) {
            $this->iblockId = $iblock['ID'];
            $this->courseDetailPageUrl = $iblock['DETAIL_PAGE_URL'];
        } else {
            throw new SystemException('Не создан инфоблок с кодом courses');
        }
        $this->compileEntity();
    }

    private function compileEntity(): void
    {
        $this->entityCourse = \Bitrix\Iblock\Model\Section::compileEntityByIblock($this->iblockId);
    }

    /**
     * @param array $filter
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getByFilter(array $filter = [], array $cardsFilter = []): array
    {
        $preFilter = ['ACTIVE' => 'Y'/*, 'UF_DATE_START' => $currentDate->getTimestamp()*/];

        $filter = array_merge($cardsFilter, $filter);
        $filter = array_merge($preFilter, $filter);
        $lectorIDS = [];

        \Bitrix\Main\Loader::includeModule('iblock');

        $elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('courses');

        $query = new \Bitrix\Main\Entity\Query($elementsEntity);

        $arOrder = [
            'ID' => 'ASC'
        ];

        $query->registerRuntimeField(
            'CATALOG_PRODUCT',
            new ReferenceField(
                'CATALOG_PRODUCT',
                ProductTable::class,
                Join::on('this.ID', 'ref.ID')
            )
        );

        $query->registerRuntimeField(
            'CATALOG_PRICE',
            new ReferenceField(
                'CATALOG_PRICE',
                PriceTable::class,
                Join::on('this.ID', 'ref.PRODUCT_ID')
                    ->where('ref.CATALOG_GROUP_ID', 3)
            )
        );

        $query
            ->setFilter($filter)
            ->setSelect([
                'ID',
                'TIMESTAMP_X',
                'IBLOCK_SECTION_ID',
                'CODE',
                'SORT',
                'NAME',
                'IBLOCK_ID',
                //'ACTIVE_FROM', //DATE_ACTIVE_FROM
                'ACTIVE_TO', //DATE_ACTIVE_TO
                'DETAIL_PAGE_URL' => 'IBLOCK.DETAIL_PAGE_URL',

                // Торговый каталог
                'QUANTITY' => 'CATALOG_PRODUCT.QUANTITY',
                'QUANTITY_RESERVED' => 'CATALOG_PRODUCT.QUANTITY_RESERVED',
                'AVAILABLE' => 'CATALOG_PRODUCT.AVAILABLE',

                // Цена
                'BASE_PRICE' => 'CATALOG_PRICE.PRICE',
                'CURRENCY' => 'CATALOG_PRICE.CURRENCY',

                //Кастомные свойства
                'L_' => 'LECTOR',
                'E_CITIES_' => 'EDUCATIONS_COURSES_CITIES.ELEMENT.NAME',
                'E_DATA_' => 'EDUCATIONS_COURSES_DATE',
                'E_START_' => 'EDUCATIONS_COURSES_TIME_START',
                'E_END_' => 'EDUCATIONS_COURSES_TIME_END',
                'E_STOCK_' => 'EDUCATIONS_COURSES_ACTIONS.ELEMENT',
                'E_PRICE_' => 'EDUCATIONS_COURSES_PRICE',
                'E_ACTUAL_PRICE_' => 'ACTUAL_PRICE',
                'E_COURSE_' => 'EDUCATIONS_COURSES_SPECIAL_COURSE',
                'E_NOTICE_' => 'EDUCATIONS_COURSES_IS_NOTIFICATION',
                'E_NOTICE_TEXT_' => 'EDUCATIONS_COURSES_NOTIFICATION_TEXT',
                'E_ADR_' => 'EDUCATIONS_COURSES_ADDRESS',
                'E_DATE_END_' => 'EDUCATIONS_COURSES_DATE_END',
                'COURSE_DESC_' => 'COURSE_DESC',
                'CONTACTS_' => 'CONTACTS',
                'BANNER_DESKTOP_' => 'BANNER_DESKTOP',
                'BANNER_MOBILE_' => 'BANNER_MOBILE',
                'BANNER_MAIN_BTN_NAME_' => 'BANNER_MAIN_BTN_NAME',
                'BANNER_EDU_BTN_NAME_' => 'BANNER_EDU_BTN_NAME',
                'BANNER_ON_MAIN_' => 'BANNER_ON_MAIN',
                'BANNER_ON_EDU_' => 'BANNER_ON_EDU',
                'PROGRAM_TITLE_' => 'PROGRAM_TITLE',
                'PROGRAM_SUBTITLE_' => 'PROGRAM_SUBTITLE',
                'PROGRAM_HTML_BANNER_' => 'PROGRAM_HTML_BANNER',
                'PROGRAM_CONTENT_' => 'PROGRAM_CONTENT',
                'PR_CONTENT_' => 'PR_CONTENT',
                'PROGRAM_CONTENT_2_' => 'PROGRAM_CONTENT_2',
                'PR_CONTENT_2_' => 'PR_CONTENT_2',
                'PROGRAM_CONTENT_3_' => 'PROGRAM_CONTENT_3',
                'CERTIFICATES_' => 'CERTIFICATES',
                'CERTIFICATES_DESC_' => 'CERTIFICATES_DESC',
                'GALLERY_' => 'GALLERY',
                'LOCATION_' => 'LOCATION',
                'SEO_TEXT_' => 'SEO_TEXT',
                'COURSE_IMAGE_' => 'COURSE_IMAGE',
                'IS_PLACE_' => 'IS_PLACE',
                'MTS_LINK_' => 'MTS_LINK',
                'COURSE_INNOBASIC_' => 'COURSE_INNOBASIC',
                'COURSE_INNOPRO_' => 'COURSE_INNOPRO',
                'COURSE_INNOONLINE_' => 'COURSE_INNOONLINE',
                'COURSE_FOR_ALL_LEVELS_' => 'COURSE_FOR_ALL_LEVELS',
            ])
            ->setOrder($arOrder);

        $result = $query->exec();

        while ($el = $result->fetch()) {
            $ID = $el['ID'];

            $arResult[$ID]['ID'] = $ID;
            $arResult[$ID]['NAME'] = $el['NAME'];
            $arResult[$ID]['CODE'] = $el['CODE'];
            $arResult[$ID]['SORT'] = $el['SORT'];
            $arResult[$ID]['IBLOCK_ID'] = $el['IBLOCK_ID'];
            $arResult[$ID]['TIMESTAMP_X'] = $el['TIMESTAMP_X']->format("D, d M Y H:i:s \G\M\T");

            if($el['L_VALUE'])
                $arResult[$ID]['LECTOR'] = (int)$el['L_VALUE'];

            if($el['COURSE_IMAGE_VALUE'])
                $arResult[$ID]['COURSE_IMAGE'] = $el['COURSE_IMAGE_VALUE'];

            if(!in_array((int)$el['L_VALUE'], $lectorIDS))
                $lectorIDS[] = (int)$el['L_VALUE'];

            if($el['E_CITIES_'])
                $arResult[$ID]['CITY'] = $el['E_CITIES_'];

            if($el['LOCATION_VALUE'])
                $arResult[$ID]['LOCATION'] = $el['LOCATION_VALUE'];

            if($el['E_DATA_VALUE'])
                $arResult[$ID]['DATE'] = $el['E_DATA_VALUE'];

            if($el['E_START_VALUE'])
                $arResult[$ID]['START'] = $el['E_START_VALUE'];

            if($el['E_END_VALUE'])
                $arResult[$ID]['END'] = $el['E_END_VALUE'];

            if($el['E_PRICE_VALUE'])
                $arResult[$ID]['PRICE'] = (int)$el['E_PRICE_VALUE'];

            if($el['E_ACTUAL_PRICE_VALUE'])
                $arResult[$ID]['ACTUAL_PRICE'] = (int)$el['E_ACTUAL_PRICE_VALUE'];

            if($el['E_ACTUAL_PRICE_DESCRIPTION'])
                $arResult[$ID]['ACTUAL_PRICE_DESCRIPTION'] = $el['E_ACTUAL_PRICE_DESCRIPTION'];

            if($el['E_COURSE_VALUE'])
                $arResult[$ID]['SPECIAL_COURSE'] = 'Y';

            if($el['E_NOTICE_VALUE'])
                $arResult[$ID]['IS_NOTIFICATION'] = 'Y';

            if($el['IS_PLACE_VALUE'])
                $arResult[$ID]['IS_PLACE'] = 'Y';

            if($el['E_ADR_VALUE'])
                $arResult[$ID]['ADDRESS'] = $el['E_ADR_VALUE'];

            if($el['COURSE_INNOBASIC_VALUE'])
                $arResult[$ID]['COURSE_INNOBASIC'] = 'Y';

            if($el['COURSE_INNOPRO_VALUE'])
                $arResult[$ID]['COURSE_INNOPRO'] = 'Y';

            if($el['COURSE_INNOONLINE_VALUE'])
                $arResult[$ID]['COURSE_INNOONLINE'] = 'Y';

            if($el['COURSE_FOR_ALL_LEVELS_VALUE'])
                $arResult[$ID]['COURSE_FOR_ALL_LEVELS'] = 'Y';

            if($el['COURSE_DESC_VALUE']){
                $arResult[$ID]['COURSE_DESCIPTION'][$el['COURSE_DESC_ID']] = json_decode($el['COURSE_DESC_VALUE'], true);
            }

            if($el['PR_CONTENT_VALUE']){
                $arResult[$ID]['PR_CONTENT'][$el['PR_CONTENT_ID']] = json_decode($el['PR_CONTENT_VALUE'], true);
            }

            if($el['PR_CONTENT_2_VALUE']){
                $arResult[$ID]['PR_CONTENT_2'][$el['PR_CONTENT_2_ID']] = json_decode($el['PR_CONTENT_2_VALUE'], true);
            }

            if($el['E_DATE_END_VALUE'])
                $arResult[$ID]['DATE_END'] = $el['E_DATE_END_VALUE'];

            if($el['CONTACTS_VALUE'])
                $arResult[$ID]['CONTACTS'] = unserialize($el['CONTACTS_VALUE']);

            if($el['PROGRAM_TITLE_VALUE'])
                $arResult[$ID]['PROGRAM_TITLE'] = unserialize($el['PROGRAM_TITLE_VALUE']);

            if($el['PROGRAM_SUBTITLE_VALUE'])
                $arResult[$ID]['PROGRAM_SUBTITLE'] = unserialize($el['PROGRAM_SUBTITLE_VALUE']);

            if($el['PROGRAM_HTML_BANNER_VALUE'])
                $arResult[$ID]['PROGRAM_HTML_BANNER'] = unserialize($el['PROGRAM_HTML_BANNER_VALUE']);

            if($el['PROGRAM_CONTENT_VALUE'])
                $arResult[$ID]['PROGRAM_CONTENT'] = unserialize($el['PROGRAM_CONTENT_VALUE']);

            if($el['PROGRAM_CONTENT_2_VALUE'])
                $arResult[$ID]['PROGRAM_CONTENT_2'] = unserialize($el['PROGRAM_CONTENT_2_VALUE']);

            if($el['PROGRAM_CONTENT_3_VALUE'])
                $arResult[$ID]['PROGRAM_CONTENT_3'] = unserialize($el['PROGRAM_CONTENT_3_VALUE']);

            if($el['CERTIFICATES_DESC_VALUE'])
                $arResult[$ID]['CERTIFICATES_DESC'] = unserialize($el['CERTIFICATES_DESC_VALUE']);

            if($el['SEO_TEXT_VALUE'])
                $arResult[$ID]['SEO_TEXT'] = unserialize($el['SEO_TEXT_VALUE']);

            if($el['BANNER_DESKTOP_VALUE'])
                $arResult[$ID]['BANNER_DESKTOP'] = $el['BANNER_DESKTOP_VALUE'];

            if($el['BANNER_MAIN_BTN_NAME_VALUE'])
                $arResult[$ID]['BANNER_MAIN_BTN_NAME'] = $el['BANNER_MAIN_BTN_NAME_VALUE'];

            if($el['BANNER_EDU_BTN_NAME_VALUE'])
                $arResult[$ID]['BANNER_EDU_BTN_NAME'] = $el['BANNER_EDU_BTN_NAME_VALUE'];

            if($el['BANNER_MOBILE_VALUE'])
                $arResult[$ID]['BANNER_MOBILE'] = $el['BANNER_MOBILE_VALUE'];

            if($el['BANNER_ON_MAIN_VALUE'])
                $arResult[$ID]['BANNER_ON_MAIN'] = $el['BANNER_ON_MAIN_VALUE'];

            if($el['BANNER_ON_EDU_VALUE'])
                $arResult[$ID]['BANNER_ON_EDU'] = $el['BANNER_ON_EDU_VALUE'];

            if($el['MTS_LINK_VALUE'])
                $arResult[$ID]['MTS_LINK'] = $el['MTS_LINK_VALUE'];

            if (empty($arResult[$ID]['ACTIONS']) && $el['E_STOCK_ID'])
                $arResult[$ID]['ACTIONS'] = [];

            //if($el['E_STOCK_ID'] && !in_array($el['E_STOCK_VALUE'], $arResult[$ID]['ACTIONS'])){
            //    $arResult[$ID]['ACTIONS'][] = $el['E_STOCK_VALUE'];
            //}

            if (empty($arResult[$ID]['NOTIFICATION_TEXT']) && $el['E_NOTICE_TEXT_VALUE'])
                $arResult[$ID]['NOTIFICATION_TEXT'] = [];

            if($el['E_NOTICE_TEXT_VALUE'] && !in_array($el['E_NOTICE_TEXT_VALUE'], $arResult[$ID]['NOTIFICATION_TEXT'])){
                $arResult[$ID]['NOTIFICATION_TEXT'][] = $el['E_NOTICE_TEXT_VALUE'];
            }

            if (empty($arResult[$ID]['CERTIFICATES']) && (int)$el['CERTIFICATES_VALUE'])
                $arResult[$ID]['CERTIFICATES'] = [];

            if($el['CERTIFICATES_VALUE'] && !in_array((int)$el['CERTIFICATES_VALUE'], $arResult[$ID]['CERTIFICATES'])){
                $arResult[$ID]['CERTIFICATES'][] = (int)$el['CERTIFICATES_VALUE'];
            }

            if (empty($arResult[$ID]['GALLERY']) && $el['GALLERY_VALUE'])
                $arResult[$ID]['GALLERY'] = [];

            if($el['GALLERY_VALUE'] && !in_array($el['GALLERY_VALUE'], $arResult[$ID]['GALLERY'])){
                $arResult[$ID]['GALLERY'][] = $el['GALLERY_VALUE'];
            }

            // if($el['QUANTITY']){
                $arResult[$ID]['QUANTITY'] = $el['QUANTITY'];
            // }

            if($el['QUANTITY_RESERVED']){
                $arResult[$ID]['QUANTITY_RESERVED'] = $el['QUANTITY_RESERVED'];
            }

            // if($el['AVAILABLE']){
                $arResult[$ID]['AVAILABLE'] = $el['AVAILABLE'];
            // }

            if($el['BASE_PRICE']){
                $arResult[$ID]['BASE_PRICE'] = $el['BASE_PRICE'];
            }

            if($el['CURRENCY']){
                $arResult[$ID]['CURRENCY'] = $el['CURRENCY'];
            }

            if(!$arResult[$ID]['DETAIL_PAGE_URL'])
                $arResult[$ID]['DETAIL_PAGE_URL'] = \CIBlock::ReplaceDetailUrl($el['DETAIL_PAGE_URL'], $el, false, 'E');
        }

        $courses = $arResult;

        //Получаем тупо всех активных лекторов, чтобы получить только лекторов из активных курсов
        //достаточно расскоментировать условие ниже
        //if(!empty($lectorIDS)) {
            $lects = \Bitrix\Iblock\Elements\ElementEducationLectorsTable::getList([
                'select' => [
                    '*',
                    'LECTOR_LABELS_VALUE' => 'LECTOR_LABELS.VALUE',
                    'LECTOR_BIO_VALUE' => 'LECTOR_BIO.VALUE',
                    'LECTOR_ABOUT_VALUE' => 'LECTOR_ABOUT.VALUE',
                    'LECTOR_LABELS_IN_COURSE_ON_TITLE_VALUE' => 'LECTOR_LABELS_IN_COURSE_ON_TITLE.VALUE',
                    'LECTOR_LABELS_IN_COURSE_ON_CARD_VALUE' => 'LECTOR_LABELS_IN_COURSE_ON_CARD.VALUE',
                    'DETAIL_PAGE_URL' => 'IBLOCK.DETAIL_PAGE_URL',
                    'LECTOR_POSITION_VALUE' => 'LECTOR_POSITION.VALUE',
                    'LECTOR_IS_HIDE_VALUE' => 'LECTOR_IS_HIDE.ITEM.XML_ID',
                    'LECTOR_PHOTO_BANNER_VALUE' => 'LECTOR_PHOTO_BANNER.VALUE'
                ],
                'filter' => ['ACTIVE' => 'Y'/*, 'ID' => $lectorIDS*/],
                'cache' => [
                    'ttl' => 3600,
                    'cache_joins' => true
                ]
            ])->fetchAll();

            foreach ($lects as $lector) {
                $id = $lector['ID'];
                $lectors[$id] = $lector;
                $lectors[$id]['DETAIL_PAGE_URL'] = \CIBlock::ReplaceDetailUrl($lector['DETAIL_PAGE_URL'], $lector, true, false);
                $previewPicture = CFile::GetFileArray($lector['PREVIEW_PICTURE']);
                $lectors[$id]['PREVIEW_PICTURE'] = $previewPicture;
                unset($previewPicture);

                $lectors[$id]['LECTOR_LABELS_VALUE'] = unserialize($lector['LECTOR_LABELS_VALUE']);
                $lectors[$id]['LECTOR_BIO_VALUE'] = unserialize($lector['LECTOR_BIO_VALUE']);
                $lectors[$id]['LECTOR_ABOUT_VALUE'] = unserialize($lector['LECTOR_ABOUT_VALUE']);
                $lectors[$id]['LECTOR_LABELS_IN_COURSE_ON_TITLE_VALUE'] = unserialize($lector['LECTOR_LABELS_IN_COURSE_ON_TITLE_VALUE']);
                $lectors[$id]['LECTOR_LABELS_IN_COURSE_ON_CARD_VALUE'] = unserialize($lector['LECTOR_LABELS_IN_COURSE_ON_CARD_VALUE']);

                $lectors[$id]['LECTOR_PHOTO_BANNER'] = CFile::GetFileArray($lector['LECTOR_PHOTO_BANNER_VALUE']);
            }
        //}

        foreach ($courses as $k => $course) {
            $previewPicture = CFile::GetFileArray($course['PICTURE']);
            $courses[$k]['PICTURE'] = $previewPicture;
            unset($previewPicture);
            foreach ($course['UF_COURSE_CERTIFICATE_FILE'] as $file) {
                $file = CFile::GetFileArray($file);
                $courses[$k]['UF_COURSE_CERTIFICATE_FILE'][] = $file;
                unset($file);
            }

            foreach ($course['UF_COURSE_PHOTOGALLERY'] as $file) {
                $file = CFile::GetFileArray($file);
                $courses[$k]['UF_COURSE_PHOTOGALLERY'][] = $file;
                unset($file);
            }

            unset($lector);
            if (isset($lectors[$course['LECTOR']])){
                $courses[$k]['LECTORS'][] = $lectors[$course['LECTOR']];
            }

            $course['SECTION_CODE'] = $course['CODE'];
            $courses[$k]['DETAIL_PAGE_URL'] = \CIBlock::ReplaceDetailUrl($this->courseDetailPageUrl, $course, true, false);

            //$ipropSectionValues = new \Bitrix\Iblock\InheritedProperty\SectionValues($this->iblockId, $course['ID']);
            //$courses[$k]['SEO'] = $ipropSectionValues->getValues();

            if ($course['DATE']){
                $objDateTime = DateTime::createFromPhp(new \DateTime($course['DATE']));
                $courses[$k]['DATE_VIEW'] = FormatDate('j F Y', $objDateTime->getTimestamp());
                $courses[$k]['DAY'] = FormatDate('j', $objDateTime->getTimestamp());
                $courses[$k]['MONTH'] = FormatDate('F', $objDateTime->getTimestamp());
                $courses[$k]['WEEK_DAY'] = FormatDate('D', $objDateTime->getTimestamp());
                unset($objDateTime);
            }

            if ($course['START']){
                $courses[$k]['TIME_START'] = $course['START'];
                $objDateTime = DateTime::createFromPhp(new \DateTime($courses[$k]['TIME_START']));
                $courses[$k]['TIME_START'] = FormatDate('H:i', $objDateTime->getTimestamp());
                $courseStart = FormatDate('Y-m-d', $objDateTime->getTimestamp());
                unset($objDateTime);
            }
            if ($course['END']){
                $courses[$k]['DATE_END'] = $course['END'];
                $objDateTime = DateTime::createFromPhp(new \DateTime($courses[$k]['DATE_END']));
                $courseEnd = FormatDate('Y-m-d', $objDateTime->getTimestamp());
                if($courseStart != $courseEnd){
                    $courses[$k]['DATE_END'] = FormatDate('j', $objDateTime->getTimestamp());
                    unset($objDateTime);
                }else{
                    unset($courses[$k]['DATE_END']);
                }
                $courses[$k]['TIME_END'] = $course['END'];
                $objDateTime = DateTime::createFromPhp(new \DateTime($courses[$k]['TIME_END']));
                $courses[$k]['TIME_END'] = FormatDate('H:i', $objDateTime->getTimestamp());
            }

            if (!empty($courses[$k]['COURSE_DESCIPTION'])){
                usort($courses[$k]['COURSE_DESCIPTION'], function($a, $b) {
                    return (int)$a['SORT'] - (int)$b['SORT'];
                });
            }

            if (!empty($courses[$k]['PR_CONTENT'])){
                usort($courses[$k]['PR_CONTENT'], function($a, $b) {
                    return (int)$a['SORT'] - (int)$b['SORT'];
                });
            }

            if (!empty($courses[$k]['PR_CONTENT_2'])){
                usort($courses[$k]['PR_CONTENT_2'], function($a, $b) {
                    return (int)$a['SORT'] - (int)$b['SORT'];
                });
            }

            $ipropElementValues = new \Bitrix\Iblock\InheritedProperty\ElementValues($course['IBLOCK_ID'],$course['ID']);
            $courses[$k]['SEO'] = $ipropElementValues->getValues();
        }

        $courses = !empty($courses) ? $courses : [];

        return ['courses' => $courses, 'cardsResult' => $courses, 'lectors' => $lectors];
    }

    /**
     */
    public function getActions($ID): array
    {
        $elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('educationActions');

        $ACTIONS = [];

        $query = new \Bitrix\Main\Entity\Query($elementsEntity);
        $query
            ->setFilter([
                'ID' => $ID,
            ])
            ->setSelect([
                'ID',

                //Кастомные свойства
                'TP_' => 'EDUCATION_ACTION_PERCENT',
            ]);

        $result = $query->exec();

        while ($el = $result->fetch()) {
            if($el['TP_VALUE'] && !in_array($el['TP_VALUE'], $ACTIONS))
                $ACTIONS[] = (int)$el['TP_VALUE'];
        }

        return $ACTIONS;
    }

    /**
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentException
     */
    public function getByDateYear(): array
    {
        $currentDate = new DateTime();

        /*$futureDate = $currentDate->add('11M');
        $lastDay = $futureDate->format('t.m.Y');
        $filterDate = new DateTime($lastDay);

        $currentDate2 = new DateTime();
        //return $this->getByFilter([], ['><EDUCATIONS_COURSES_DATE.VALUE' => [$currentDate2->format('Y-m-d H:i:s'),$filterDate->format('Y-m-d H:i:s')]]);
        //return $this->getByFilter([], ['>=EDUCATIONS_COURSES_DATE.VALUE' => new \Bitrix\Main\Type\DateTime()]);
        */
        //return $this->getByFilter([], ['>=EDUCATIONS_COURSES_DATE_VALUE' => ConvertDateTime(date('d.m.Y'), "YYYY-MM-DD")." 00:00:00"]);
        return $this->getByFilter([], [
            '>=E_END_VALUE' => ConvertDateTime(date('d.m.Y H:i:s'), "YYYY-MM-DD H:I:S"),
            array(
                "LOGIC" => "OR",
                array("ACTIVE_TO" => false),
                array(">=ACTIVE_TO" => date('d.m.Y')),
            ),
            ]
        );
    }

    /**
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentException
     */
    public function getMainBanners(): array
    {
        return $this->getByFilter([], [
            '!BANNER_ON_MAIN_VALUE' => false,
                array(
                    "LOGIC" => "OR",
                    array("ACTIVE_TO" => false),
                    array(">=ACTIVE_TO" => date('d.m.Y')),
                ),
            '>=E_END_VALUE' => ConvertDateTime(date('d.m.Y H:i:s'), "YYYY-MM-DD H:I:S")]
        );
    }

    /**
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentException
     */
    public function getAllExcludeCurrent(int $excludeId): array // получание курсов на деталке курса
    {
        return $this->getByFilter([], [
            '!ID' => $excludeId,
            array(
                    "LOGIC" => "OR",
                    array("ACTIVE_TO" => false),
                    array(">=ACTIVE_TO" => date('d.m.Y')),
                ),
            '>=E_END_VALUE' => ConvertDateTime(date('d.m.Y H:i:s'), "YYYY-MM-DD H:I:S")
        ]);
    }

    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getAll()
    {
        return $this->getByFilter();
    }

    public function getByLectorId($lectorId)
    {
        return $this->getByFilter(['L_VALUE' => $lectorId], [
                array(
                    "LOGIC" => "OR",
                    array("ACTIVE_TO" => false),
                    array(">=ACTIVE_TO" => date('d.m.Y')),
                ),
                '>=E_END_VALUE' => ConvertDateTime(date('d.m.Y H:i:s'), "YYYY-MM-DD H:I:S")]
        );
    }

    public function getByCode($code)
    {
        $return = $this->getByFilter(['CODE' => $code]);
        $courses = $return['courses'];
        $course = array_shift($courses);
        unset($return['courses']);
        $return['course'] = $course;
        return $return;
    }

    public function getIblockId(): int
    {
        return $this->iblockId;
    }
}
