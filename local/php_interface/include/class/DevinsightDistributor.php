<?php
/**
 * Created by PhpStorm.
 * User: evgenius
 * Date: 2021-03-11
 * Time: 12:06
 */

function moveOrderToDistributor($arResult)
{
//Если клиент является клиентом дистрибьютора, изменим ID создавшего заказ на ID дистрибьютора
    if (isUserByDistributor()) {
        $arDistributor = getDistributor();
        $res = CSaleBasket::GetList(Array("ID" => "ASC"), Array("ORDER_ID" => $arResult['ORDER_ID']));
        while ($row = $res->Fetch()) {
            $arItems[] = $row;
        }
        CSaleOrder::Update($arResult['ORDER_ID'], array('USER_ID' => $arDistributor['PROPERTY_USER_ID_VALUE']));
        foreach ($arItems as $arItem) {
            CSaleBasket::Update($arItem['ID'], array('PRICE' => $arItem['PRICE']));
        }
    }
}

function isInDistributorGroup(){
//   GLOBAL $USER;
//   print_r(CUser::GetUserGroup(\Bitrix\Main\Engine\CurrentUser::get()->getId()));
     return in_array(48,CUser::GetUserGroup(\Bitrix\Main\Engine\CurrentUser::get()->getId()));
}

function isBuy()
{
    return CSite::InGroup(array(12));
}
//Является лабороторией
function isUserByLaboratory($user_id = 0)
{
    return GetLaboratory($user_id);
}
function GetLaboratory($user_id = 0)
{
    GLOBAL $USER;
    if(empty($user_id)) $user_id = $USER->GetID();
    $arFilter = Array("IBLOCK_ID"=>38, "ACTIVE"=>"Y",'PROPERTY_USER_ID'=>$user_id);
    return CIBlockElement::GetList(Array(), $arFilter)->GetNext();
}
//Получить пользователей лаборотории
function  getUserByLaboratory($user_id = 0){
    GLOBAL $USER;
    if(empty($user_id)) $user_id = $USER->GetID();
    $arFilter = Array("IBLOCK_ID"=>38, "ACTIVE"=>"Y",'PROPERTY_USER_ID'=>$user_id);
    $res = CIBlockElement::GetList(Array(), $arFilter,false,false,array('PROPERTY_CLIENTS_ID'));
    $items = array();
    while ($item = $res->GetNext())
    {
        $items[] = $item['PROPERTY_CLIENTS_ID_VALUE'];
    }

    $by = 'last_login';
    $order = 'desc';
    $arUser = array();
    $rsUsers = CUser::getList($by, $order, array('ID'=>implode('|',$items)), is_array($arParams)?$arParams:[]);
    while ($rsUser = $rsUsers->Fetch())
    {
        $arUser[$rsUser['ID']] = $rsUser;
    }

    return $arUser;
    /*
      $arUser = CUser::GetByID($user_id)->Fetch();
      return $arUser['UF_LABORATORY'];*/
}

function getDistributor($user_id = 0) {
    //GLOBAL $USER;
    if($user_id == 0){
        if(\Bitrix\Main\Engine\CurrentUser::get()->getId()) {
            $user_id = \Bitrix\Main\Engine\CurrentUser::get()->getId();
        }
    }
    if(!$user_id) {
        return false;
    }

    $arFilter = array("IBLOCK_ID" => 45, "ACTIVE" => "Y", 'PROPERTY_CLIENTS_ID' => $user_id);
    $res = CIBlockElement::GetList(array(), $arFilter, false, false, array(
        'ID',
        'NAME',
        'PROPERTY_USER_ID',
        'PROPERTY_INN',
        'PROPERTY_CITY',
        'PROPERTY_ADDRESS',
        'PROPERTY_PHONE',
        'PROPERTY_PHONE2',
        'PROPERTY_USER_ID',
        'PROPERTY_CONTACT_PERSON'
    ))->GetNext();

    if ($res['PROPERTY_USER_ID_VALUE'] > 0) {
        $user = CUSer::GetByID($res['PROPERTY_USER_ID_VALUE'])->Fetch();
        $res['USER'] = $user;
    }

    return $res;

}
function isUserByDistributor($user_id = 0) {
    return getDistributor($user_id);
}
function isDistributor($id = false) {
    //GLOBAL $USER;
    if($id) {
        $user_id = $id;
        if($user_id > 0) {
            $arFilter = array("IBLOCK_ID" => 45, "ACTIVE" => "Y", 'PROPERTY_USER_ID' => $user_id);
            if ($res = CIBlockElement::GetList(array(), $arFilter)->GetNext()) {
                return $res;
            } else {
                return false;
            }
        }
    }
    if(\Bitrix\Main\Engine\CurrentUser::get()->getId()) {
        //if($USER->IsAuthorized()) {
        //$user_id = $USER->GetID();
        $user_id = \Bitrix\Main\Engine\CurrentUser::get()->getId();
        if($user_id > 0) {
            $arFilter = array("IBLOCK_ID" => 45, "ACTIVE" => "Y", 'PROPERTY_USER_ID' => $user_id);
            if ($res = CIBlockElement::GetList(array(), $arFilter)->GetNext()) {
                return $res;
            } else {
                return false;
            }
        }
    }
}
