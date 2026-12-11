<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

$arRegular = [];

if(!function_exists('getSections')){
    function getSections():array
    {
        $arSections = [];

        $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock(47);

        $rsSection = $entity::getList(array(
            "filter" => array(
                "IBLOCK_ID" => 47,
                "IBLOCK_SECTION_ID" => 147457,
                "ACTIVE" => "Y",
                "GLOBAL_ACTIVE" => "Y"
            ),
            "select" => array(
                'ID',
                'NAME',
                'SORT',
                'CODE',
                'UF_NAME',
                'UF_SUB',
                'UF_ADRESS',
                'UF_WIDJET',
                'UF_BOTTOM_LOGO',
                'UF_MAP_LINK',
                'UF_MAP_IMAGE',
                'UF_PHONE',
                'UF_EMAIL',
                'UF_INN',
                'UF_KPP',
                'UF_OGRN',
            ),
            'order' => ['SORT' => 'ASC']
        ));

        while($arSection = $rsSection->Fetch()) {
            $arSections[] = $arSection;
        }

        return $arSections;
    }
}

if(!function_exists('getProducts')){
    function getProducts($SECTION_ID):array
    {
        $arResult = [];

        $elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('contactsinfo');

        $query = new \Bitrix\Main\Entity\Query($elementsEntity);

        $query
            ->setFilter([
                'ACTIVE' => 'Y',
                'IBLOCK_SECTION_ID' => $SECTION_ID,
            ])
            ->setSelect([
                'ID',
                'TIMESTAMP_X',
                'IBLOCK_SECTION_ID',
                'NAME',
                'IBLOCK_ID',

                //Товар
                //'D_' => 'DESCRIPTION',
                //'A_' => 'ADDRESS',
                'PHONES_' => 'PHONES',
                'EMAIL_' => 'EMAIL',
                /*'MAP_' => 'MAP',
                'WHERE_DEALER_' => 'WHERE_DEALER',
                'NAME_DEALER_' => 'NAME_DEALER',
                'NEW_MAP_' => 'NEW_MAP',
                'NAME_FOR_MAP_' => 'NAME_FOR_MAP',
                'REGION_CODE_' => 'REGION_CODE',
                'COLOR_ON_MAP_' => 'COLOR_ON_MAP',*/
            ]);

        $result = $query->exec();

        while ($el = $result->fetch()) {
            $ID = $el['ID'];
            $SECTION_ID = $el['IBLOCK_SECTION_ID'];

            $arResult[$SECTION_ID][$ID]['ID'] = $ID;
            $arResult[$SECTION_ID][$ID]['NAME'] = $el['NAME'];
            $arResult[$SECTION_ID][$ID]['IBLOCK_SECTION_ID'] = $el['IBLOCK_SECTION_ID'];
/*
            if($el['D_VALUE'])
                $arResult[$ID]['DESCRIPTION'] = $el['D_VALUE'];

            if($el['A_VALUE'])
                $arResult[$ID]['ADDRESS'] = $el['A_VALUE'];

            if($el['MAP_VALUE'])
                $arResult[$ID]['MAP'] = $el['MAP_VALUE'];

            if($el['WHERE_DEALER_VALUE'])
                $arResult[$ID]['WHERE_DEALER'] = $el['WHERE_DEALER_VALUE'];

            if($el['NAME_DEALER_VALUE'])
                $arResult[$ID]['NAME_DEALER'] = $el['NAME_DEALER_VALUE'];

            if($el['NEW_MAP_VALUE'])
                $arResult[$ID]['NEW_MAP'] = $el['NEW_MAP_VALUE'];

            if($el['NAME_FOR_MAP_VALUE'])
                $arResult[$ID]['NAME_FOR_MAP'] = $el['NAME_FOR_MAP_VALUE'];

            if($el['COLOR_ON_MAP_VALUE'])
                $arResult[$ID]['COLOR_ON_MAP'] = $el['COLOR_ON_MAP_VALUE'];
*/
            if($el['PHONES_VALUE'] && empty($arResult[$SECTION_ID][$ID]['PHONES'])){
                $arResult[$SECTION_ID][$ID]['PHONES'] = [];
            }

            if($el['PHONES_VALUE'] && !in_array((int)$el['PHONES_VALUE'], $arResult[$SECTION_ID][$ID]['PHONES'])){
                $arResult[$SECTION_ID][$ID]['PHONES'][] = $el['PHONES_VALUE'];
            }

            if($el['EMAIL_VALUE'] && empty($arResult[$SECTION_ID][$ID]['EMAIL'])){
                $arResult[$SECTION_ID][$ID]['EMAIL'] = [];
            }

            if($el['EMAIL_VALUE'] && !in_array((int)$el['EMAIL_VALUE'], $arResult[$SECTION_ID][$ID]['EMAIL'])){
                $arResult[$SECTION_ID][$ID]['EMAIL'][] = $el['EMAIL_VALUE'];
            }
/*
            if($el['REGION_CODE_VALUE'] && empty($arResult[$ID]['REGION_CODE'])){
                $arResult[$ID]['REGION_CODE'] = [];
            }

            if($el['REGION_CODE_VALUE'] && !in_array((int)$el['REGION_CODE_VALUE'], $arResult[$ID]['REGION_CODE'])){
                $arResult[$ID]['REGION_CODE'][] = $el['REGION_CODE_VALUE'];
            }
            */
        }

        return $arResult;
    }
}

$res = CIBlockElement::GetList(Array("SORT"=>"ASC"), Array("IBLOCK_CODE" => "contacts_info", "ACTIVE" => "Y", "IBLOCK_SECTION_ID" => false));
while($ob = $res->GetNextElement())
{
    $arFields = $ob->GetFields();
    $arProps = $ob->GetProperties();

    $arRegular[$arFields['ID']] = $arProps;
    $arRegular[$arFields['ID']]['NAME'] = $arFields['NAME'];
    $arRegular[$arFields['ID']]['~DETAIL_TEXT'] = $arFields['~DETAIL_TEXT'];
    $arRegular[$arFields['ID']]['CODE'] = $arFields['CODE'];
    $arRegular[$arFields['ID']]['PREVIEW_PICTURE'] = $arFields['PREVIEW_PICTURE'];
}

foreach ($arRegular as $id => $distrib) {
    if($distrib['NAME_FOR_MAP']['VALUE']) {
        $phones = '';
        $i = 0;
        foreach($distrib['PHONES']['VALUE'] as $phone){
            $i++;
            $phones .= $phone."<br/>";
        }
        if($i>1){
            $phones = "Телефоны: ".$phones;
        }else if($i==1){
            $phones = "Телефон: ".$phones;
        }
        $emails = "";
        $i = 0;
        foreach($distrib['EMAIL']['VALUE'] as $email){
            $i++;
            $emails .= $email."<br/>";
        }
        if($i>0){
            $emails = "E-mail: ".$emails;
        }
        $arRegular["YANDEX_MAP"][$id]['NAME'] = $distrib['NAME_FOR_MAP']['VALUE'];
        $arRegular["YANDEX_MAP"][$id]['REGION_CODE'] = $distrib['REGION_CODE']['VALUE'];
        $arRegular["YANDEX_MAP"][$id]['COLOR_ON_MAP'] = $distrib['COLOR_ON_MAP']['VALUE'];
        $arRegular["YANDEX_MAP"][$id]['DESCRIPTION'] = "<b>".$distrib['NAME_FOR_MAP']['VALUE']."</b><br/>".
            "Адрес: ".$distrib['ADDRESS']['VALUE']."<br/>".
            $emails.
            $phones
            ;
    }
}

$arSections = getSections();
if(!empty($arSections)){
    $IDS = [];
    foreach ($arSections as $arSection){
        $IDS[] = $arSection['ID'];
    }

    if(!empty($IDS)){
        $arProducts = getProducts($IDS);

        if(!empty($arProducts)){
            foreach ($arSections as $k => $arSection){
                if (!empty($arProducts[$arSection['ID']])){
                    $arSections[$k]['ITEMS'] = $arProducts[$arSection['ID']];
                }
            }

            $arResult['MAIN'] = $arSections;
        }
    }
}

$arResult['ITEMS'] = array_slice($arRegular,1);

$this->IncludeComponentTemplate();
