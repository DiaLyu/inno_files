<?php
namespace Rest\Data;

use Tichiy\Admin\Helpers\Option;

/**
 * Класс для получения данных
 */
class Config {
    /**
     * [Получаем путь к пустому изображению]
     * @return string
     */
    public static function getBlankImage(){
        return SITE_TEMPLATE_PATH . '/images/blank.png';
    }

    /**
     * Получаем общие настройки сайта
     * @return array
     */
    public static function getSettings(){
        $blank      = Option::getValue('no');
        $blank      = \CFile::GetPath($blank);

        $loader     = Option::getValue('loader');
        $loader     = \CFile::GetPath($loader);

        $image_ru   = Option::getValue('logo');
        $image_ru   = $image_ru ? \CFile::GetPath($image_ru) : $blank;

        $image_big   = Option::getValue('logo--big');
        $image_big   = $image_big ? \CFile::GetPath($image_big) : $blank;

        $map   = Option::getValue('site--map-image');
        $map   = $map ? \CFile::GetPath($map) : $blank;

        $adres = '';
        $postal = Option::getValue('site--postal');
        if($postal)
            $adres .= $postal;

        $oblast = Option::getValue('site--oblast');
        if($oblast){
            if($adres) $adres .= ', ';
            $adres .= $oblast;
        }

        $city = Option::getValue('site--city');
        if($city){
            if($adres) $adres .= ', ';
            $adres .= $city;
        }

        $street = Option::getValue('site--street');
        if($street){
            if($adres) $adres .= ', ';
            $adres .= $street;
        }

        $dom = Option::getValue('site--dom');
        if($dom){
            if($adres) $adres .= ', ';
            $adres .= $dom;
        }

        $stroenie = Option::getValue('site--stroenie');
        if($stroenie){
            if($adres) $adres .= ', ';
            $adres .= $stroenie;
        }

        $ofis = Option::getValue('site--ofis');
        if($ofis){
            if($adres) $adres .= ', ';
            $adres .= $ofis;
        }

        return [
            'LOGO'          => $image_ru,
            'LOGO_BIG'      => $image_big,
            'BLANK'         => $blank,
            'LOADER'        => $loader,
            'NAME'          => Option::getValue('site--name'),
            'LOGO_DESC'     => Option::getValue('logo--desc'),
            'DESC'          => Option::getValue('site--desc'),
            'PHONE'         => Option::getValue('site--phone'),
            'EMAIL'         => Option::getValue('site--email'),
            'LINK'          => Option::getValue('site--adress'),
            'ADRESS'        => $adres,
            'ADRESS_LINK'   => Option::getValue('site--adress-link'),
            'TG'            => Option::getValue('tg'),
            'VK'            => Option::getValue('vk'),
            'YOU'           => Option::getValue('you'),
            'MAX'           => Option::getValue('max'),
            'AUTH'          => Option::getValue('menu--auth'),
            'HOURS'         => Option::getValue('site--work-hours'),
            'NDS_ACTIVE'    => Option::getValue('cat--nds-active'),
            'NDS_TEXT'      => Option::getValue('cat--nds-text'),
            'MAP'           => $map,
            'POSTAL'        => $postal,
            'OBLAST'        => $oblast,
            'CITY'          => $city,
            'STREET'        => $street,
            'DOM'           => $dom,
            'STROENIE'      => $stroenie,
            'OFFICE'        => $ofis,
            'SIZE_B'        => 1920,
            'SIZE'          => 900,
            'SIZE_460'      => 460,
            'SIZE_M'        => 240,
            'SIZE_SM'       => 120,
            'SIZE_S'        => 90,
        ];
    }
}