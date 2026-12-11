<?php namespace Rest\Image;

use Bitrix\Main\Loader;

/**
 * Класс для работы с изображениями
 */
class Image{
    /**
     * Обрезаем фото
     * @param $id integer, $dimensions array
     * @return string
     */
    public static function resize($id, $dimensions, $method = BX_RESIZE_IMAGE_PROPORTIONAL_ALT)
    {
        if(!$dimensions){$dimensions = ["width" => 1000, "height" => 1000];}

        $arFileTmp = \CFile::ResizeImageGet(
            $id,
            $dimensions,
            $method,
            true
        );

        return $arFileTmp["src"];
    }

    private static function getNewSvgUrl($url){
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

    /**
     * Конвертируем фото в формат webP
     * @param $str string
     * @return string
     */
    public static function getWebP($src){//Определяем нужно ли добавлять union к массовому запросу

        if(!$src){return false;}

        $source = $src;

        $destination = self::getNewSvgUrl($src);

        $dirPath = self::getDirSvgPath($destination);

        if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $destination)) {
            mkdir($_SERVER['DOCUMENT_ROOT'] . $dirPath, 0755, true);

            //Максимум, фото расплывается
            exec("cwebp -q 99 ". $_SERVER['DOCUMENT_ROOT'] . $source." -o ". $_SERVER['DOCUMENT_ROOT'] . $destination." ");

            if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $destination)) {
                $src = $source;
            }else{
                $src = $destination;
            }
        }else{
            $src = $destination;
        }

        return $src;
    }

    public static function checkContentFile($path){
        if(\Bitrix\Main\IO\File::isFileExists($_SERVER['DOCUMENT_ROOT'].$path))
            $content = \Bitrix\Main\IO\File::getFileContents($_SERVER['DOCUMENT_ROOT'].$path);
        return (!empty($content));
    }

    /**
     * Загружаем svg иконку из файла
     * @param $str string
     * @return string
     * usage \Rest\Image\Image::showIconSvg(\CFile::GetPath($arItem['PROPERTY_TIZER_ICON_VALUE']), 'fill-theme');
     */
    public static function showIconSvg($path, $class = '', $title = '', $class_icon = '', $show_wrapper = true){
        $text ='';
        if(self::checkContentFile($path))
        {
            static $svg_call;
            $iSvgID = ++$svg_call;
            if($show_wrapper)
                $text = '<i class="svg inline '.$class_icon.' svg-inline-'.$class.'" aria-hidden="true" '.($title ? 'title="'.$title.'"' : '').'>';

            $text .= str_replace('markID', $iSvgID, \Bitrix\Main\IO\File::getFileContents($_SERVER['DOCUMENT_ROOT'].$path));

            if($show_wrapper)
                $text .= '</i>';
        }

        return $text;
    }
}