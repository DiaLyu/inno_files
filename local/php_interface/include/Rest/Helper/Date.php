<?php namespace Rest\Helper;

use Bitrix\Main\Type\DateTime;

/**
 * Класс помощник для работы с датами
 */
class Date{

    /**
     * Получаем список месяцев на русском
     * @return array
     */
    public static function getMonthes(){
        return ["Января", "Февраля", "Марта",
            "Апреля", "Мая", "Июня", "Июля",
            "Августа", "Сентября", "Октября",
            "Ноября", "Декабря"];
    }

    /**
     * Получаем список месяцев на русском
     * @return array
     */
    public static function getMonthesForm(){
        return [
            "1" => ["Январь","Января","Январь"],
            "2" => ["Февраль","Февраля","Январь"],
            "3" => ["Март","Марта","Январь"],
            "4" => ["Апрель","Апреля","Январь"],
            "5" => ["Май","Мая","Январь"],
            "6" => ["Июнь","Июня","Январь"],
            "7" => ["Июль","Июля","Январь"],
            "8" => ["Август","Августа","Январь"],
            "9" => ["Сентябрь","Сентября","Январь"],
            "10" => ["Октябрь","Октября","Январь"],
            "11" => ["Ноябрь","Ноября","Январь"],
            "12" => ["Декабрь","Декабря","Январь"],
        ];
    }

    /**
     * Возвращаем разницу между датами
     * @param $date1 string, $date1 string
     * @return array
     */
    public static function dateDiff($date1, $date2)
    {
        $time = new \DateTime($date1);

        $since_time = $time->diff( new \DateTime($date2) );

        $diff = abs(strtotime($date2) - strtotime($date1));
        $result['years'] = floor($diff / (365*60*60*24));
        $result['month'] = floor(($diff - $result['years'] * 365*60*60*24) / (30*60*60*24));

        $result['days'] = $since_time->days;
        $result['hours'] = $since_time->days * 24 + $since_time->h;
        $result['minutes'] = ($since_time->days * 24 * 60) + ($since_time->h * 60) + $since_time->i;

        return $result;
    }

    /**
     * Возвращаем дату + $duration
     * @param $date string, $format string, $duration string
     * @return string
     */
    public static function datePlus($date, $format = "d-m-Y", $duration = 'month', $interval = 1){//Прибавляем к дате месяц
        return date($format, strtotime("+" . $interval . " ".$duration, strtotime($date)));
    }

    /**
     * Возвращаем дату - $duration
     * @param $date string, $format string, $duration string
     * @return string
     */
    public static function dateMinus($date, $format = "d-m-Y", $duration = 'month', $interval = 1){
        return date($format, strtotime("-" . $interval . " ".$duration, strtotime($date)));
    }

    /**
     * Форматируем дату
     * @param $date date
     * @return string
     */
    public static function getFormatedDate($date){
        $month = Date::getMonthes();

        $date = strtotime($date);
        $d = date("d", $date);
        $m = $month[date("m", $date) - 1];
        $y = date("Y", $date);

        return $d.' '.$m.' '.$y;
    }

    /**
     * Проверяем дату на соответствие ISO 8601
     * @param $date date
     * @return string
     */
    public static function isIso8601($dateString) {
        try {
            new \DateTimeImmutable($dateString); // Попытка создать объект даты
            return true; // Если успешно, то формат правильный
        } catch (\Exception $e) {
            return false; // Если ошибка, то неверный формат
        }
    }
}