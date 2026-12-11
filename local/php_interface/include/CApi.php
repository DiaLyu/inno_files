<?

use Bitrix\Main\Loader;

Class CApi
{

    const LOG_FOLDER = '/api/logs/';

     public static function log($mess, $suffix_name = ''){
        $path = $_SERVER['DOCUMENT_ROOT'].CApi::LOG_FOLDER."/log_".date('y-m-d H').$suffix_name.".txt";
        return file_put_contents($path, "[".date('H:i:s')."]"." ".print_r($mess, true), FILE_APPEND);
    }

}
