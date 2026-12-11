<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<!DOCTYPE html>
<?
    use Bitrix\Main\Page\Asset;
    use Bitrix\Main\Page\AssetLocation;
    const MOBILE_APPLICATION = false;
?>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="format-detection" content="telephone=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <?Asset::getInstance()->addString(
        '<link rel="preload" href="' . SITE_TEMPLATE_PATH . '/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' .
        '<noscript><link rel="stylesheet" href="' . SITE_TEMPLATE_PATH . '/css/bootstrap.min.css"></noscript>',
        false,
        AssetLocation::BEFORE_CSS
    );
    Asset::getInstance()->addString(
        '<link rel="preload" href="' . SITE_TEMPLATE_PATH . '/css/swiper-bundle.min.css" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' .
        '<noscript><link rel="stylesheet" href="' . SITE_TEMPLATE_PATH . '/css/swiper-bundle.min.css"></noscript>',
        false,
        AssetLocation::BEFORE_CSS
    );
    Asset::getInstance()->addString(
        '<link rel="preload" href="' . SITE_TEMPLATE_PATH . '/css/fancybox.css" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' .
        '<noscript><link rel="stylesheet" href="' . SITE_TEMPLATE_PATH . '/css/fancybox.css"></noscript>',
        false,
        AssetLocation::BEFORE_CSS
    );?>

    <link href="<?=SITE_TEMPLATE_PATH?>/css/common.css?v=4<?/*=time()*/?>" rel="stylesheet">

	<script src="/local/templates/inno-2025/js/local/bootstrap.bundle.min.js"></script>

    <link href="https://fonts.googleapis.com/css?family=Inter:100,200,300,regular,500,600,700" rel="stylesheet"/>

    <script src="<?= SITE_TEMPLATE_PATH ?>/js/jquery-3.6.0.min.js"></script>

    <?$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/swiper-bundle.min.js");?>
    <?$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/fancybox.umd.js");?>
    <?
    $isOldPage = \Rest\Main\Init::isOldPage();
    $isOrderPage = \Rest\Main\Init::isOrderPage();
    $isNeedLink = \Rest\Helper\Check::isNeedLinkToMainPage();

    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/aHelper.js");
    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/imask.min.js");
    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/d52bc5f725.js"); // подключение стилей fontawesome.com

    if ($isOrderPage){
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . '/js/loadingSpinnerOverlay/style.css');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/loadingSpinnerOverlay/jquery-loader.js");
    }
    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/jquery.validate.min.js");

    //$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/jquery.customSelect.min.js");

    //if($isOldPage) {
        $APPLICATION->SetAdditionalCSS("/inno-verstka-site/src/css/style.css");
    //}

    $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . '/js/jquery-confirm/jquery-confirm.min.css');
    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/jquery-confirm/jquery-confirm.min.js");

    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/script.js");

    //if($isOldPage){
        //$APPLICATION->AddHeadScript("/inno-verstka-site/src/js/main.js");
    //}

    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/common.js");
    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/gtm.js");
    //$APPLICATION->AddHeadScript("/local/templates/inno-2022/js/newyear.js");
    //$APPLICATION->AddHeadScript("/local/templates/inno-2022/js/snowflakes.js"); 

    ?>
    <title><?= $APPLICATION->ShowTitle(); ?></title>
    <? $APPLICATION->ShowHead(); ?>
    <?Asset::getInstance()->addString('<link rel="stylesheet" href="' . SITE_TEMPLATE_PATH . '/css/custom.css'.'">', false, AssetLocation::AFTER_CSS);?>
    <?Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/custom.js");?>
    <?require_once $_SERVER['DOCUMENT_ROOT'].'/includes/schema/schema_organisation.php';?>
    <?$balloonsEnabled = COption::GetOptionString('main', 'balloons_enabled', 'Y') === 'Y';?>
</head>

<body class="<?= $balloonsEnabled ? '' : 'no-balloons' ?>">
<script>
    // Переменная для оформления заказа на курс
    window.INNO_USER_AUTHORIZED = <?= $GLOBALS['USER']->IsAuthorized() ? 'true' : 'false' ?>;
</script>
<div id="panel"><? $APPLICATION->ShowPanel(); ?></div>
<? $APPLICATION->IncludeFile($APPLICATION->GetTemplatePath("include/svg-defs.php"), array(), array("MODE" => "html", "NAME" => "Svg defs")); ?>
<div class="wrapper">
    <header>
        <?if($APPLICATION->GetProperty("new_year") == 'Y'){?>
            <div class="garland">
                <i class="l"></i>
                <i class="r"></i>
                <span class="flake" style="left:32.3%;top:14px;font-size:40px">❄</span>
                <span class="flake" style="left:63.2%;top:20px;font-size:32px">❄</span>
            </div>
        <?}?>
        <div class="header--top">
            <div class="container">
                <div class="header--top-menu menus">
                    <?/*$APPLICATION->IncludeComponent("bitrix:menu",
                        "simple_list", array(
                        "ROOT_MENU_TYPE" => "top",
                        "MAX_LEVEL" => "2",
                        "CHILD_MENU_TYPE" => "sub",
                        "USE_EXT" => "Y",
                        "MENU_CACHE_TYPE" => "A",
                        "MENU_CACHE_TIME" => "36000000",
                        "MENU_CACHE_USE_GROUPS" => "Y",
                        "MENU_CACHE_GET_VARS" => ""
                    ),
                        false,
                        array(
                            "ACTIVE_COMPONENT" => "Y"
                        )
                    );*/?>
                    <?$APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "top_content_row",
                        Array(
                            "CHILD_MENU_TYPE" => "sub",
                            "COMPONENT_TEMPLATE" => "top_content_row",
                            "COUNT_ITEM" => "5",
                            "DELAY" => "N",
                            "MAX_LEVEL" => 1,
                            "MENU_CACHE_GET_VARS" => array(),
                            "MENU_CACHE_TIME" => "3600000",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_USE_GROUPS" => "N",
                            "CACHE_SELECTED_ITEMS" => "N",
                            "ALLOW_MULTI_SELECT" => "Y",
                            "ROOT_MENU_TYPE" => "foot-right",
                            "USE_EXT" => "Y"
                        )
                    );?>
                </div>
                <div class="header--phone">
                    <div class="header--mail-box"><?
                        if($GLOBALS['OPT']['EMAIL']){
                            ?><a href="mailto:<?=$GLOBALS['OPT']['EMAIL']?>" onclick="yaCounter94943930.reachGoal('email')"><?=$GLOBALS['OPT']['EMAIL']?></a><?
                        }
                        ?></div>
                    <div class="header--phone-box"><?
                        if($GLOBALS['OPT']['PHONE']){
                            ?><a href="tel:<?=\Rest\Helper\Number::fNumbers($GLOBALS['OPT']['PHONE'])?>" onclick="yaCounter94943930.reachGoal('phone_number');"><?=$GLOBALS['OPT']['PHONE']?></a><?
                        }
                        ?>
                    </div>
                    <div class="header--hours"><?
                        if($GLOBALS['OPT']['HOURS']){
                            ?><?=$GLOBALS['OPT']['HOURS']?><?
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="header--center-box">
		<div class="header--centers-row"></div>
            <div class="header--center">
                <div class="header--center-row container">
                    <div class="header--top-mob">
                        <?//mobile--menu?>
                        <div class="menu--row">
                            <div class="menu--mobile">
                                <div class="header--mobile-buttons">
                                    <div class="menu-wrapper" id="menu-wrapper">
                                        <div class="hamburger--menu-box">
                                            <?=\Rest\Image\Image::showIconSvg( ' svg--fill', SITE_TEMPLATE_PATH . '/images/svg/top_hamb.svg');?>
                                            <?=\Rest\Image\Image::showIconSvg( ' svg--fill close', SITE_TEMPLATE_PATH . '/images/svg/top_hamb_close.svg');?>
		<?php   // Альтернативный вывод
    echo '<svg width="17" height="13" viewBox="0 0 17 13" fill="#000000" xmlns="http://www.w3.org/2000/svg">
    <path d="M15.5835 1.83336H0.916678C0.366671 1.83336 0 1.46669 0 0.916678C0 0.366671 0.366671 0 0.916678 0H15.5835C16.1335 0 16.5002 0.366671 16.5002 0.916678C16.5002 1.46669 16.1335 1.83336 15.5835 1.83336ZM15.5835 7.33343H6.41675C5.86674 7.33343 5.50007 6.96676 5.50007 6.41675C5.50007 5.86674 5.86674 5.50007 6.41675 5.50007H15.5835C16.1335 5.50007 16.5002 5.86674 16.5002 6.41675C16.5002 6.96676 16.1335 7.33343 15.5835 7.33343ZM15.5835 12.8335H2.75003C2.20003 12.8335 1.83336 12.4668 1.83336 11.9168C1.83336 11.3668 2.20003 11.0001 2.75003 11.0001H15.5835C16.1335 11.0001 16.5002 11.3668 16.5002 11.9168C16.5002 12.4668 16.1335 12.8335 15.5835 12.8335Z" />
</svg>
';
    echo '<img src="' . SITE_TEMPLATE_PATH . '/images/svg/top_hamb_close.svg" class="svg--fill close" alt="close">';
// Проверяем метод
if (method_exists('Rest\Image\Image', 'showIconSvg')) {
    echo \Rest\Image\Image::showIconSvg('svg--fill', SITE_TEMPLATE_PATH . '/images/svg/top_hamb.svg');
    echo \Rest\Image\Image::showIconSvg('svg--fill close', SITE_TEMPLATE_PATH . '/images/svg/top_hamb_close.svg');
} else {
    // Альтернативный вывод
    echo '<img src="' . SITE_TEMPLATE_PATH . '/images/svg/top_hamb.svg" class="svg--fill" alt="menu">';
    echo '<img src="' . SITE_TEMPLATE_PATH . '/images/svg/top_hamb_close.svg" class="svg--fill close" alt="close">';
}
?>
                                        </div>
                                        <?$APPLICATION->IncludeComponent("bitrix:menu", "mobile", array(
                                            "ROOT_MENU_TYPE" => "catalog_mobile",
                                            "MAX_LEVEL" => "3",
                                            "CHILD_MENU_TYPE" => "sub",
                                            "USE_EXT" => "Y",
                                            "MENU_CACHE_TYPE" => "A",
                                            "MENU_CACHE_TIME" => "36000000",
                                            "MENU_CACHE_USE_GROUPS" => "Y",
                                            "MENU_CACHE_GET_VARS" => ""
                                        ),
                                            false,
                                            array(
                                                "ACTIVE_COMPONENT" => "Y"
                                            )
                                        );?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="header--logo">
                        <?$srcImgLogo = $GLOBALS['OPT']['LOGO'];?>
                        <?$classLogo = '';?>
                        <?if($APPLICATION->GetProperty("new_year") == 'Y'){?>
                            <?$classLogo = ' new_year';?>
                        <?}?>
                        <?if($isNeedLink){?>
                            <a href="/" class="logo--link<?= $classLogo ?>">
                        <?}else{?>
                            <div class="logo--link<?= $classLogo ?>">
                        <?}?>

                            <img src="<?=$srcImgLogo?>" alt="<?=$GLOBALS['OPT']['NAME']?>" />

                            <?if($APPLICATION->GetProperty("new_year") == 'Y'){?>
                                <span class="hang deco" style="left:2.36%;top:62.22%;width:10.51%;animation-delay:-0.00s"><i style="height:1.8px"></i><img src="data:image/webp;base64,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" alt=""></span>
                                <span class="hang deco" style="left:12.86%;top:65.56%;width:10.51%;animation-delay:-0.55s"><i style="height:9.0px"></i><img src="data:image/webp;base64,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" alt=""></span>
                                <span class="hang deco" style="left:23.73%;top:66.67%;width:10.51%;animation-delay:-1.10s"><i style="height:3.0px"></i><img src="data:image/webp;base64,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" alt=""></span>
                                <span class="hang deco" style="left:33.88%;top:67.22%;width:10.51%;animation-delay:-1.65s"><i style="height:10.2px"></i><img src="data:image/webp;base64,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" alt=""></span>
                                <span class="hang deco" style="left:44.75%;top:62.78%;width:10.51%;animation-delay:-2.20s"><i style="height:1.8px"></i><img src="data:image/webp;base64,UklGRoAMAABXRUJQVlA4WAoAAAAQAAAAXwAAdQAAQUxQSDQFAAAB8HZrt2nbtm0v6E055WHbtm3bto1p27ZtDtu2bY9u28wp5fdDq722WktJETEBaLBijd8NmTBhxP82hyJixXFjbjxx042P+Nf4y6EBKY70U9Bx7zlXQsMRWX7KGVhMk+ji2H3BJkjRZHzxKSyGjovjqn8gR6N4/IqUO2k6+B2RaIA39od2EmwwbEVIOK8f3M0mw5YLR3Hf5yV3yumENyAI5+J3sJh0WBwP/Bg5GkmLDfkmNKvmjLNnrCISzuK63ZzvouNlCw7FYuEMXP/pJz990P5X3PfhAUgIVmTt79/56D0PsuO7z775+r9WE4lEcRwH1uK1GAfuCY3lk2WBmbNjdV9QLkSO5adW2PVC/wE0koSb3Lszv1EiEVnmpQW1Oy58fSmRQLD+e6NZu6kcPWIzpDgSdnrlPXo3zlee3j0QyXmpfyxg15UTv7hGzhJCygoAt9K7ovEzAJByaploArDC/l+4q1Z2X+vcm760/4oAkkp7JANY/9Kbx7HnE269bAMAObVDFFj69NtmkazFelCtVJKz7jhjGUCleZKBdb81hKRZZc+rGcmh314fUGmYAuv9YgppVtnnakZO+9X6gDZJFMt+fQpZnI30Qk795nJQaYwCJ71DlsrG1kK+dyqgDclY4/9kqWx0LeRVayI3QRKOGkFzNt6No45Fkr4l4JtkYSsL+T0g9UmxzA10Z0vdefNy0L4o1nqOhS0ufGEdaB8Um7zHwlYXfrAZtGeKTUewsOWFIzaD9ihh3SEsbH3h8A2QepJkhddoDND45kqSeiCa7mNhiIUPqcrgMn7LhQyy8A/Ig1Kcw8IwCy+ADiJh05le46g+ewukrkTT4zQGanwqqXSj+BQLQy38HLSLJOvN8BpL9dkbSlqU4ioWBmu8DroIxR7VGK5xb2inhAcY0sNIHRT70Bmw8wBop9toERnv6pCwZakMudo2SEDGz1hiKvwVMgRLj6LH5ByzDCTjWDqDNp6IrPhPLVGVehUUS42hR+UctwywD51hO/cHvsoSV+E3gbtocRnvwdLD6XE5Ry273UKGbjudRo/MedY3aJEZv/vv6K56kB6Z85HXo3trOGtklaMmRjdxUmzkjPBmB1c5eWR0Y9+mR+Z8/4nonrmOFpnxph9H94uL6LFdtldl5LXuu/JE1rgqJ6+Gx2lxGZ8Gfs4SV+GvgONocRlPBFadyRpV5ew1oLinWlRW70fKuIxhFX4EOWHNmawxVc5eGwmK61hiKvUmKKA4mB6T8/ABkPRKtYi8vq4CABnnMSTjRcgDRJZ4r3o8XocsKTIAGefQ4jFegIyOkvRFWjTGV3KSTlDsH9FBUCxa8U9aLMb/QtFlSquMqR6J1/GrpdQNFMexRFJ4IhTdZ/yKJY7CPyBjkKL5KZYojM8trjIYJKwzhh6Dc9x6SBi8Yrc51SPwOncvKHqZcbS5t8/dj0NGbzPOYPW2ea1nIqPXGWcYrV1OPxMZvc84ehZLmwpnH4eMfmbsNpylPYUj90RGfzPWeZju7XDnY+sho98K/QlZ2lDIn2co+p8ERw9htaZZ5bDjgIQmimLlP5DmTXIj/7wqVNBQBfZ9hDRrihv52P6AormiwBkvkbXU/lWr5MtnASpodBLoGY+TNKv9qGYknzxLIYrGK4D9/zGJpBervahWnOTkfx0IQNFGUQFWO+fGCRzoZu61o7uZc+DEm85fHRAVtFUVwEqHf/feEYWDLqPu+97hKwNQRaslKwAst9NZ3/zPA68NHTd58rihrz/432+dvdPyAKBZ0G9WUDggJgcAANAmAJ0BKmAAdgA+KRKHQqGhCS0nBgwBQlkANFBjf7B1Kmp+3/kN7MdY/vX4R5tUx/a9/C+4Dt1+Yf+rP6uesVzS/63cIB+snWl/sR7AH7D+lV/1P9V8Df7I/sF8An8y/r33/6A0dUrGz5+OcD6Q/7nuAfyX+g/8L1lfXJ+0nsJ/rG0wHifzbFRBwZrxRNRGotT3CQXV/QmVDoqt60/2W2WlK1s9zW30EOby8SZ817lED8eqbpNawWx/a0oVHioRubfD+K5J5D4uMNFCLBrH4nRCjpLzEPCH5BdNJfM59Hm1S9fDe0T1/piQ5/FAGVJ5RwTqcVfbj4lAObBQgDhvex4o3HqxDMNUN8ii0Ji3VqOTU/tFFpP2Ml7RmCjaTxWdSWGRm99o0C18ExYZdbAGRknZwqWrPLZJxY01tdLHkAAA/v+PvUP/6N3r+Lee5/cKQ0uCH1Pf2xIp0WUDSAD8zm62jj9ZIkOnIzDnJKgxJGHJ5wACYsRu6zf1dVTHD5HRbSN96Ttyj0iN5RSf8z2hLlKs71SIcq5h//CtqA3nd4D8Jze5QLIqlkn3G7/xyyO/r3P7+08+0cKkECY3BZaUpkd/sHtYYtwLJ3GbYxzcvYF9s3/2W/5d+On9nkEFJrixAN3hyJqUKNtv+02DLvRcn9PXaFdc7g7TljZns6fzv/1GKuP20IyD8aAY1xKS9QbZ56FmFzx/dPTb1YvtiDjQanEGyI8YB9pWIdqol6we/NjSLTA7D/Pqwzr0fZtMQVrjzbk2OUK/JjUz6aTr4aOna8WjTS/DmdmGsYPtSOb1b/pFr4Kuri78E0az9/037a9eiH9pt/8yuEsaQOP/5qMd1Rb7flfJcf/zUKFp1bq02EuDWYWPSC+7+s18JeWfyZe+72X1zFlbVo4NzGOjwum1Cgmp7gdqI8I9ov+hwv8vfj7Qy03nq9cFXm8mp2ovPs/HmBq54apgX35AX+ce0sK+5DF1Q57dMOgl1HGKu0/w6cf91bjY8VXIlop08/rxPJEWed0KjrpHwoof9uT5bR9EIv5E9xvqXWgfoRuOn/bTP73j73Nle/LdePlYuJqZuzg/3d3lKui5Z39nR5kkrIf+Oau3B/vefouf5kJWXskfHUBpS9v2e39xy0FGuQGhpt+bPtPv1gZjxN7xOGrdJoqtsEJ/llf557PEd2et/chPh/9pM/H5/98ZeWOONw3BM/91pHa34wM2H/fklyF59o/f3I8PDskzYeAxRD5lMdKZ5WfWMPWCjQ8Y/2Yn3+JTtmdnXZbLDNrzPD2oN0KIYKhT8KfuArmKbm9vqZxAL78mparreO6D5zaVvKy8eOVSl1anWlNQZ7fDIVHqdWSPd24XUVWYX2abwU0o7CzsywhbRzuU5He0oXI73Ly3bDKhFFVkxGBoZV5m5nA7ZAl/QPP/45Frg0N8vCynoMRW6dX27wg2Fe+Yk/9e+dOdJi9M1wNBQ5X7pJrpZmp4mc8J6LarL8vLLP/UR1A6DtcE8goikKFrTvQHmr4uWW8/YB2z2HAPLH+oR8dsuBKN/OK8OE+yxVH5mlIDgn3AUknVaqwaYcq0XAblnpp438FB17X7Q9g426MD8efnn85ypzq7LTujbD9TuvZYqV86qvbJwZF0q2MJl/g9KMxregHeniLseOCcN3hYFaYpRbbn8Nmcb6pAIULpfqvcpys6eWM+T3ExXUgmoxtRLEpZus3rDfdjxUGsyhfyVI2SfkBRW5qisd12xELTEF2k0qk1DtjK38+rV+Vm+MgYdFuW3IZ0RCZH6JLYf7dw47bCMgW6XtobhDbciccM3E2K3zk1XgfjY7o7DK7KqpY3ZAj/8RtWou3/+6cDYT8J5lZOBgLNd40dabrzGDVvVoxdd31BWAuVyutEFTKORPZlR+byrjNdjstz/8F0lyxZtDXluaVT0poLmBSBbIwLuDT4mLCGvlLZ+4cieBc/Gvs9L5Mc7Us1748oWMduQBTCMRLDkvYo4UBln7SxDgR67CWZI6Ro+vIisJ/k6Ouaekjb/pWI+OvCaE5VYqdzGWeCt27mcuqAd36LhyT3nWiJii5xohyam7pl4j49sBPf971Ehszl/6lOUUkX1G3+wkBUUhFBBPL9Qh+9tbxTMLp0cLbOsptTsJKsrwOn2iJQxMmlUh9ABZwz/yJm3KmPTybmYxysHYN8tfx1FvOotjinBKdjEZjG6MPqfJBOmX8xpeU51URZMRcXl5JNr7bkMP7tIlEHh0whj6GY/J/cNIL4iK9q/vhyFMksRBpiVkC2bQkmf/1DHmwRDYzIhiAgkKd52eQHwIr0EL8lyTZb9ks3HlYjVJ+9T0ATPNbOxALv/xGtuveemrMDQJ3Jp1sSaS5GLbN1UloRxxaZVEgCtyDggRHKgFDMAvOBAbhDyxhv9Irulf/ymZugAQnP0AAAAnVw6AAAAA==" alt=""></span>
                                <span class="hang deco" style="left:55.25%;top:65.56%;width:10.51%;animation-delay:-2.75s"><i style="height:9.0px"></i><img src="data:image/webp;base64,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" alt=""></span>
                                <span class="hang deco" style="left:66.12%;top:66.67%;width:10.51%;animation-delay:-3.30s"><i style="height:3.0px"></i><img src="data:image/webp;base64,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" alt=""></span>
                                <span class="hang deco" style="left:76.27%;top:64.44%;width:10.51%;animation-delay:-3.85s"><i style="height:4.8px"></i><img src="data:image/webp;base64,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" alt=""></span>
                            <?}?>
                            
                        <?if($isNeedLink){?>
                            </a>
                        <?}else{?>
                            </div>
                        <?}?>
                        <?if($GLOBALS['OPT']['DESC']){
                            ?><div class="site--desc"><?=$GLOBALS['OPT']['DESC']?></div><?
                        }
                        ?></div>
                    <div class="header--catalog">
                        <div class="header--catalog-but --ripple" data-ripple-color="rgba(255,255,255,0.2)">
                            <svg width="16" height="16" class="--open"><use xlink:href="#catalog" x="0" y="0" /></svg>
                            <svg width="16" height="16" class="--close"><use xlink:href="#close" x="0" y="0" /></svg>
                            <span>Каталог</span>
                        </div>
                        <?$APPLICATION->IncludeComponent("bitrix:menu", "vertical_burger_simple", array(
                            "ROOT_MENU_TYPE" => "catalog",
                            "MAX_LEVEL" => "1",
                            "CHILD_MENU_TYPE" => "sub",
                            "USE_EXT" => "Y",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_TIME" => "36000000",
                            "MENU_CACHE_USE_GROUPS" => "Y",
                            "MENU_CACHE_GET_VARS" => ""
                        ),
                            false,
                            array(
                                "ACTIVE_COMPONENT" => "Y"
                            )
                        );?>
                    </div>
                    <div class="header--search"><?$APPLICATION->IncludeComponent(
                            "bitrix:search.form",
                            "",
                            Array()
                        );?>
                        <?if($APPLICATION->GetProperty("new_year") == 'Y'){?>
                            <span class="sf">
                                <span class="flake" style="position:static;font-size:48px">❄</span>
                            </span>
                        <?}?>
                    </div>
                    <div class="header--perconal"><?
                        if($GLOBALS['USER']->IsAuthorized()){
                            ?><a href="/personal/" class="svg--fill"><svg width="24" height="24"><use xlink:href="#user-head" x="0" y="0" /></svg><span><?=$GLOBALS['USER']->GetFirstName() ?: 'Личный кабинет'?></span></a><?
                        }else{
                            ?><a href="/auth/" class="svg--fill"><svg width="24" height="24"><use xlink:href="#user-head" x="0" y="0" /></svg><span>Войти</span></a><?
                        }
                        ?></div>
                    <div class="header--buttons">
                        <a class="header--basket" href=<?= $USER->IsAuthorized() ? "/personal/cart/" : "/education/order/"?>>
                            <div class="link-with-icon svg--fill">
                                <svg width="24" height="24"><use xlink:href="#basket" x="0" y="0" /></svg>
                                <div class="basket-count js--basket-count"></div>
                            </div>

                            <span>Корзина</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="header--bottom"><div class="container"> <?
            $dynamicArea = new \Bitrix\Main\Composite\StaticArea("top_menu");
            $dynamicArea->startDynamicArea();
            ?>
            <? $APPLICATION->IncludeComponent('bitrix:menu', 'top_menu', array(
                'ROOT_MENU_TYPE' => 'main_top',
                'MENU_CACHE_TYPE' => 'N',
                'MENU_CACHE_TIME' => '36000000',
                'MENU_CACHE_USE_GROUPS' => 'N',
                'MENU_CACHE_GET_VARS' => array(),
                'MAX_LEVEL' => '1',
                'CHILD_MENU_TYPE' => 'main_top',
                'USE_EXT' => 'Y',
                'DELAY' => 'N',
                'ALLOW_MULTI_SELECT' => 'N',
                'PRICE_VAT_INCLUDE' => 'Y',
                'MAX_WIDTH' => '200',
                'MAX_HEIGHT' => '200',
                'PRICE_CODE' => 'BASE',
                'PRICE_ID' => '1',
                'HIDE_NOT_AVAILABLE' => 'N',
                'CONVERT_CURRENCY' => 'N'
            ),
                false
            );
            ?>
            <?$dynamicArea->finishDynamicArea();?>
        </div></div>
        <?if($APPLICATION->GetProperty("new_year") == 'Y'){?>
            <div class="drift"></div>
            <canvas id="snow"></canvas>
        <?}?>
    </header>
    <main class="content <? $APPLICATION->ShowProperty("ADDITIONAL_MAIN_CLASSES"); ?>">
        <?php
        if (!\CSite::InDir('/personal/cart/')) :
            require_once($_SERVER['DOCUMENT_ROOT'] . "/includes/func/manager.php");
        endif;
        ?>
        <? if (!defined("PAGE_WITHOUT_CONTAINER")): ?>
        <div class="container <? if (!defined("PAGE_MAIN_CONTAINER_DISABLE")): ?>inno-main-container<? endif; ?>">
            <?
            $APPLICATION->IncludeComponent(
	"bitrix:breadcrumb", 
	"main", 
	[
		"START_FROM" => "0",
		"PATH" => "",
		"SITE_ID" => "s1",
		"COMPONENT_TEMPLATE" => "main"
	],
	false
);
            ?>

            <? endif; ?>
            <?php
            if (
            strpos($_SERVER['REQUEST_URI'], '/personal/') !== false
            && strpos($_SERVER['REQUEST_URI'], '/personal/cart/') === false
            ):
            $APPLICATION->SetAdditionalCSS("/inno-verstka-site/src/css/personal.css");
            ?>
            <div class="personal-main">
                <div class="row">

                    <div class="col-md-4 col-lg-3 col-sm-12 col-12">
                        <? $APPLICATION->IncludeComponent(
                            "bitrix:menu",
                            "left_menu",
                            array(
                                "ROOT_MENU_TYPE" => "personal",
                                "MAX_LEVEL" => "1",
                                "CHILD_MENU_TYPE" => "personal",
                                "USE_EXT" => "Y",
                                "DELAY" => "N",
                                "ALLOW_MULTI_SELECT" => "N",
                                "MENU_CACHE_TYPE" => "N",
                                "MENU_CACHE_TIME" => "3600",
                                "MENU_CACHE_USE_GROUPS" => "Y",
                                "MENU_CACHE_GET_VARS" => array(),
                                "TITLE" => "Личный кабинет",
                                "TITLE_LINK" => "/personal/",
                            )
                        ); ?>

                    </div>

                    <div class="col-md-8 col-lg-9 col-sm-12 col-12 mt-4 mt-md-0">
           <? endif; ?>