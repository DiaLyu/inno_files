<?
define("NEED_AUTH", true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
$APPLICATION->SetTitle("Ваш персональный менеджер");
?>
<?
$arUser = CUser::GetByID($USER->GetID())->Fetch();
if(
    !empty($arUser['UF_MANAGER_NAME'])
    &&!empty($arUser['UF_MANAGER_PHONE'])
    &&!empty($arUser['UF_MANAGER_EMAIL'])
){
    ?>
    Имя: <b><?=$arUser['UF_MANAGER_NAME']?></b><br/>
    Телефон: <a href="tel:<?=$arUser['UF_MANAGER_PHONE']?>"><b><?=$arUser['UF_MANAGER_PHONE']?></b></a><br/>
    E-mail: <a href="mailto:<?=$arUser['UF_MANAGER_EMAIL']?>"><b><?=$arUser['UF_MANAGER_EMAIL']?></b></a><br/>

    <?
}
else if($arDistributor = isUserByDistributor()){
    ?>
    Название компании: <b><?=$arDistributor['NAME']?></b><br/>
    Телефон: <a href="tel:<?=$arDistributor['PROPERTY_PHONE_VALUE']?>"><b><?=$arDistributor['PROPERTY_PHONE_VALUE']?></b></a><br/>
    <?
}
?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
