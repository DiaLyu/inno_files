<?php namespace Rest\DevInsight;

/**
 * Класс DevInsight
 */
class App{
    public static function isApp(){
        return strpos($_SERVER['HTTP_USER_AGENT'],'INNO-APP') !== false;
    }

    public static function onAppLogin(&$arFields){
        if(self::isApp()) {
            if ($arFields['USER_ID'] > 0) {
                die('<html><head></head><body>
                <script>
                    window.ReactNativeWebView.postMessage(\''.json_encode(["type" => "updateToken","userID" => $arFields['USER_ID']]).'\');
                    window.location.replace("/personal/");
                </script>
            </body></html>');
            }
        }
    }
}