<?php namespace Rest;

/**
 * Класс для логирования
 */
class User{
    public static function OnAfterUserRegisterHandler(&$arFields)
    {
        $arEventFields= array(
            "LOGIN" => $arFields["LOGIN"],
            "NAME" => $arFields["NAME"],
            "LAST_NAME" => $arFields["LAST_NAME"],
            "PASSWORD" => $arFields["PASSWORD"],
            "EMAIL" => $arFields["EMAIL"],
        );

        if($arFields["USER_ID"]>0) {
            $_SESSION["REG"] = true;
            \CEvent::Send("MAIL_ALL", SITE_ID, $arEventFields, "N", 89);
        }
    }

    public static function OnBeforeUserUpdateHandler(&$arFields)
    {
        if($arFields["ACTIVE"] == "Y") {
            $rsUser = \CUser::GetByID($arFields["ID"]);
            $arUser = $rsUser->Fetch();
            if($arUser["ACTIVE"] == "N")
                \CEvent::SendImmediate ("MAIL_ALL", 'S1', $arUser, "N", 87);

        }

    }

    public static function BeforeUserRegisterHandler(&$arFields) {
        $arFields["LOGIN"] = $arFields["EMAIL"];
        $arFields["ACTIVE"] = "N";
        $arFields["GROUP_ID"][] = 12; // при регистрации даём  пользователю доступ к магазину

        return true;
    }

    public static function OnBeforeUserAddHandler(&$arFields)
    {
        if($arFields['UF_JUR_TYPE'] == 1){
            $arFilter = ['WORK_PHONE' => $arFields['WORK_PHONE']];
        }else {
            $arFilter = ['PERSONAL_PHONE' => $arFields['PERSONAL_PHONE']];
        }
        $res = \CUser::GetList(($by="id"), ($order="desc"),$arFilter);
        if($item = $res->Fetch()){
            global $APPLICATION;
            $APPLICATION->throwException("Пользователь с таким номером телефона уже зарегистрирован.");
            return false;
        }


        if($_SERVER['PHP_SELF'] == '/personal/cart/order/index.php' || $_SERVER['SCRIPT_NAME'] == '/personal/cart/order/index.php') {

            $arFields['LOGIN'] = $arFields['EMAIL'];
            $arFields['PASSWORD'] = substr(md5($arFields['EMAIL']), 0, 8);

            $arMail['LOGIN'] = $arFields['LOGIN'];
            $arMail['PASSWORD'] = $arFields['PASSWORD'];
            $arMail['EMAIL'] = $arFields['EMAIL'];
            $arMail['NAME'] = $arFields['NAME'];
            $arMail['LAST_NAME'] = $arFields['LAST_NAME'];

            \CEvent::Send("AUTO_REGISTER_USER", 's1', $arMail,'N',118);

            return true;
        }
    }

    /**
     * При регистрации пользователя запрещаем ссылки,
     * ограничиваем длину фио
     * фио должны быть разными
     * @param $data array
     * @return boolean
     */
    public static function OnBeforeUserRegisterHandler(&$arFields)
    {
        $spam = false;

        foreach($arFields as $prop => $val) {
            if (is_array($val) || $spam)
                continue;

            if (strstr($prop, 'http') || strstr($val, 'http')) {
                $spam = true;
                break;
            }
        }

        if (mb_strlen($arFields['NAME'], 'UTF-8') > 15 || mb_strlen($arFields['SECOND_NAME'], 'UTF-8') > 20 || mb_strlen($arFields['LAST_NAME'], 'UTF-8') > 25) {
            $spam = true;
        }

        if ($arFields['NAME'] == $arFields['SECOND_NAME'] && $arFields['NAME'] == $arFields['LAST_NAME']) {
            $spam = true;
        }

        if($spam)
            return false;
    }

    /**
     * Получаем id пользователя по его email
     *
     * @param array $arFields
     */
    public static function getUserIDByEmail($email)
    {
        $user = \Bitrix\Main\UserTable::getList([
            'select' => [
                'ID'
            ],
            'filter' => [
                'EMAIL' => $email
            ]
        ])->fetch();

        return $user['ID'] ?: false;
    }
}