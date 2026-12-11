<?
class DevInsightApp
{
    public static function isApp(){
        return strpos($_SERVER['HTTP_USER_AGENT'],'INNO-APP')!==false;
    }
}
