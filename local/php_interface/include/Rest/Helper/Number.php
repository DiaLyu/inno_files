<?php namespace Rest\Helper;

/**
 * Класс для работы с числом
 */
class Number {
    /**
     * является ли переданное число четным
     * @param integer
     * @return boolean
     */
    function even(int $var): ?bool
    {
        return !($var & 1);
    }

    /**
     * Исключаем все кроме цифр
     * @param $str string
     * @return string
     */
    public static function fNumbers($str)
    {
        return preg_replace("/[^0-9]/", '', $str);
    }

    /**
     * Вычитаем из числа процент
     * @return integer
     */
    public static function percent($number, $percent) {
        $number_percent = $number / 100 * $percent;

        return $number - $number_percent;
    }

    /**
     * Добавляем к числу процент
     * @return integer
     */
    public static function addProcent($number, $percent) {
        $number_percent = $number / 100 * $percent;

        return $number + $number_percent;
    }

    /**
     * Высчитываем процентную разницу между двумя числами
     * @param $a integer, $b integer
     * @return mixed
     */
    public static function difInPercentBetweenNums( $newprice, $oldprice ) {
        return floor(round((1 - $newprice / $oldprice) * 100, 1));
    }

    /**
     * Нахождение процента от числа
     * @param $a integer, $b integer
     * @return mixed
     */
    public static function getProcentFromInteger($price, $procent ) {
        return $price * ($procent / 100);
    }

    /**
     * Превращаем форматированную цену просто в цену
     * @param $a integer, $b integer
     * @return mixed
     */
    public static function formatPriceToInt($price) {
        // Remove all characters except digits, the decimal point, and the optional minus sign
        $numberString = preg_replace('/[^0-9.-]/', '', $price);

        // If the price is meant to be stored as the smallest unit (e.g., pennies),
        // you should treat it as a float first to avoid losing cents,
        // then multiply and cast.
        $floatValue = (float)$numberString;
        $integerPriceInSmallestUnit = (int)round($floatValue * 100);

        return $integerPriceInSmallestUnit;
    }
}