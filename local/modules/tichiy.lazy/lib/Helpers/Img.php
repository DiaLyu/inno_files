<?php
namespace Tichiy\Lazy\Helpers;

class Img
{
    private static function get_absolute_path($path) {
        $path = str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $path);
        $parts = array_filter(explode(DIRECTORY_SEPARATOR, $path), 'strlen');
        $absolutes = array();
        foreach ($parts as $part) {
            if ('.' == $part) continue;
            if ('..' == $part) {
                array_pop($absolutes);
            } else {
                $absolutes[] = $part;
            }
        }
        return implode(DIRECTORY_SEPARATOR, $absolutes);
    }

    private static function getNewSvgUrl($url, $basename){
        //Убираем пробелы, киррилицу, html сущности (&nbsp;), декодируем из urlencode
        $url = str_replace($basename, \Tichiy\Lazy\Helpers\Str::translit(htmlentities(urldecode($basename))), $url);

        //Новый желательный путь для svg
        return str_replace('/upload/', '/upload/webp/', $url) . '.webp';
    }

    private static function getDirSvgPath($url){
        //Новый желательный пункт к svg
        $path = explode('/',$url);
        $path = array_reverse($path);
        unset($path[0]);

        return implode('/',array_reverse($path)) . '/';
    }

    private static function getBaseName($url){
        return array_reverse(explode('/',$url))[0];
    }

    /**
     * Конвертируем фото в формат webP
     * @param $str string
     * @return string
     */
    public static function getWebP($src){//Определяем нужно ли добавлять union к массовому запросу
        if(!$src)
            return '';

        //Проверяем допустим ли webp
        if( strpos( $_SERVER['HTTP_ACCEPT'], 'image/webp' ) === false && strpos( $_SERVER['HTTP_USER_AGENT'], ' Chrome/' ) === false )
            return $src;

        $basename = self::getBaseName($src);

        //Проверяем что в пути присутствуют разрешенные расширения
        if(
            (strpos( mb_strtolower($basename), '.png') === false
            && strpos( mb_strtolower($basename), '.jpg') === false
            && strpos( mb_strtolower($basename), '.jpeg') === false)
            || mb_stripos(mb_strtolower($basename), 'webp') !== false
        )
            return $src;

        $source = $src;

        $destination = self::getNewSvgUrl($src, $basename);

        $dirPath = self::getDirSvgPath($destination);

        if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $destination)) {
            mkdir($_SERVER['DOCUMENT_ROOT'] . $dirPath, 0755, true);

            $source = urldecode($source);
            $source = htmlentities($source);
            $source = str_replace(array('%3A','%2F'), array(':','/'), $source);

            //Максимум, фото расплывается
            //exec("/usr/local/bin/cwebp -q 90 '". $_SERVER['DOCUMENT_ROOT'] . $source . "' -o '" . $_SERVER['DOCUMENT_ROOT'] . $destination . "' ");
            exec("cwebp -q 95 '". $_SERVER['DOCUMENT_ROOT'] . $source . "' -o '" . $_SERVER['DOCUMENT_ROOT'] . $destination . "' ");

            if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $destination))
                return $src;
        }

        return $destination;
    }
}
