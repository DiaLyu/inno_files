<?php

if( !defined('SIGMASMS_TOKEN_FILENAME') )
{
	define('SIGMASMS_TOKEN_FILENAME', dirname(__FILE__).'/sigmatoken.txt');
}

class DevInsightSMS{

    public static function apiAuth() {

        // проверяем токен
        if (file_exists(SIGMASMS_TOKEN_FILENAME) && (date('Y-m-d H:i:s', filemtime(SIGMASMS_TOKEN_FILENAME)) > date('Y-m-d H:i:s', strtotime('-23 hours')))) {
            $result = file_get_contents(SIGMASMS_TOKEN_FILENAME, true);
        } else {
            $result = self::apiRequest(true);
        }
        //
        $unjes = json_decode($result);
        if (isset($unjes->token) && !empty($unjes->token)) {
            $token = (string) $unjes->token;
        } else {
            $token = null;
        }
        return $token;
    }

// Универсальная функция отправки
    static function apiRequest($first = false, $data = false, $url_path = false, $token = false, $file = false) {

        $api_url = 'https://online.sigmasms.ru/api/';
        $login = 'inno-implant.ru.';
        $pass = 'MMj60Mff';
        // Get Token
        if ($first) {
            $fields = array(
                'username' => $login,
                'password' => $pass,
                'type'     => 'local'
            );
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $api_url.'login');
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=UTF-8"));
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode( $fields ));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            $response = curl_exec($ch);
            curl_close($ch);
            if (!$response) {
                $response = json_encode(array('error' => 'true'));
            } else {
                file_put_contents(SIGMASMS_TOKEN_FILENAME, $response);
            }
        } elseif ($url_path && $token) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $api_url.$url_path);
            if ($file) {
                curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: ".mime_content_type($data['file']), "Content-length: ".filesize($data['file']), "Authorization: ".$token));
                curl_setopt($ch, CURLOPT_POSTFIELDS, file_get_contents($data['file']));
            } else {
                curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json;charset=UTF-8", "Accept: application/json", "Authorization: ".$token));
                if ($data && is_array($data)) {
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode( $data ));
					//echo "<br>======<br>";
					//echo json_encode( $data );
					//echo "<br>======<br>";
                }
            }
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            $response = curl_exec($ch);
            curl_close($ch);
            if (!$response) {
                $response = json_encode(array('error' => 'true'));
            }
        }

        return $response;
    }

    public static function Send($phone, $message)
    {

        $phone = preg_replace('/^8|^\+7/', '7', $phone);
        $phone = preg_replace('/[() -]+/', '', $phone);

        if(strpos($phone, "9") == 0) $phone = '7'.$phone;

        $token = self::apiAuth();
        $result = array("error"=>true);
        if ($token) {
            $params = array(
                "type"       => 'sms',
                "recipient"  => $phone,
                "payload"    => array(
                    "sender" => 'InnoImplant',
                    "text"   => $message,
                    "button" => null,
                    "image"  => null
                )
            );
            $result = self::apiRequest(false, $params, 'sendings', $token);
        }


        /**
         * Output the results
         */
		//var_dump($params);
		// var_dump($result);
        $result = json_decode($result, true);
        foreach ($result as $number => $fields) {
            if($fields['error'] > 0){
                $error = true;
            }
        }

        if($error){
            return false;
        }

        // логирование
        $path = dirname(__FILE__) . '/log/' .date('d.m.Y'). '.txt';
        $str = "\r\n\r\n".date('H:i:s')."\r\nТелефон: ".$phone."\r\nСообщение: ".$message."\r\nРезультат: ".print_r($result, true);
        //Log::write_once($str, $path);
        file_put_contents(dirname(__FILE__) . '/log/' .date('d.m.Y'). '.txt', $str, FILE_APPEND);

        return $result;
    }



}
