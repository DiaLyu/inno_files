<?php namespace Rest\Iblock;
/**
 * Класс для работы с разделами ИБ
 */
class Section{
    public static function removeFrankenstain(&$arFields){
        if($arFields['IBLOCK_ID'] == 4)
        {
            \CModule::IncludeModule("iblock");
            $db_list = \CIBlockSection::GetList(Array($by=>$order), array('IBLOCK_ID'=>$arFields['IBLOCK_ID'],'ID'=>$arFields["ID"]), false,array("ID","UF_OFFER"));
            if($result = $db_list->Fetch())
            {
                if(!empty($result['UF_OFFER'])) $arFields['ACTIVE'] = 'N'; // - если для этой папки есть UF_OFFER
            }
        }
    }

    public static function OnAfterIBlockSectionUpdateHandler($arFields){

        if($arFields['IBLOCK_ID'] == 4 && !empty($arFields['UF_OFFER']))
        {
            $el = new \CIBlockElement;
            $el->Update($arFields['UF_OFFER'], array('NAME'=>substr($arFields['NAME'], 1)));
        }
    }

    public static function isGlobalActive($IBLOCK_ID, $ID):bool
    {
        $active = true;

        $q = new \Bitrix\Main\Entity\Query(\Bitrix\Iblock\SectionTable::getEntity());
        $q->setOrder(['LEFT_MARGIN' => 'ASC'])
            ->setSelect([
                'CODE',
                'NAME',
                'ID',
                'ACTIVE',
                'GLOBAL_ACTIVE',
            ])
            ->setFilter(['ID' => $ID, 'IBLOCK_ID' => $IBLOCK_ID])
        ;
        $rsSection = $q->exec();

        while ($arSection = $rsSection->fetch()) {
            if($arSection['ACTIVE'] == 'N' || $arSection['GLOBAL_ACTIVE'] == 'N'){
                $active = false;
            }
        }

        return $active;
    }

    public static function getSectionName($ID):array
    {
        $arSections = [];

        $q = new \Bitrix\Main\Entity\Query(\Bitrix\Iblock\SectionTable::getEntity());
        $q->setOrder(['LEFT_MARGIN' => 'ASC'])
            ->setSelect([
                'NAME',
                'ID',
            ])
            ->setFilter(['=ID' => $ID])
        ;
        $rsSection = $q->exec();

        while ($arSection = $rsSection->fetch()) {
            $arSections[$arSection['ID']] = $arSection['NAME'];
        }

        return $arSections;
    }
}