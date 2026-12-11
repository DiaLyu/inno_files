<?

class DevinsightTicket
{
    // Создание оплаченного билета
    public function createTicket($orderId/*, $event_id*/) {
        CModule::IncludeModule("sale");
        CModule::IncludeModule("iblock");
        //write2log('зашли в createTicket',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        //write2log($orderId,$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        //write2log($event_id,$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        $dbOrderProps = CSaleOrderPropsValue::GetList(
            array("SORT" => "ASC"),
            array("ORDER_ID" => $orderId, "CODE"=>array("PHONE", "EMAIL", "FIO"))
        );
        $arOrderProps = array();
        while ($orderProps = $dbOrderProps->Fetch()):
            if ($orderProps['CODE'] == 'PHONE'):
                $arOrderProps['ORDER_ID'] = $orderProps['ORDER_ID'];
                $arOrderProps['PHONE'] = $orderProps['VALUE'];
            elseif ($orderProps['CODE'] == 'EMAIL'):
                $arOrderProps['EMAIL'] = $orderProps['VALUE'];
            elseif ($orderProps['CODE'] == 'FIO'):
                $arOrderProps['FIO'] = $orderProps['VALUE'];
            endif;
        endwhile;

        $el = new CIBlockElement;
        //$arOrderProps['BILET_TO_EVENT'] = $event_id; //id соревнования, к которому есть привязка у билета

        $arLoadProductArray = Array(
            "IBLOCK_ID"      => 46,  //id инфоблока, в который записываются купленные билеты
            "PROPERTY_VALUES"=> $arOrderProps,
            "NAME"           => 'paid ticket',
            "ACTIVE"         => "Y",
        );
        //write2log($arLoadProductArray,$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        $el->Add($arLoadProductArray);
    }

    public static function createFreeTicket($arFields) {
        CModule::IncludeModule("iblock");

        $el = new CIBlockElement;
        $arLoadProductArray = array(
            "IBLOCK_ID" => 46,
            "PROPERTY_VALUES" => $arFields,
            "NAME" => "free ticket",
            "ACTIVE" => "Y"
        );

        $el->Add($arLoadProductArray);
    }

    // Проверка корзины на наличие билета; для каждого билета идет запись в ИБ
    public function createTicketInDB($orderId) {
        CModule::IncludeModule("sale");
        CModule::IncludeModule("iblock");
        //write2log('зашли в createTicketInDB',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        //write2log($orderId,$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        $arBasketItems = array();
        $dbBasketItems = CSaleBasket::GetList(
            array(
                "NAME" => "ASC",
                "ID" => "ASC"
            ),
            array(
                "LID" => 's1',
                "ORDER_ID" => $orderId
            ),
            false,
            false,
            array("ID", "NAME", "PRODUCT_ID", "QUANTITY")
        );
        while ($arItems = $dbBasketItems->Fetch())
        {
            //if (strlen($arItems["CALLBACK_FUNC"]) > 0) // не помню зачем эта проверка
            //{
                 // проверка возможного торгового предложения
                $mxResult = CCatalogSku::GetProductInfo($arItems["PRODUCT_ID"]);
                if (is_array($mxResult)) { // если product_id оказался айди торгового предложения
                    $arItems["SKU_ID"] = $arItems["PRODUCT_ID"];
                    $arItems["PRODUCT_ID"] = $mxResult['ID'];
                } else {
                    CSaleBasket::UpdatePrice(
                        $arItems["ID"],
                        $arItems["NAME"],
                        $arItems["PRODUCT_ID"],
                        $arItems["QUANTITY"]
                    );
                }


                //$arItems = CSaleBasket::GetByID($arItems["ID"]);
            //}
            $arBasketItems[] = $arItems;
        }
        //write2log('Список товаров в корзине',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        //write2log($arBasketItems,$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        foreach ($arBasketItems as $key => $arBI) {
            //continue;
            //$res = CIBlockElement::GetProperty(4,$arBI['PRODUCT_ID'],Array("sort"=>"asc"),array("CODE"=>"BILET_TO_EVENT")); //4 iblock_id магазина
            $res = CIBlockElement::GetList(array(), array("IBLOCK_ID" => "4", "ID" => $arBI['PRODUCT_ID']), false, false, array("ID", "IBLOCK_ID", "IBLOCK_SECTION_ID")); //4 iblock_id магазина
            while($ob = $res->Fetch()) {
            //write2log($ob,$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
                //if (!empty($ob['VALUE'])) { //эта строка была для getproperty
                    //write2log('прошли проверку на существование привязки к соревнованию',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
                    if($ob['IBLOCK_SECTION_ID'] == '1101') { //1101 секция с билетами в магазине 
                        for ($i = 0; $i < $arBI['QUANTITY']; $i++) {
                            //write2log("кол-во билетов с привязкой и айди соревнования",$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
                            //write2log($arBI['QUANTITY'],$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
                            //write2log($ob['VALUE'],$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
                            //write2log($ob,$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
                            self::createTicket($orderId/*, $ob['VALUE']*/); //вторым параметром передаём id соревнования, к которому есть привязка у билета
                        }
                    }
                //}
            }
        }
    }

    // Проверка оплаты заказа;  вызов ф-и создания элемента
    /*public function onOrderPaid($orderId, $orderFields, $orderData, $isNew)
    {   //write2log('зашли в onOrderPaid1');
        if($isNew)
        {
            if ($orderFields['PAYED'] == Y) {
                //write2log('запускаем машину создания');
                self::createTicketInDB($orderId);
            }
        }
    }*/

    // Проверка оплаты заказа;  вызов ф-и создания элемента
    public function onOrderPaidUpdate($ID, $arFields)
    {
        GLOBAL $USER;
        //write2log('заходим в ф-ю обновления заказа',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        CModule::IncludeModule("sale");
        $arOrder = CSaleOrder::GetByID($ID);
        //write2log($arOrder['PAYED'], $_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        //write2log($arFields['PAYED'], $_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        if ((($arOrder['PAYED'] == 'N') && ($arFields['PAYED'] == 'Y'))
            || ( $USER->IsAdmin() && isset($_GET['PAYMENT_DEBUG']))
        ) {
            //write2log('всё получилось',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
            //write2log('запускаем машину создания',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
            //self::createTicketInDB($ID);
            file_get_contents("http".(($_SERVER['HTTPS']=='on')?"s":"")."://".$_SERVER['HTTP_HOST']."/scripts/pdfTicket/createTicketInDB.php?key=auh19zz0&ID=".$ID);
        }
    }

    // Отправка эмейла (1 элемент = 1 письмо)
    public function sendEmailTicketAccess($arFields) {
        //write2log('зашли в sendEmailTicketAccess',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        CModule::IncludeModule("iblock");
        CModule::IncludeModule("mail");

        $el_props = array();
        $el_props['FIO'] = $arFields['PROPERTY_VALUES']['FIO'];
        $el_props['EMAIL'] = $arFields['PROPERTY_VALUES']['EMAIL'];


        $arSelect = Array("ID", "NAME", "ACTIVE_FROM", 'DATE_ACTIVE_TO', 'PROPERTY_TIME', 'PROPERTY_CITY', 'PROPERTY_TICKET_FROM_SHOP');
        $arFilter = Array("IBLOCK_ID"=> 41, "ID"=>$arFields['PROPERTY_VALUES']['BILET_TO_EVENT']); // 41 iblock_id мероприятий (даты мероприятия)
        $res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
        while($ob = $res->Fetch()) {
            $el_props['EVENT_NAME'] = $ob['NAME'];
            $el_props['EVENT_DATE'] = $ob['DATE_ACTIVE_TO'].' '.$ob['PROPERTY_TIME_VALUE'];
            $el_props['EVENT_PLACE'] = $ob['NAME'];
            $el_props['ID_EVENT_PLACE'] = $ob['ID'];
        }
        $el_props['TICKET_NUMBER'] = $arFields['NAME'];

        //write2log($el_props,$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        if(!$_SERVER['DOCUMENT_ROOT']) $_SERVER['DOCUMENT_ROOT'] = '/home/inno/web/inno-implant.ru/public_html';
        //============================================
        require_once($_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php');
        // Получаю Название и описание соревнования, номер билета
        $el = array();
        $arSelect = Array("ID", "NAME", 'PROPERTY_TICKET_DESCRIPTION');
        $arFilter = Array("IBLOCK_ID"=> 40, "ACTIVE"=>"Y", "PROPERTY_DATE" => $el_props['ID_EVENT_PLACE']); // 40 iblock_id мероприятий (тип мероприятия)
        $res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
        while($ob = $res->Fetch()) {
            $el['EVENT_NAME'] = $ob['NAME'];
            $el_props['EVENT_NAME'] = $ob['NAME'];
            $el['TICKET_DESC'] = $ob['PROPERTY_TICKET_DESCRIPTION_VALUE']["TEXT"];
        }
        $res2 = CIBlockElement::GetList(Array("TIMESTAMP_X"=>"DESC"), array("IBLOCK_ID"=>46, "ACTIVE"=>"Y"),false, false, Array("ID", "NAME"));
        while ($ob2 = $res2->Fetch()) {
            $el['TICKET_NUMBER'] = $ob2['NAME'];
            break;
        }
        // Генерируем QR код
        require_once($_SERVER['DOCUMENT_ROOT'] . '/scripts/phpqrcode/qrlib.php');
        $PNG_TEMP_DIR = $_SERVER['DOCUMENT_ROOT'].'/scripts/pdfTicket/temp/';
        if (!file_exists($PNG_TEMP_DIR))
            mkdir($PNG_TEMP_DIR);
        $DATA_TO_QR = 'http://inno-implant.ru/ticket-process/?ticket='.$el['TICKET_NUMBER'];
        $filename = $PNG_TEMP_DIR.'qrcode.png';
        QRcode::png($DATA_TO_QR, $filename, 'H', 10, 2);
        //write2log('qr',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');

        // Генеририруем и сохраняем штрих-код в png
        $barcode = file_get_contents('http://inno-implant.ru/scripts/pdfTicket/barcode.php?ticket='.$el['TICKET_NUMBER']);
        file_put_contents($_SERVER['DOCUMENT_ROOT'].'/scripts/pdfTicket/temp/barcode.png', $barcode);
        //write2log('штрих',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');

        // Создаём экземпляр класса:
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8', // кодировка (по умолчанию UTF-8)
            'format' => 'A4', // - формат документа
            'orientation' => 'P' // - альбомная ориентация
        ]);
        //write2log('создали элемент пдф',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');

        // Заголовок PDF
        $mpdf->SetTitle('Билет №'.$el['TICKET_NUMBER']);

        $html = '
            <div class="pdf_wrapper">
                <header class="pdf_header">
                    <table class="pdf_table">
                        <tr>
                            <td><span class="pdf_logo"><img src="'.$_SERVER['DOCUMENT_ROOT'].'/img/logo.png" class="pdf_logo_img"></span></td>
                            <td rowspan="2"><span class="pdf_qr"><img src="'.$_SERVER['DOCUMENT_ROOT'].'/scripts/pdfTicket/temp/qrcode.png" class="pdf_qr_img"></span></td>
                            <td rowspan="2"><span class="pdf_barcode"><img src="'.$_SERVER['DOCUMENT_ROOT'].'/scripts/pdfTicket/temp/barcode.png" class="pdf_barcode_img"></span></td>
                        </tr>
                        <tr>
                            <td><a href="http://inno-implant.ru/"><span class="pdf_logo_link">inno-implant.ru</span></a></td>
                        </tr>
                    </table>
                </header>
                <div class="pdf_hr"></div>
                <body>
                    <article class="pdf_article">
                        <h1>Электронный билет №'.$el['TICKET_NUMBER'].' на '.$el['EVENT_NAME'].'</h1>
                        '.$el['TICKET_DESC'].'
                    </article>
                </body>
            </div>
            ';

        // подключаем стили
        // подключаем файл стилей
        $stylesheet = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/scripts/pdfTicket/style.css');
        $mpdf->WriteHTML($stylesheet,1);
        // генерируем сам PDF
        $mpdf->WriteHTML($html,2);
        // сохраняем PDF в файл
        $mpdf->Output($_SERVER['DOCUMENT_ROOT'].'/scripts/pdfTicket/temp/ticket_'.$el["TICKET_NUMBER"].'.pdf','F');
        //write2log('наполнили и создали пдф',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
        //============================================
        $path_pdf = $_SERVER['DOCUMENT_ROOT'].'/scripts/pdfTicket/temp/ticket_'.$el["TICKET_NUMBER"].'.pdf';
        //if(1 || !isset($_GET['PAYMENT_DEBUG'])){
            CEvent::Send("SALE_TICKET_ACCESS", "s1", $el_props, N, 119, array("0" => $path_pdf));
        //}
        //write2log('отправили письмо',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');

    }

    // Переименование элемета в Иб Билеты после создания элемента
    public function renameElementTicket(&$arFields) {
        CModule::IncludeModule("iblock");
        if ($arFields['IBLOCK_ID'] == 46) {
            //write2log('зашли в renameElementTicket',$_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface///write2log.txt');
            $NAME = str_pad($arFields['ID'], 6, "0", STR_PAD_LEFT);   //Берётся как ID элемента инфоблока дополненый нулями сначала до 6 символов
            $RAND = str_pad(rand(0,9999999),7,"0",STR_PAD_LEFT);
            $arFields['NAME'] = $NAME.$RAND;

            $el = new CIBlockElement;
            $arLoadProductArray = Array(
                "NAME"           => $NAME.$RAND,
            );
            $res = $el->Update($arFields['ID'], $arLoadProductArray);
            self::sendEmailTicketAccess($arFields); //Вызываем ф-ю отправки письма
        }
    }


    //Добавляем в админку кнопку печати анкеты участника
    function OrderDetailAdminContextMenuShow(&$items){
        CModule::IncludeModule("main");
        $isSixIblock = $GLOBALS['APPLICATION']->GetCurPageParam();
        if (strpos($isSixIblock, '?IBLOCK_ID=6') !== false) // именно через жесткое сравнение
        {
            if ($_SERVER['REQUEST_METHOD']=='GET' && $GLOBALS['APPLICATION']->GetCurPage()=='/bitrix/admin/iblock_element_edit.php' && $_REQUEST['ID']>0)
            {
                $items[] = array(
                    "TEXT"=>"Печать анкеты",
                    "LINK"=>"https://nbcpro.ru/scripts/pdfTicket/generateTicket_member.php?member_id=".$_REQUEST['ID'],
                    "LINK_PARAM"=>"target='_blank'",
                    "TITLE"=>"Печать анкеты",
                    "ICON"=>"adm-btn",
                );
            }
            if ($_SERVER['REQUEST_METHOD']=='GET' && $GLOBALS['APPLICATION']->GetCurPage()=='/bitrix/admin/iblock_element_edit.php' && $_REQUEST['ID']>0)
            {
                $items[] = array(
                    "TEXT"=>"Печать всех анкет",
                    "LINK"=>"https://nbcpro.ru/scripts/pdfTicket/generateTicket_all_members.php?member_id=".$_REQUEST['ID'],
                    "LINK_PARAM"=>"target='_blank'",
                    "TITLE"=>"Печать всех анкет",
                    "ICON"=>"adm-btn",
                );
            }
        }
    }
}