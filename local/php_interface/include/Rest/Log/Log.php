<?php namespace Rest\Log;

/**
 * Класс для логирования
 */
class Log{
    /**
     * Лог по названию функции
     * @param $data array
     * @return boolean
     * \Rest\Log\Log::uLog($path, 'element::' . date('Y-m-d'));
     */
    public static function uLog($input, $logname = 'debug', $date = false){
        $dir = $_SERVER["DOCUMENT_ROOT"] . '/upload/logs/'; // Например /var/www/localhost/public

        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }

        $fp = fopen($dir . $logname . '.txt', "a+");

        if ($date) {
            fwrite($fp, '-------------------' . "\r\n");
            fwrite($fp, date('d.m.Y H:i:s') . "\r\n");
        }

        if (is_string($input))
            fwrite($fp, $input . "\r\n");
        else
            fwrite($fp, print_r($input, true) . "\r\n");

        fclose($fp);

        return true;
    }
}