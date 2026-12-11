<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

global $USER, $DB;
CModule::IncludeModule("iblock");

// Код поля
$fcode = $arParams['UF_FIELD_CODE'];

// Для события
$GLOBALS['ORDER_COUNT_VARIABLE'] = $fcode;


if($USER->IsAuthorized()){

	/*
	 * Инициализация сессии
	 */
	/*if(empty($_SESSION[$fcode])){
		$user = $USER->GetByID($USER->GetID())->Fetch();
		$_SESSION[$fcode] = $user[$fcode];

		if(empty($_SESSION[$fcode])){
			$_SESSION[$fcode] = $this->updateCounter($USER->GetID(), $fcode);
		}
	}

	if(empty($_SESSION[$fcode])){
		return;
	}*/

	$user = $USER->GetByID($USER->GetID())->Fetch();
	$lastOrderId = $user[$fcode];

	if($lastOrderId == ""){
		$lastOrderId = $this->updateCounter($USER->GetID(), $fcode);
	}

	if(empty($lastOrderId)){
		return;
	}


	/*
	 * Сверим количество заказов после показа модалки
	 */
	$q = "SELECT COUNT(ID) as `count` FROM b_sale_order WHERE USER_ID = ".$USER->GetID()." AND ID <= ".$lastOrderId;
	$row = $DB->Query($q)->Fetch();
	$countBefore = $row['count'];


	$q = "SELECT COUNT(ID) as `count` FROM b_sale_order WHERE USER_ID = ".$USER->GetID();
	$row = $DB->Query($q)->Fetch();
	$countNow = $row['count'];
	$diff = $countNow - $countBefore;



	if($diff >= $arParams['COUNT']){

		if(!empty($_POST['reviews_order'])){

			/*
			 * Отправка письма
			 */
			$answer = $_POST['reviews_order']['answer'] == 1 ? 'Да, ошибки были': "Нет, ошибок не было";

			$arUser = CUser::GetByID($USER->GetID())->Fetch();

			$html = "<p>Пользователь: [".$arUser['ID']."] ".$arUser['NAME']." ".$arUser['LAST_NAME']." ".$arUser['EMAIL']."</p>";
			$html .= "<p>Были ли ошибки с заказами за последнее время? <br> <i>".$answer."</i></p>";
			if($_POST['reviews_order']['answer'] == 1)
			{
				$html .= "<p>Вопросы на которые ответил пользователь:</p>";
				if(!empty($_POST['questions'])){
					$html .= "<ul>";
					foreach ($_POST['questions'] as $key => $value) {
						$q = CIBlockElement::GetByID($key)->Fetch();

						if($value == 1){
							$html .= "<li>".$q['NAME']."<br> <i>Да"."</i></li>";
						}
						else if(!empty($value)){
							$html .= "<li>".$q['NAME']."<br> <i>".$value."</i></li>";
						}
						else{
							$html .= "<li>".$q['NAME']."<br> <i>Нет"."</i></li>";
						}
					}
					$html .= "</ul>";
				}

				if($_POST['reviews_order']['comment']){
					$html .= "<p>Комментарий: ".$_POST['reviews_order']['comment']."</p>";
				}
			}
			CEvent::Send("POST_TMP_EVENT", SITE_ID, array('HTML'=>$html), 'N', $arParams['POST_TMP_ID']);

			// Обнулим счётик
			$this->updateCounter($USER->GetID(), $fcode);
			unset($_SESSION[$fcode]);

			return false;
		}
		else{
			$arResult['QUESTIONS'] = array();

			$filter = array(
				"IBLOCK_ID" => $arParams['IBLOCK_ID'],
				"ACTIVE" => "Y",
			);
			$res = CIBlockElement::GetList(array(), $filter);
			while($obres = $res->GetNextElement()){
				$row = $obres->GetFields();
				$row['PROPERTIES'] = $obres->GetProperties();
				$arResult['QUESTIONS'][] = $row;
			}

			$this->IncludeComponentTemplate();
		}
	}

	/*
	 * Обновление счётчика заказов
	 */
	/*AddEventHandler("sale", "OnOrderAdd", "reviewsOrder_OnOrderAdd");
	function reviewsOrder_OnOrderAdd($ID, $arFields)
	{
		global $USER;
		$user = $USER->GetByID($USER->GetID())->Fetch();
		$count = intval($user[$GLOBALS['ORDER_COUNT_VARIABLE']]) + 1;

		$obUser = new CUser;
		$arFields = array($GLOBALS['ORDER_COUNT_VARIABLE'] => $count);

		$res = $obUser->Update(CUser::GetID(), array($GLOBALS['ORDER_COUNT_VARIABLE'] => $count));
		$_SESSION[$GLOBALS['ORDER_COUNT_VARIABLE']] = $count;
	}*/
}
