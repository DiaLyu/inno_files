<?php
namespace Tichiy\Lazy\Core;

use Bitrix\Main\Page\Asset,
    \Bitrix\Main\Config\Option;

class Init
{

    /**
     * Обработчик вызывающий после окончания буферизации
     * @param $data array
     * @return array
     */
    static function OnEndBufferContentHandler(&$content)
    {
        if(isset($_GET['type'], $_GET['mode']))
            return;

        $request = \Bitrix\Main\Context::getCurrent()->getRequest();

        if(defined('ADMIN_SECTION') || $request->isAdminSection())
            return;

        if(defined('BX_CATALOG_IMPORT_1C_PRESERVE'))
            return;

        if (@$_REQUEST['mode']=='import')
            return;

        if(unserialize(Option::get('tichiy.lazy', 'lazy--enabled')) != 1)
            return;

        if(!defined('LAZY_STOP')){
            $webp = unserialize(Option::get('tichiy.lazy', 'webp--enabled'));
            $loader = unserialize(Option::get('tichiy.lazy', 'lazy--loader'));
            $loader = \CFile::GetPath($loader) ?: '/local/components/tichiy.lazy/preferences/images/loader.svg';

            //img
            /*$content = preg_replace('/<img ((?![^>]*\blazy-stop\b)[^>]*>)/i', '<img data-lazy ${1}', $content);
            $content = preg_replace('/(<img data-lazy [^>]*)src=/i', '${1}src="' . $loader . '" data-lazy data-src=', $content);
            if($webp == 1){
                $content = preg_replace_callback(
                    '/(<img[^>]*data-src=["\'])([^"\']+)(["\']\s+[^>]+>)/',
                    function($matches) {return $matches[1] . \Tichiy\Lazy\Helpers\Img::getWebP($matches[2]) . $matches[3];},
                    $content
                );
            }*/

            $GLOBALS['LOADER'] = $loader;

            $content = preg_replace('/<img ((?![^>]*\bdata-lazy\b)[^>]*>)/i'.BX_UTF_PCRE_MODIFIER, '<img data-lazy ${1}', $content);
            /*if(\Rest\Helper\Check::checkAjaxRequest()){
                \Rest\Log\Log::uLog($content, 'element::' . date('Y-m-d'));
            }*/
            $content = preg_replace_callback(
                '/(<img data-lazy[^>]* src=["\'])([^"\']+)(["\']\s+[^>]+>)/',
                function($matches) {
                    if (mb_stripos($matches[0],$GLOBALS['LOADER']) === false){
                        $str = $matches[1] . $GLOBALS['LOADER'] . '" data-src="' . $matches[2] . '' . $matches[3];
                    }else{
                        $str = $matches[0];
                    }
                    return $str;
                },
                $content
            );

            if($webp == 1){
                $content = preg_replace_callback(
                    '/(<img data-lazy[^>]*data-src=["\'])([^"\']+)(["\']\s+[^>]+>)/',
                    function($matches) {
                        if(\Rest\Helper\Check::checkAjaxRequest()){
                            \Rest\Log\Log::uLog($matches, 'element::' . date('Y-m-d'));
                        }
                        return $matches[1] . \Tichiy\Lazy\Helpers\Img::getWebP($matches[2]) . $matches[3];
                    },
                    $content
                );
            }
        }
    }

    /**
     * Действия подключаемые после эпилога
     * @param $data array
     * @return array
     */
    static function onEpilogHandler()
    {
        Asset::getInstance()->addJs("/bitrix/js/tichiy.lazy/tichiy.lazy.core.js");
    }
}
