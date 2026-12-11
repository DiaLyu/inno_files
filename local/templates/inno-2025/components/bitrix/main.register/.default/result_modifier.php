<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

$rsSpecialization = CUserFieldEnum::GetList(array(), array(
    "USER_FIELD_ID" => $arResult["USER_PROPERTIES"]["DATA"]["UF_SPECIALIZATION"]["ID"],
));
$arSpecValues = array();
while($arSpecialization = $rsSpecialization->GetNext()){
  $arSpecValues[] = $arSpecialization;
}
$arResult["USER_PROPERTIES"]["DATA"]["UF_SPECIALIZATION"]["VALUES"] = $arSpecValues;

if($arResult['VALUES']['UF_JUR_TYPE'] == 1){
	$arResult['Juridical'] = true;
}
else{
	$arResult['Juridical'] = false;
}
?>