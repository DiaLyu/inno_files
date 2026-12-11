<?
CModule::IncludeModule("iblock");
$arGroups = CUser::GetUserGroup($USER->GetID());
if($USER->IsAdmin() || in_array(104,$arGroups)){
    $arFilter1 = Array("IBLOCK_ID"=>40);
}
else if($arParams['ARCHIVE'] != 'Y') {
    $arFilter1 = Array("IBLOCK_ID"=>40, "ACTIVE_DATE"=>"Y", "ACTIVE"=>"Y");

}else{
    $arFilter1 = Array("IBLOCK_ID"=>40,  "ACTIVE"=>"Y");
}
$res = CIBlockElement::GetList(Array('SORT'=>'ASC'), $arFilter1);
while($ob = $res->GetNextElement())
{
	$tmp = $ob->GetFields();
	$tmp['PROP'] = $ob->GetProperties();
	$tmp['PREVIEW_PICTURE'] = MakeImage($tmp['PREVIEW_PICTURE']);
    $arGroups = CUser::GetUserGroup($USER->GetID());
    if($USER->IsAdmin() || in_array(104,$arGroups)){
        $arFilter2 = Array("IBLOCK_ID" => 41, 'ID' => $tmp['PROP']['DATE']['VALUE']);

    }
    else if($arParams['ARCHIVE'] != 'Y') {
        $arFilter2 = Array("IBLOCK_ID" => 41, "ACTIVE_DATE" => "Y", "ACTIVE" => "Y", 'ID' => $tmp['PROP']['DATE']['VALUE']);
    }else{
        $arFilter2 = Array("IBLOCK_ID" => 41, "<DATE_ACTIVE_TO"=>ConvertTimeStamp(time(),"FULL"), "ACTIVE" => "Y", 'ID' => $tmp['PROP']['DATE']['VALUE']);

    }

	$resDate = CIBlockElement::GetList(Array('active_to'=>'ASC'), $arFilter2);
	while($ob2 = $resDate->GetNextElement())
	{
		$elemen = $ob2->GetFields();
		$elemen['PROP'] = $ob2->GetProperties();
		$tmp['ELEMENT'][] = $elemen;
	}

	if(!empty($tmp['ELEMENT']))
		$arResult['ITEMS'][$tmp['ID']] = $tmp;
}

if($_POST['event_id'])
{
	$GLOBALS['APPLICATION']->RestartBuffer();

	foreach ($arResult['ITEMS'][$_POST['event_id']]['ELEMENT'] as $key => $value)
	{
		//if($value['PROP']['GROUP_FULL']['VALUE'] != 'Y')
		{
			$arResult['date'][] = array('id'=>$value['ID'],'name'=> date('d',strtotime($value['ACTIVE_TO'])).' '.strftime_rus('%B2', strtotime($value['ACTIVE_TO'])).' '.date('Y',strtotime($value['ACTIVE_TO'])).' г. '.$value['PROP']['CITY']['VALUE'],'group_full'=>$value['PROP']['GROUP_FULL']['VALUE']);
		}
	}
	$this->includeComponentTemplate('modal');
	exit();
}
elseif($_POST['EVENTS']['CITY'])
{
    if($_POST['EVENTS']['COST'] == 'Бесплатно' && $_POST['EVENTS']['MAKE_PDF']) { //Если мероприятие бесплатное, то сразу создаём билет (если проставлена галочка в админке создавать pdf)
        $props = array(
            'FIO' => $_POST['EVENTS']['FIO'],
            'PHONE' => $_POST['EVENTS']['PHONE'],
            'EMAIL' => $_POST['EVENTS']['EMAIL'],
            'BILET_TO_EVENT' => $_POST['EVENTS']['CITY']
        );
        $DevinsightTicket = new DevinsightTicket();
        \DevinsightTicket::createFreeTicket($props);
    } else { //если платное, то добавляем торговое предложение в корзину и затем перенаправляем туда
        Add2BasketByProductID(
            $_POST['ticket_type'],
            1,
            array(),
            array()
        );
    }

    unset($_SESSION["EVENTS"]);
    $_SESSION["EVENTS"] = $_POST["EVENTS"];

	$GLOBALS['APPLICATION']->RestartBuffer();


	$resDate = CIBlockElement::GetList(Array('active_to'=>'ASC'), Array("IBLOCK_ID"=>41,'ID'=>$_POST['EVENTS']['CITY']));
	while($ob = $resDate->GetNextElement())
	{
		$elemen = $ob->GetFields();
		$elemen['PROP'] = $ob->GetProperties();
	}

    $el = new CIBlockElement;
	$html  = '<p>Дата мероприятия:'.date('d',strtotime($elemen['ACTIVE_TO'])).' '.strftime_rus('%B2', strtotime($value['ACTIVE_TO'])).' '.date('Y',strtotime($elemen['ACTIVE_TO'])).'</p>';
	$html  = '<p>Адрес мероприятия:'.$elemen['NAME'].'</p>';

	$html .= '<p>ФИО:'.$_POST['EVENTS']['FIO'].'</p>';
	$html .= '<p>Телефон:'.$_POST['EVENTS']['PHONE'].'</p>';
	$html .= '<p>Email:'.$_POST['EVENTS']['EMAIL'].'</p>';

	$arField = Array(
	 	"IBLOCK_ID"      	=> 20,  // ИБ заявок
	  	"NAME"           	=> "Заявка на мероприятие: ".$elemen['NAME'],
	  	"PREVIEW_TEXT"   	=> $html,
	  	"PREVIEW_TEXT_TYPE" => 'html'
	);

	$_POST['EVENTS']['EVENT_NAME'] = $arResult['ITEMS'][$_POST['EVENTS']['ID']]['NAME'];
	$_POST['EVENTS']['DATE'] = $elemen['ACTIVE_TO'];
	$_POST['EVENTS']['ADDRESS'] = $elemen['NAME'];
	$_POST['EVENTS']['TIME'] = $elemen['PROP']['TIME']['VALUE'];
	$_POST['EVENTS']['INFO'] = htmlspecialchars_decode($arResult['ITEMS'][$_POST['EVENTS']['ID']]['PROP']['INFO']['VALUE']);

	if($ID = $el->Add($arField))
	{
		CEvent::Send("EVENTS", 's1', $_POST['EVENTS'],'N',107);
		//CEvent::Send("EVENTS", 's1', $_POST['EVENTS'],'N',108); в классе DevinsightTicket отправляется 119
	}

	exit();
}

$this->includeComponentTemplate();
