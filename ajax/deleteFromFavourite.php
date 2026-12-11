<? require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");


	global $USER;
	$rsUser = $USER->GetByID($USER->GetID());
	$arUser = $rsUser->Fetch();
	$arFav = $arUser["UF_FAVOURITE_OFFERS"];

	foreach($arFav as $key=>$val)
		if($val == $_POST["id"])
			unset($arFav[$key]);

	$fields = Array(
		"UF_FAVOURITE_OFFERS" => $arFav
	);
	if($USER->Update($USER->GetID(), $fields))
		echo "ok";
	else
		echo "error";


?>
