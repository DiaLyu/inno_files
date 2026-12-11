<?php
\CModule::IncludeModule("iblock");
\CModule::IncludeModule("sale");
\CModule::IncludeModule("catalog");

////////////////////////
//ПОлучаем округления цен для некоторых товаров
$GLOBALS['OFFER_ROUND'] = array();
$res = CIBlockElement::GetList(array('ID' => 'asc'), array('IBLOCK_ID' => 4, '!PROPERTY_ROUND' => false), false, false, array("ID", "PROPERTY_CML2_LINK"));
while ($ar_res = $res->GetNext()) {
    $GLOBALS['OFFER_ROUND'][$ar_res['ID']] = $ar_res['ID'];
    $offerRes = CIBlockElement::GetList(array('ID' => 'asc'), array('IBLOCK_ID' => 36, 'PROPERTY_CML2_LINK' => $ar_res['ID']), false, false, array("ID"));
    while ($offer = $offerRes->GetNext()) {
        $GLOBALS['OFFER_ROUND'][$offer['ID']] = $offer['ID'];
    }
}

function isMobile()
{
    return $_SERVER['HTTP_HOST'] == 'm.inno-implant.ru';
}

function MakeImage($src, $params = "")
{
    if (is_numeric($src) && $src > 0) {
        $src = CFile::GetPath($src);
    }
    if (!$src) {
        return false;
    }
    if (file_exists($_SERVER['DOCUMENT_ROOT'] . $src)) {
        $ext = pathinfo($_SERVER['DOCUMENT_ROOT'] . $src, PATHINFO_EXTENSION);
        $base_name = basename($src, "." . $ext);
        if (!defined("MAKEIMAGE_CODE_GEN_FUNCTION")) define("MAKEIMAGE_CODE_GEN_FUNCTION", false);
        switch (MAKEIMAGE_CODE_GEN_FUNCTION) { // filesize || md5_file
            case "filesize":
                $code = md5(serialize($params) . filesize($_SERVER['DOCUMENT_ROOT'] . $src));
                break;
            case "md5_file":
                $code = md5(serialize($params) . md5_file($_SERVER['DOCUMENT_ROOT'] . $src));
                break;
            default:
                $code = md5(serialize($params) . $_SERVER['DOCUMENT_ROOT'] . $src);
        }
        $thumb_file = dirname($src) . "/" . $base_name . "_thumb_" . $code . "." . $ext;
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . $thumb_file)) {
            return $thumb_file;
        } else {
            require_once(dirname(__FILE__) . "/include/phpThumb/phpthumb.class.php");
            $phpThumb = new phpThumb();
            $phpThumb->src = $src;
            switch ($ext) {
                case "jpg":
                    $phpThumb->f = "jpeg";
                    break;
                case "gif":
                    $phpThumb->f = "gif";
                    break;
                case "png":
                    $phpThumb->f = "png";
                    break;
                default:
                    $phpThumb->f = "jpeg";
                    break;
            }
            $phpThumb->q = 80;
            $phpThumb->bg = "ffffff";
            $phpThumb->far = "C";
            $phpThumb->aoe = 0;
            if (is_array($params)) {
                foreach ($params as $param => $value) {
                    $phpThumb->$param = $value;
                }
            }
            $phpThumb->GenerateThumbnail();

            $success = $phpThumb->RenderToFile($_SERVER['DOCUMENT_ROOT'] . $thumb_file);
            if ($success) return $thumb_file;
            else return false;
        }
    } else {

        return false;
    }
}

function strftime_rus($format, $date = FALSE)
{
    if (!$date)
        $timestamp = time();

    elseif (!is_numeric($date))
        $timestamp = strtotime($date);

    else
        $timestamp = $date;

    if (strpos($format, '%B2') === FALSE)
        return strftime($format, $timestamp);

    $month_number = date('n', $timestamp);

    switch ($month_number) {
        case 1:
            $rus = 'Января';
            break;
        case 2:
            $rus = 'Февраля';
            break;
        case 3:
            $rus = 'Марта';
            break;
        case 4:
            $rus = 'Апреля';
            break;
        case 5:
            $rus = 'Мая';
            break;
        case 6:
            $rus = 'Июня';
            break;
        case 7:
            $rus = 'Июля';
            break;
        case 8:
            $rus = 'Августа';
            break;
        case 9:
            $rus = 'Сентября';
            break;
        case 10:
            $rus = 'Октября';
            break;
        case 11:
            $rus = 'Ноября';
            break;
        case 12:
            $rus = 'Декабря';
            break;
    }

    $rusformat = str_replace('%B2', $rus, $format);

    return strftime($rusformat, $timestamp);
}

function isMainPage()
{
    global $APPLICATION;
    return $APPLICATION->GetCurPage(true) == SITE_DIR . "index.php";
}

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
