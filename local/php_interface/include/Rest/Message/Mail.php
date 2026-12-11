<?php namespace Rest\Message;

use Inno\Main\Entity\AddressTable;

/**
 * Класс для работы с почтой
 */
class Mail{
    static $arOrder = [];

    public static function OnBeforeEventSend(&$arFields, &$arTemplate)
    {
        $prop = \CSaleOrderPropsValue::GetList(
            array("ID" => "DESC"),
            array("ORDER_ID" =>$arFields['ORDER_ID'],'CODE'=>'NUM_ONE_C')
        )->Fetch();
        $arFields['NUM_ONE_C'] = $prop['VALUE'];

        if($arTemplate['ID'] == 34) // Для отмены заказа передаём компанию
        {
            $arOrder = \CSaleOrder::GetByID($arFields['ORDER_ID']);
            $db_props = \CSaleOrderPropsValue::GetOrderProps($arFields['ORDER_ID']);
            $arGroup = array();
            while ($arProps = $db_props->Fetch()) {
                $arGroup[$arProps['CODE']] = $arProps['VALUE'];
            }
            //если заказ был создан физ лицом, клиентом дистрибьютера, то передаём название дистрибьютера
            if($arOrder['PERSON_TYPE_ID'] == 1){
                $arFields['COMPANY'] = 'ФИО: '.$arGroup['FIO'];
            }
            elseif($arOrder['PERSON_TYPE_ID'] == 2){
                $arFields['COMPANY'] = 'Название компании: '.$arGroup['COMPANY'];
            }
            if($distributor = isDistributor($arOrder['USER_ID'])){
                $arFields['COMPANY'] .= '<br/>Дистрибьютор: '.$distributor['NAME'];
            }

            if(empty($arFields['COMPANY'])){
                $arFields['COMPANY'] = '';
            }

            // Обработка отмены заказа клиентом дистрибьютора
            $arFields['EMAIL_DEALER'] = '';
            if($arDistributor = getDistributor()) {
                //$arFields['EMAIL'] .= ", ".$arDistributor['USER']['EMAIL'];
                $arFields['EMAIL_DEALER'] = $arDistributor['USER']['EMAIL'];
                $arFields['BY_CLIENT'] = 'клиентом дистрибьютора';
            }

        }

        // Добавляем способ оплаты при создании нового заказа
        if($arTemplate['ID'] == 33)
        {
            $arOrder = \CSaleOrder::GetByID($arFields['ORDER_ID']);
            $PAY_SYSTEM_ID = $arOrder['PAY_SYSTEM_ID'];
            if ($arPaySys = \CSalePaySystem::GetByID($PAY_SYSTEM_ID))
            {
                $arFields['PAY_SYSTEM'] = $arPaySys["NAME"];
            }

            $arFields['DISTRIBUTOR_EMAIL'] = '';
        }

        //Добавляем телефон в шаблон о новом заказе и счет по заказу
        if($arTemplate['ID'] == 112 || $arTemplate['ID'] == 33){
            $db_props = \CSaleOrderPropsValue::GetOrderProps($arFields['ORDER_ID']);
            $arGroup = array();
            while ($arProps = $db_props->Fetch()){
                if ($arProps['TYPE'] == 'SELECT') {
                    // Для свойства типа список получаем значение
                    $val = \CSaleOrderPropsVariant::GetByValue($arProps['PROP_ID'], $arProps['VALUE']);
                    $arGroup[$arProps['CODE']] = $val['NAME'];
                } else {
                    $arGroup[$arProps['CODE']] = $arProps['VALUE'];
                }
            }
            $arFields['PHONE'] = $arGroup['PHONE'];
            if(!empty($arGroup['DATE_DELIVERY'])){
                $arFields['DATE_DELIVERY'] = '
					<tr style="text-align: left;">
                        <td width="50"></td>
						<td width="200" style="padding: 5px 0px 15px;">
						 К КАКОМУ ЧИСЛУ ПРОИЗВЕСТИ ДОСТАВКУ: 
						</td>
						<td style="padding: 5px 0 15px;">
							 ' . $arGroup['DATE_DELIVERY'] . '
						</td>
					</tr>
				';
            } else {
                $arFields['DATE_DELIVERY'] = '';
            }

            if(!empty($arGroup['DELIVERY_INTERVAL'])){
                //Преобразуем временной интервал
                $arFields['DELIVERY_INTERVAL'] = '
								<tr style="text-align: left;">
                                    <td width="50"></td>
									<td width="200" style="padding: 5px 0px 15px;">
										ВРЕМЕННОЙ ИНТЕРВАЛ ДОСТАВКИ: 
									</td>
									<td style="padding: 5px 0 15px;">
										' . $arGroup['DELIVERY_INTERVAL'] . '
									</td>
								</tr>
							';
            } else {
                $arFields['DELIVERY_INTERVAL'] = '';
            }

            if(!empty($arGroup['ADDRESS_NAME'])){
                $arFields['ADDRESS_NAME'] = $arGroup['ADDRESS_NAME'];
            }
        }

        if($arTemplate['ID'] == 36) // Шаблон заказ оплачен
        {
            \CModule::IncludeModule("sale");
            $arOrder = \CSaleOrder::GetByID($arFields['ORDER_ID']);
            $arFields['PAY_VOUCHER_NUM'] = $arOrder['PAY_VOUCHER_NUM']; //Номер документа оплаты из 1с
            $arFields['PAY_VOUCHER_DATE'] = $arOrder['PAY_VOUCHER_DATE']; //Номер документа оплаты из 1с
            $arFields['SUM_PAID'] = number_format($arOrder['SUM_PAID'], 2, '.', '') . ' ₽'; //Сумма оплаты из 1с
            $db_props = \CSaleOrderPropsValue::GetOrderProps($arFields['ORDER_ID']);
            $arGroup = array();
            while ($arProps = $db_props->Fetch()){
                $arGroup[$arProps['CODE']] = $arProps['VALUE'];
            }
            if(empty($arGroup['COMPANY'])){
                $arFields['COMPANY'] =  $arGroup['NAME_FOR_1C'];
            }
            else{
                $arFields['COMPANY'] =  $arGroup['COMPANY'];
            }
            $arFields['NUM_ONE_C'] =  $arGroup['NUM_ONE_C'];
            $arFields['DATE_ONE_C'] =  $arGroup['DATE_ONE_C'];
            if(!empty($arGroup['DATE_ONE_C']) && !empty($arGroup['NUM_ONE_C'])) {
                $arFields['1C_INFO'] = 'Счет №'.$arGroup['NUM_ONE_C'].' от '.$arGroup['DATE_ONE_C'].', ';
            }

            if($arOrder['PAYED'] == 'Y' && ($arOrder['PAY_SYSTEM_ID'] == 13 || $arOrder['PAY_SYSTEM_ID'] == 21 )) /* && empty(self::$arOrder[$arFields['ORDER_ID']])*/
            {
                self::$arOrder[$ID] = $ID; //Поставил чтобы не шло событие SALE_ORDER_PAID если мы оплатили картой
                $db_props = \CSaleOrderPropsValue::GetOrderProps($arFields['ORDER_ID']);
                $arGroup = array();
                while ($arProps = $db_props->Fetch()){
                    $arGroup[$arProps['CODE']] = $arProps['VALUE'];
                }
                if(empty($arGroup['COMPANY'])){
                    $arFields['COMPANY'] =  $arGroup['NAME_FOR_1C'];
                }
                else{
                    $arFields['COMPANY'] =  $arGroup['COMPANY'];
                }

                \CEvent::Send("SALE_NEW_ORDER_CARD", 's1', array(
                    'ORDER_ID'=>$arOrder['ID'],
                    'ORDER_DATE'=>$arOrder['DATE_INSERT'],
                    'SUM_PAID'=>$arOrder['SUM_PAID'],
                    'COMPANY' => $arFields['COMPANY'],
                ),'N','94');
                $arTemplate['EMAIL'] = '';
                $arTemplate = array();
                self::$arOrder[$arFields['ORDER_ID']] =  $arFields['ORDER_ID'];
            }
            elseif(empty(self::$arOrder[$arFields['ORDER_ID']]))
            {
                self::$arOrder[$arFields['ORDER_ID']] = $arFields['ORDER_ID'];
            }
            else{
                $arTemplate['EMAIL'] = '';
                $arTemplate = array();
            }


        }

        //Я бы убрал это Порно, Вроде бы  только один шаблон исползуется. Но не уверен до конца. MI
        // если у пользователя есть свойство ADDITIONAL_EMAIL
        if($arTemplate['ID'] == 95 || $arTemplate['ID'] == 33 || $arTemplate['ID'] == 112 /* || $arTemplate['ID'] == 97*/)
        {

            $rsUser = \CUser::GetList(
                $userBy,
                $userOrder,
                array('EMAIL' => $arFields['EMAIL']),
                array('SELECT'=> array('UF_*'))
            );

            $resProp = \CSaleOrderPropsValue::GetList(
                array("ID" => "DESC"),
                array("ORDER_ID" =>$arFields['ORDER_ID'],'CODE'=>array('LOCATION','STREET','HOUSE','OFFICE'))
            );
            while ($result = $resProp->Fetch())
            {
                if($result['CODE'] == 'LOCATION')
                {
                    $arLocs = \CSaleLocation::GetByID($result['VALUE']);
                    $result['VALUE'] = $arLocs["COUNTRY_NAME"]." - ".$arLocs["CITY_NAME"];
                }

                $arFields[$result['CODE']] = $result['VALUE'];
            }


            //Вставка МИ - получаем данные от заказа
            $db_props2 = \CSaleOrderPropsValue::GetOrderProps($arFields['ORDER_ID']);
            $arGroup2 = array();
            while ($arProps2 = $db_props2->Fetch()) {
                $arGroup2[$arProps2['CODE']] = $arProps2['VALUE'];
            }

            $arUser = $rsUser->Fetch();

            $tmp[] = $arFields['EMAIL'];

            if(isset($arGroup2['EMAIL']) && !empty($arGroup2['EMAIL'])){
                $tmp[]=$arGroup2['EMAIL'];
            }

            foreach ($arUser['UF_ADDITIONAL_EMAIL'] as $key => $value){
                $tmp[] = $value;
            }

            $tmp=array_unique($tmp);
            $arFields['EMAIL'] = implode(',',$tmp);

        }

        // Отправка письма менеджеру пользователя
        $arUserFields = \CUser::GetByID($arOrder['USER_ID'])->Fetch();
        if(!empty($arUserFields['UF_MANAGER_EMAIL'])){
            $arFields['MANAGER_EMAIL'] = $arUserFields['UF_MANAGER_EMAIL'] . ', logistic@inno-implant.ru';
        }else{
            $arFields['MANAGER_EMAIL'] = 'info@inno-implant.ru, logistic@inno-implant.ru';
        }

        $orderCreatorID = $arOrder['CREATED_BY'];

        if(isUserByDistributor($orderCreatorID)) {
            $orderCreator = \CUser::GetByID($orderCreatorID)->Fetch();
            $arFields['EMAIL'] = $orderCreator['EMAIL'];
            $dist = getDistributor($orderCreatorID);
            $text ='<table class="distrb">
                  <tbody>
                    <tr>
                        <td colspan="2" style="width: 100%; padding-bottom: 20px;">
                            Благодарим за заказ, Ваш заказ передан дистрибьютеру:
                        </td>
                    </tr>
                    <tr>
                        <td>Имя:</td>
                        <td>'.$dist["NAME"].'</td>
                    </tr>
                    <tr>
                        <td>Город:</td>
                        <td>'.$dist["PROPERTY_CITY_VALUE"].'</td>
                    </tr>
                    <tr>
                        <td>Адрес:</td>
                        <td>'.$dist["PROPERTY_ADDRESS_VALUE"].'</td>
                    </tr>
                    <tr>
                        <td>Телефон:</td>
                        <td>'.$dist["PROPERTY_PHONE_VALUE"].'</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding-top: 30px; padding-bottom: 20px;">
                            Дальнейшую информацию по оплате и доставке заказа Вы можете уточнить у дистрибьютера. В случае возникновения вопросов по заказу, пожалуйста свяжитесь с нами по телефону 8 800 707 303 7
                        </td>
                    </tr>
                    </tbody>
                </table>';

            if($arTemplate['ID'] == 33) //Если заказ был созданам клиентом дистрибьютора, отправим письмо дистрибьютору
            {
                $arFields['TABLE'] = $text;
                $arOrder = \CSaleOrder::GetByID($arFields['ORDER_ID']);

                if(!empty($dist['USER']['EMAIL'])) {
                    $arFields['DISTRIBUTOR_EMAIL'] = $dist['USER']['EMAIL'] . ', d.zubkov@inno-implant.ru, l.lebedeva@inno-implant.ru, m.kamnev@inno-implant.ru';
                }
                else {
                    $arFields['DISTRIBUTOR_EMAIL'] = 'd.zubkov@inno-implant.ru, l.lebedeva@inno-implant.ru, m.kamnev@inno-implant.ru';
                }
                if($arOrder['PERSON_TYPE_ID'] == 1) {
                    $propID = 3;
                }
                elseif($arOrder['PERSON_TYPE_ID'] == 2) {
                    $propID = 14;
                }
                $arPhone = \CSaleOrderPropsValue::GetList(
                    [],
                    ['ORDER_ID' => $arFields['ORDER_ID'], 'ORDER_PROPS_ID' => $propID]
                )->fetch();
                $arFields['PHONE'] = $arPhone['VALUE'];
            }

            if($arTemplate['ID'] == 117)
            {
                if(!empty($arGroup['DATE_DELIVERY'])){
                    $arFields['DATE_DELIVERY'] = '
						<tr style="text-align: left;">
                            <td width="50"></td>
							<td width="200" style="padding: 5px 0px 15px;">
							 К КАКОМУ ЧИСЛУ ПРОИЗВЕСТИ ДОСТАВКУ: 
							</td>
							<td style="padding: 5px 0 15px;">
								 ' . $arGroup['DATE_DELIVERY'] . '
							</td>
						</tr>
					';
                }

                if(!empty($arGroup['DELIVERY_INTERVAL'])){
                    //Преобразуем временной интервал
                    $arFields['DELIVERY_INTERVAL'] = '
									<tr style="text-align: left;">
                                        <td width="50"></td> 
										<td width="200" style="padding: 5px 0px 15px;">
											ВРЕМЕННОЙ ИНТЕРВАЛ ДОСТАВКИ: 
										</td>
										<td style="padding: 5px 0 15px;">
											' . $arGroup['DELIVERY_INTERVAL'] . '
										</td>
									</tr>
								';
                }
            }

            \CEvent::Send("SALE_NEW_ORDER_DISTRIBUTOR", 's1', $arFields, "N", 117);
        }

        $arFields['MAIN_PHONE'] = MAIN_PHONE;
    }

    public static function OnOrderNewSendEmailHendler($ID,&$eventName,&$arFields){
        \CModule::IncludeModule("sale");
        \CModule::IncludeModule("iblock");
        $dbBasketItems = \CSaleBasket::GetList(array("ID"=>"ASC"),
            array(
                "ORDER_ID" => $ID
            )
        );

        $str = ""; $i=1;
        while ($arItems = $dbBasketItems->Fetch())
        {
            $product = \CCatalogProduct::GetByID($arItems['PRODUCT_ID']);
            $res = \CIBlockElement::GetByID($arItems["PRODUCT_ID"]);
            if($ob = $res->GetNextElement())
            {
                $ar_res = $ob->GetFields();
                $ar_res['PROP'] = $ob->GetProperties();

                $price =  round($arItems['PRICE'],2);
                $sum = $arItems['QUANTITY']*$arItems['PRICE'];

                $arFields['ORDER_LIST'] = $str;

                if($arItems['DISCOUNT_PRICE'] > 0){
                    $discountPercent = round($arItems['DISCOUNT_PRICE'] / $arItems['BASE_PRICE'] * 100,1); // Округление до десятых
                    $discountString = ", Скидка ".$discountPercent."%";
                }
                else{
                    $discountString = '';
                }

                if($product['QUANTITY'] == 0){
                    $preorder = '<br/><span style="color:red;">Обращаем Ваше внимание, что данный товар поставляется под заказ</span>';
                }else{
                    $preorder = '';
                }

                $str .= '<tr>
              <td width="20">'.$i.'.</td>
              <td width="440">
                  <b>'.$ar_res['PROP']['CML2_ARTICLE']['VALUE'].'</b><br>
                  <span style="text-decoration: underline">'.$ar_res['NAME'].'</span><br>
                  Кол-во '.$arItems['QUANTITY'].'шт., Цена '.$price.'Р. '.$discountString.'
                  '.$preorder.'
              </td>
              <td>
                <div style="background-color: #1DB4B5; color: white; width: 190px; padding: 8px 0; text-align: center; float: right; ">Итого: '.$sum.'Р</div>
              </td>
          </tr>';
                //$arFields['ORDER_LIST'] .= '<li>'.$ar_res['PROP']['CML2_ARTICLE']['VALUE'].' '.$ar_res['NAME'].' цена '.($arItems['PRICE']*1).'р, количество '.$arItems['QUANTITY'].' шт '.', итого '.$arItems['QUANTITY']*$arItems['PRICE'].'р </li>';
                $i++;
            }
        }

        if ($str){
            $str = '<table width="680" style="text-align: left;margin: 0 auto">' . $str . '</table>';
        }

        $arFields['ORDER_LIST'] = $str;

        $arOrder = \CSaleOrder::GetByID($ID);

        if(!empty($arOrder['USER_DESCRIPTION'])){

            if(strpos($arOrder['USER_DESCRIPTION'],'|')){
                $arOrder['USER_DESCRIPTION'] = substr($arOrder['USER_DESCRIPTION'],0,strpos($arOrder['USER_DESCRIPTION'],"|"));
            }

            $arFields['COMMENT'] = '
                <tr style="text-align: left;">
                    <td width="50"></td>
                    <td width="200" style="padding: 5px 0px 15px;">
                       Комментарий:
                    </td>
                    <td style="padding: 5px 0 15px;">
                       '.htmlspecialchars_decode($arOrder["USER_DESCRIPTION"]).'
                    </td>
                </tr>
            ';
        }

        $res = \CSaleOrderPropsValue::GetList(array(), array("ORDER_ID" => $ID, "CODE" => "COMPANY"));
        if($row = $res->Fetch()){
            $arFields['COMPANY'] = $row['VALUE'];
            $arFields['COMPANY_TYPE'] = "Название компании";
        }
        else{

            $res = \CSaleOrderPropsValue::GetList(array(), array("ORDER_ID" => $ID, "CODE" => "FIO"));
            if($row = $res->Fetch()) {
                $arFields['COMPANY'] = $row['VALUE'];
            }else{
                //$arFields['COMPANY'] = "Физ. лицо";
                $arFields['COMPANY'] = ""; // Отменили в задаче https://tracker.devinsight.ru/issues/2025

            }
            $arFields['COMPANY_TYPE'] = "ФИО получателя";
        }

        $order = \Bitrix\Sale\Order::load($ID);
        $delivId = $order->getField("DELIVERY_ID");
        $deliv = \Bitrix\Sale\Delivery\Services\Manager::getById($delivId);
        $arFields['DELIVERY_NAME'] = $deliv['NAME'];

        if ($delivId == 1){
            $arFields['ADDRESS_NAME'] = '';
        } else {
            $resultGetList = AddressTable::getList([
                'filter' => ['user_id' => $order->getField("USER_ID"), 'is_used' => true]
            ]);
            $addressStr = '';
            if ($resultGetList->getSelectedRowsCount() > 0) {
                $address = $resultGetList->fetch();

                $addressStr .= ($address['address'] ?? '');
                $addressStr .= ', подъезд - ' . ($address['porch'] ?? '');
                $addressStr .= ', офис/квартира - ' . ($address['flat'] ?? '');
            }

            $arFields['ADDRESS_ROW'] = '<tr style="text-align: left;">
                <td width="50"></td>
				<td width="200" style="padding: 5px 0px 15px;">
					 Адрес доставки:
				</td>
				<td style="padding: 5px 0 15px;">
					 ' . trim($addressStr) . '
				</td>
			</tr>';
        }
    }

}