<?php namespace Rest\Iblock;
/**
 * Класс для работы со свойствами элементами каталога
 */
class Form{
    /**
     * Форма оставить отзыв
     * @param array
     */
    public static function addVakancy($arData)
    {
        \Bitrix\Main\Loader::includeModule("iblock");

        $el = new \CIBlockElement;

        $PROP = [];

        $TEXT = 'Отзыв от' . $arData['NAME'] . PHP_EOL;

        if($arData['NAME']){
            $PROP['FIO'] = $arData['NAME'];
            $TEXT .= 'ФИО: ' . $arData['NAME'] . PHP_EOL;
        }

        if($arData['EMAIL']) {
            $PROP['EMAIL'] = $arData['EMAIL'];
            $TEXT .= 'Email: ' . $arData['EMAIL'] . PHP_EOL;
        }

        if(!empty($arData['FILES'])){
            $PROP['FILE']      = $arData['FILES'];
            $TEXT .= 'В отклике есть файлы' . PHP_EOL;
        }

        $arLoadProductArray = [
            //"IBLOCK_SECTION_ID" => false,
            "IBLOCK_ID"         => 70,
            "PROPERTY_VALUES"   => $PROP,
            "NAME"              => "Отклик на вакансию от " . $arData['NAME'],
        ];

        if ($PRODUCT_ID = $el->Add($arLoadProductArray)) {
            // Отправка в канал Telegram
            //Telegram::Send($TEXT);

            $rsSites = \CSite::GetByID(SITE_ID);
            $arSite = $rsSites->Fetch();
            $site = 'https://'.$arSite['DOMAINS'];

            $elementsEntity = \Bitrix\Iblock\IblockTable::compileEntity('vakancy');

            $query = new \Bitrix\Main\Entity\Query($elementsEntity);

            $query
                ->setFilter([
                    'ID' => $PRODUCT_ID,
                ])
                ->setSelect([
                    'ID',

                    //Кастомные свойства
                    'TP_' => 'FILE',
                ]);

            $result = $query->exec();

            while ($el = $result->fetch()) {
                if($el['TP_VALUE'])
                    $file = \CFile::GetPath($el['TP_VALUE']);
            }

            // Отправка через почтовые события
            $arEventFields = [
                'NAME'       => $arData['NAME'],
                'EMAIL'      => $arData['EMAIL'],
                'LINK'       => $site . '/bitrix/admin/iblock_element_edit.php?IBLOCK_ID=70&type=devinsight_reviews&lang=ru&ID=' . $PRODUCT_ID . '&find_section_section=0&WF=Y',
            ];

            if($file)
                $arEventFields['LINK_FILE'] = '<a href="' . $file . '" target="_blank">Ссылка на Прикрепленный файл</a>';

            \CEvent::Send("VAKANCY_ADD", SITE_ID, $arEventFields);

            $arResult['NUMBER'] = 1;
        } else {
            $arResult = [
                'NUMBER'   => 3,
                'ERROR'   => 'Y',
                'MESSAGE' => '1'.$el->LAST_ERROR
            ];
        }

        return $arResult;
    }

    /**
     * Форма оставить отзыв
     * @param array
     */
    public static function addFaq($arData)
    {
        \Bitrix\Main\Loader::includeModule("iblock");

        $el = new \CIBlockElement;

        $PROP = [];

        $TEXT = 'Вопрос от' . $arData['NAME'] . PHP_EOL;

        if($arData['NAME']){
            $PROP['NAME'] = $arData['NAME'];
            $TEXT .= 'Имя: ' . $arData['NAME'] . PHP_EOL;
        }

        if($arData['MESSAGE']) {
            $PROP['MESSAGE'] = $arData['MESSAGE'];
            $TEXT .= 'Сообщение: ' . $arData['MESSAGE'] . PHP_EOL;
        }

        $arLoadProductArray = [
            //"IBLOCK_SECTION_ID" => false,
            "IBLOCK_ID"         => 71,
            "PROPERTY_VALUES"   => $PROP,
            "NAME"              => "Задан вопрос от " . $arData['NAME'],
            "CODE"              => \Cutil::translit($arData['NAME'],"ru",array("replace_space"=>"-","replace_other"=>"-")),
        ];

        if ($PRODUCT_ID = $el->Add($arLoadProductArray)) {
            // Отправка в канал Telegram
            //Telegram::Send($TEXT);

            // Отправка через почтовые события
            $arEventFields = [
                'NAME'       => $arData['NAME'],
                'MESSAGE'      => $arData['MESSAGE'],
            ];

            \CEvent::Send("FAQ_ADD", SITE_ID, $arEventFields);

            $arResult['NUMBER'] = 1;
        } else {
            $arResult = [
                'NUMBER'   => 3,
                'ERROR'   => 'Y',
                'MESSAGE' => '1'.$el->LAST_ERROR
            ];
        }

        return $arResult;
    }
}