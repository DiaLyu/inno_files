<?php
class DevInsightUser
{

    public static function getUserByPhone($phone){
        $arUser = CUser::GetList(($by="personal_country"), ($order="desc"), ['PERSONAL_PHONE' => $phone])->Fetch();
        if($arUser['ID'] > 0){
            return $arUser['ID'];
        }
        else{
            return false;
        }
    }
    public static function updateCurrentUser($arFields, $USER_ID = false){
        GLOBAL $USER;
        if(!$USER_ID){
            $USER_ID = $USER->GetID();
        }
        $oUser = new CUser;
        $oUser->Update($USER_ID, $arFields);
    }

    public static function normalizePhone($phone){
        if(strlen($phone) == 10){
            $phone = "7".$phone;
        }
        $phone = str_replace("+7","7",$phone);
        if(strpos($phone,"8") === 0){
            $phone = "7".substr($phone,1);
        }
        $phone = preg_replace("/[^0-9]/","",$phone);
        return $phone;
    }
}
