<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?/** @var array $arResult */
/** @var array $arParams */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

if (!empty($arResult)) {
    ?><div class="menu--background"></div>
    <div class="header--fixed-menu">
        <svg style="display: none">
            <symbol id="svg--close" viewBox="0 0 72 72">
                <line x1="17.5" x2="54.5" y1="17.5" y2="54.5" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2"/>
                <line x1="54.5" x2="17.5" y1="17.5" y2="54.5" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2"/>
            </symbol>
            <symbol id="svg--menu-arrow" viewBox="0 0 330 330">
                <path d="M325.607,79.393c-5.857-5.857-15.355-5.858-21.213,0.001l-139.39,139.393L25.607,79.393 c-5.857-5.857-15.355-5.858-21.213,0.001c-5.858,5.858-5.858,15.355,0,21.213l150.004,150c2.813,2.813,6.628,4.393,10.606,4.393 s7.794-1.581,10.606-4.394l149.996-150C331.465,94.749,331.465,85.251,325.607,79.393z"/>
            </symbol>
            <symbol id="svg--phone" viewBox="0 0 1080 1080">
                <path d="M1029.5,792L866.7,678.6c-63.9-44.5-150.4-37.7-206.5,16.4l-3.5,3.4c32.3,30.6,65,61,97.9,91.8 c-50-28.5-97.1-62-141.7-98.4c-22.5-18-43.9-37.3-65.2-56.8c-21.1-19.7-41.3-40.2-61.2-61.1c-19.5-21.2-38.8-42.7-57.1-64.9 c-18-22.5-36.1-45-52.6-68.6c-1.1-1.5-2-3-3.1-4.5c-1.3-1.7-2.7-3.4-4-5.1c-0.4-0.6-0.7-1.2-0.8-1.9 c-30.4-43.4-58.1-88.6-81.4-136.1c32.7,39.5,64.7,78.8,97.4,117.6l1-1c55.9-53.9,66.1-139.7,24.3-205.1L309.4,46.2 C275.5-7,201.3-15.8,155.8,28L45.7,134.2c-34.7,33.4-47,84-31.1,129.4c44.1,126,130.5,312.6,300,489.7 c160.5,167.8,333,261.8,457.5,313.9c61,25.5,131.4,11.9,179-34c28.5-27.5,61.1-59,90.7-87.4C1087,902.2,1081.1,828,1029.5,792z"/>
            </symbol>
            <symbol id="svg--mail" viewBox="0 0 490 490">
                <path d="M295.2,257.8L251.4,295c-3.5,2.9-8.6,2.9-12,0l-43.8-37.1L16.7,409.1h456.6L295.2,257.8z"/>
                <polygon points="0,92.2 0,397.8 180.1,245 			"/>
                <polygon points="16.7,80.9 245,274.6 473.3,80.9 			"/>
                <polygon points="309.9,245 490,397.8 490,92.2 			"/>
            </symbol>
            <symbol id="svg--user" viewBox="0 0 60 60">
                <path d="M48.014,42.889l-9.553-4.776C37.56,37.662,37,36.756,37,35.748v-3.381c0.229-0.28,0.47-0.599,0.719-0.951 c1.239-1.75,2.232-3.698,2.954-5.799C42.084,24.97,43,23.575,43,22v-4c0-0.963-0.36-1.896-1-2.625v-5.319 c0.056-0.55,0.276-3.824-2.092-6.525C37.854,1.188,34.521,0,30,0s-7.854,1.188-9.908,3.53C17.724,6.231,17.944,9.506,18,10.056 v5.319c-0.64,0.729-1,1.662-1,2.625v4c0,1.217,0.553,2.352,1.497,3.109c0.916,3.627,2.833,6.36,3.503,7.237v3.309 c0,0.968-0.528,1.856-1.377,2.32l-8.921,4.866C8.801,44.424,7,47.458,7,50.762V54c0,4.746,15.045,6,23,6s23-1.254,23-6v-3.043 C53,47.519,51.089,44.427,48.014,42.889z" />
            </symbol>
        </svg>

        <div class="js--vertical-menu-close"><svg viewBox="0 0 72 72"><use xlink:href="#svg--close" x="0" y="0"></use></svg></div>

        <div id="v--menu">
            <div class="v--menu-top">
                <a href="javascript:void(0)">На сайт</a>
                <div class="svg--menu-arrow js--menu-close"><svg><use xlink:href="#svg--menu-arrow" x="0" y="0"></use></svg></div>
            </div>
            <div class="v--menu-content">
        <?php
        $menuRecursive = function ($items, $level = 1) use ($arParams, $arResult, &$menuRecursive) {

            $items = is_array($items) ? array_values($items) : [];

            if (sizeof($items) > 0) {
                ?><ul><?php
                foreach ($items as $arItem) {
                    $cssClasses = [];
                    $isParent = $arItem['ITEMS'] ? true : false;

                    if ($arItem['SELECTED']) $cssClasses[] = '--active';

                    if ($arItem['PARAMS']['class']) $cssClasses[] = $arItem['PARAMS']['class'];

                    if ($isParent) $cssClasses[] = 'is--parent';

                    $cssClasses[] = 'level--' . $level;

                    $pict = $arItem['PARAMS']['PICTURE'] ?: $arItem['PARAMS']['ICON_FILE'];

                    if ($arItem['SELECTED'] && isset($arItem['ITEMS'])) {
                        ?><li class="<?=implode(' ', $cssClasses) ?>">
                            <a href="javascript:void(0)"><?
                                if($pict) echo '<img alt="icon-menu" src="' . $pict . '" class="menu--picture" />';
                                echo $arItem['TEXT'];
                            ?></a><?
                                if ($isParent){
                                    ?><div class="svg--menu-arrow"><svg><use xlink:href="#svg--menu-arrow" x="0" y="0"></use></svg></div><?
                                }
                            $menuRecursive($arItem['ITEMS'], $arItem['PARAMS']['DEPTH_LEVEL'] + 1) ?>
                        </li><?php
                    } else {
                        ?><li class="<?=implode(' ', $cssClasses) ?>">
                            <a href="<?php echo $arItem['LINK'] ?>"><?
                                if($pict) echo '<img alt="icon-menu" src="' . $pict . '" class="menu--picture" />';
                                echo $arItem['TEXT'];
                                ?></a><?
                            if ($isParent){
                                ?><div class="svg--menu-arrow"><svg><use xlink:href="#svg--menu-arrow" x="0" y="0"></use></svg></div><?
                            }
                            $menuRecursive($arItem['ITEMS'], $arItem['PARAMS']['DEPTH_LEVEL'] + 1) ?>
                        </li><?php
                    }
                }
                ?></ul><?php
            }

        };

        $menuRecursive($arResult);

        $phone = $GLOBALS['OPT']['PHONE'];
        $email = $GLOBALS['OPT']['EMAIL'];
        ?></div>
        <div class="v--menu-bottom">
            <?if($phone){?>
                <div class="menu--box gray">
                    <div class="menu--box-contacts">
                        <div class="menu--left"><svg><use xlink:href="#svg--phone" x="0" y="0"></use></svg></div>
                        <div class="menu--right">
                            <a href="tel:+<?=Rest\Helper\Helper::fNumbers($phone)?>"><?=$phone?></a>
                        </div>
                    </div>
                </div>
            <?}?>
            <?if($email){?>
                <div class="menu--box gray">
                    <div class="menu--box-contacts">
                        <div class="menu--left"><svg><use xlink:href="#svg--mail" x="0" y="0"></use></svg></div>
                        <div class="menu--right">
                            <a href="mailto:+<?=$email?>"><?=$email?></a>
                        </div>
                    </div>
                </div>
            <?}?>
            <?
            global $USER;
            if($USER->IsAuthorized()){
                // ссылка для выхода из личного кабинета
                $logout = $APPLICATION->GetCurPageParam(
                    "logout=yes",
                    array(
                        "login",
                        "logout",
                        "register",
                        "forgot_password",
                        "change_password"
                    )
                );
            ?>
                <div class="menu--box">
                    <div class="menu--box-contacts">
                        <div class="menu--left"><svg><use xlink:href="#svg--user" x="0" y="0"></use></svg></div>
                        <div class="menu--right">
                            <a href="/personal/" class="root-item">Профиль</a>
                            <a href="<?=$logout;?>" class="root-item">Выйти</a>
                        </div>
                    </div>
                </div>
            <?}else{?>
                <div class="menu--box">
                    <div class="menu--box-contacts">
                        <div class="menu--left"><svg><use xlink:href="#svg--user" x="0" y="0"></use></svg></div>
                        <div class="menu--right">
                            <a href="/auth/?register=yes" class="root-item">Регистрация</a>
                            <a href="/auth/" class="root-item">Войти</a>
                        </div>
                    </div>
                </div>
            <?}?>
        </div>
        </div></div><?
}?>


