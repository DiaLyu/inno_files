<?php namespace Rest\Helper;

/**
 * Общие проверки
 */
class Check {
    /**
     * Проверяем нужна ли ссылка на главную страницу
     * @param $data array
     * @return $string
     */
    public static function isNeedLinkToMainPage()
    {
        return !self::isMainPage();
    }

    /**
     * Проверяем на главной ли мы странице
     * @param $data array
     * @return $string
     */
    public static function isMainPage()
    {
        $GLOBALS['IS_MAIN_PAGE'] = $GLOBALS['IS_MAIN_PAGE'] ?: $GLOBALS['APPLICATION']->GetCurPage(false) === '/';
        return $GLOBALS['IS_MAIN_PAGE'];
    }

    /**
     * Проверяем находимся ли мы на странице корзины
     * @param $data array
     * @return $string
     */
    public static function isBasketPage()
    {
        return $GLOBALS['APPLICATION']->GetCurPage(false) === '/basket/';
    }

    /**
     * Проверяем находимся ли мы на странице оформления заказа
     * @param $data array
     * @return $string
     */
    public static function isOrderPage()
    {
        return $GLOBALS['APPLICATION']->GetCurPage(false) === '/order/';
    }

    /**
     * Проверка на мобильное устройства
     * @param $data array
     * @return $string
     */
    public static function isMobile()
    {
        $user_agent = $_SERVER['HTTP_USER_AGENT'];

        return preg_match('/(android|bb\\d+|meego).+mobile|avantgo|bada\\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge\\
|maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\\.(browser|link)
|vodafone|wap|windows ce|xda|xiino/i', $user_agent);
    }

    //Проверка на бота
    public static function isBot()
    {
        if (!empty($_SERVER['HTTP_USER_AGENT'])) {
            $bots = [
                // Yandex
                'YandexBot', 'YandexAccessibilityBot', 'YandexMobileBot', 'YandexDirectDyn', 'YandexScreenshotBot',
                'YandexImages', 'YandexVideo', 'YandexVideoParser', 'YandexMedia', 'YandexBlogs', 'YandexFavicons',
                'YandexWebmaster', 'YandexPagechecker', 'YandexImageResizer', 'YandexAdNet', 'YandexDirect',
                'YaDirectFetcher', 'YandexCalendar', 'YandexSitelinks', 'YandexMetrika', 'YandexNews',
                'YandexNewslinks', 'YandexCatalog', 'YandexAntivirus', 'YandexMarket', 'YandexVertis',
                'YandexForDomain', 'YandexSpravBot', 'YandexSearchShop', 'YandexMedianaBot', 'YandexOntoDB',
                'YandexOntoDBAPI', 'YandexTurbo', 'YandexVerticals',

                // Google
                'Googlebot', 'Googlebot-Image', 'Mediapartners-Google', 'AdsBot-Google', 'APIs-Google',
                'AdsBot-Google-Mobile', 'AdsBot-Google-Mobile', 'Googlebot-News', 'Googlebot-Video',
                'AdsBot-Google-Mobile-Apps',

                // Other
                'Mail.RU_Bot', 'bingbot', 'Accoona', 'ia_archiver', 'Ask Jeeves', 'OmniExplorer_Bot', 'W3C_Validator',
                'WebAlta', 'YahooFeedSeeker', 'Yahoo!', 'Ezooms', 'Tourlentabot', 'MJ12bot', 'AhrefsBot',
                'SearchBot', 'SiteStatus', 'Nigma.ru', 'Baiduspider', 'Statsbot', 'SISTRIX', 'AcoonBot', 'findlinks',
                'proximic', 'OpenindexSpider', 'statdom.ru', 'Exabot', 'Spider', 'SeznamBot', 'oBot', 'C-T bot',
                'Updownerbot', 'Snoopy', 'heritrix', 'Yeti', 'DomainVader', 'DCPbot', 'PaperLiBot', 'StackRambler',
                'msnbot', 'msnbot-media', 'msnbot-news',
            ];

            foreach ($bots as $bot) {
                if (stripos($_SERVER['HTTP_USER_AGENT'], $bot) !== false) {
                    return $bot;
                }
            }
        }

        return false;
    }

    /**
     * Проверяем нужен ли рестарт буфера
     * @return boolean
     */
    public static function checkAjaxAndRestart(){
        return ((isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') || ($_REQUEST['IS_AJAX'] == 'Y'));
    }

    /**
     * Проверяем на Ajax
     * @return boolean
     */
    public static function isAjax(){
        return (
            (
                isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest'
            ) ||
            (strtolower($_REQUEST['ajax']) == 'y' || strtolower($_REQUEST['ajax_get']) == 'y')
        );
    }

    public static function checkRestartBuffer($bFront = false, $param = '', $reset = false){
        global $APPLICATION, $isIndex;
        static $bRestarted, $bFrontRestarted;

        if(!$bFront)
        {
            if($bRestarted)
                die();
        }
        else
        {
            if($bFrontRestarted && !$reset)
                die();
        }


        if(self::checkAjaxRequest())
        {
            $APPLICATION->RestartBuffer();
            if(!$bFront)
            {
                if(!$isIndex)
                {
                    $bRestarted = true;
                    $bFrontRestarted = false;
                }
            }
            else
            {
                if($param)
                {
                    if($_REQUEST['BLOCK'] == $param)
                    {
                        $bRestarted = false;
                        $bFrontRestarted = true;
                    }
                }
                else
                {
                    $bRestarted = false;
                    $bFrontRestarted = true;
                }
            }
        }
    }

    public static function checkAjaxRequest(){
        return ((isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') || (strtolower($_REQUEST['ajax']) == 'y'));
    }
}