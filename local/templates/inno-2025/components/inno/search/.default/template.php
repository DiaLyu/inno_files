<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?

?>
<form action="" method="get">
    <input type="hidden" name="how" value="<?echo in_array($arResult["REQUEST"]["HOW"], array('d','r','p')) ? $arResult["REQUEST"]["HOW"] : "p"?>" />
    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Поисковый запрос"name="q" value="<?=$arResult["REQUEST"]["QUERY"]?>">
        <span class="input-group-text"><button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button></span>
    </div>
</form>

<div class="search-page">
<?if(!empty($arErrors)):?>
	<div class="errors">
		<?foreach($arErrors as $err):?>
			<?//=$err?>
		<?endforeach;?>
	</div>
<?elseif(!empty($_REQUEST['q'])):?>
	<div class="search-result-text">
		Найдено наименований продукций - <b><?=$arResult['ELEMENTS_COUNT']?></b> <br>
		Найдено разделов продукций - <b><?=count($arResult['SECTIONS'])?></b> <br>
	</div>

    <?if(!empty($arResult['CONTACTS'])):?>
        <section class="diler-cards diler-cards-whiteBackground">
            <div class="container">
                <div class="diler-cards__wrapper">

                    <?php
                    foreach ($arResult['CONTACTS'] as $key => $address):
                        if(!empty($address['NAME'])):
                            ?>

                            <div class="diler-cards__card-item">
                                <div class="diler-cards__descr-geo">
                                    <?=$address['NAME']?>
                                    <?if($address["NAME_DEALER"]['VALUE']):?>
                                        <?=$address["NAME_DEALER"]['VALUE']?>
                                    <?endif;?>

                                </div>
                                <div class="diler-cards__card js-diler-cards__card">
                                    <div class="diler-cards__map">

                                        <?if(!empty($address["PREVIEW_PICTURE"])):?>
                                            <div class="contacts-map">
                                                <img class="contacts-map-img" src="<?=CFile::GetPath($address["PREVIEW_PICTURE"])?>" alt=""/>
                                                <?if(!empty($address["CODE"])):?>
                                                    <a target="_blank" href="<?=$address["CODE"]?>" class="contacts-map-link">
                                                        <img src="/local/components/devinsight/contacts/templates/inno-2025/yandex-maps.png"/>
                                                        <span>Открыть в Яндекс Картах</span>
                                                    </a>

                                                <?endif;?>

                                            </div>
                                        <?
                                        endif;?>



                                    </div>
                                    <div class="diler-cards__text">
                                        <div class="diler-cards__title js-diler-cards__title"><?=$address["WHERE_DEALER"]['VALUE']?></div>

                                        <div class="diler-cards__address">
                                            <?if($address['ADDRESS']['VALUE']):?>
                                                <span>Адрес:</span> <?=$address['ADDRESS']['VALUE']?>
                                            <?endif;?>

                                        </div>
                                        <?if($address['EMAIL']['VALUE']):?>
                                            <div class="diler-cards__mail">
                                                <?foreach ($address['EMAIL']['VALUE'] as $key_email => $email):?>
                                                    <span>
                                                Email:
                                                </span>
                                                    <a href="mailto:<?=$email?>" target="_blank"><?=$email?></a>

                                                <?endforeach;?>
                                            </div>
                                        <?endif;?>

                                        <div class="diler-cards__tel">
                                            <?if($address['PHONES']['VALUE']):
                                                foreach ($address['PHONES']['VALUE'] as $key_phone => $phone):?>
                                                    <p>
                                                        <?if($address['PHONES']['DESCRIPTION'][$key_phone]) {echo $address['PHONES']['DESCRIPTION'][$key_phone].': ';}?>
                                                        <?=$phone?>
                                                    </p>
                                                <?endforeach;
                                            endif;?>

                                        </div>
                                        <div class="diler-cards__others">

                                            <?if(is_array($address["DESCRIPTION"]['VALUE']) && $address["DESCRIPTION"]['VALUE']['TEXT']):?>
                                                <p>
                                                    <?=htmlspecialchars_decode($address["DESCRIPTION"]['VALUE']['TEXT'])?>
                                                </p>
                                            <?endif;?>
                                        </div>
                                        <?=$address['~DETAIL_TEXT']?>
                                    </div>
                                    <?if(!MOBILE_APPLICATION):?>
                                        <?if(!empty($address["CODE"])):?>
                                            <a href="<?=$address["CODE"]?>" target="_blank" class="diler-cards__button">Открыть на карте</a>
                                        <?endif;?>
                                    <?endif;?>

                                </div>
                            </div>


                        <?endif;?>
                    <?endforeach;?>



                </div>
            </div>
        </section>
    <?endif;?>


	<?if(!empty($arResult['SECTIONS'])):?>
		<h2>Найдены разделы каталога:</h2>
        <div class="catalog-list__cards-row">
          <?foreach ($arResult["SECTIONS"] as $section) {?>

                <a href="<?=$section["SECTION_PAGE_URL"]?>" class="catalog-list__card">
                    <div class="catalog-list__card-img">
                        <?if($section["PICTURE"]){?>
                            <img src="<?=CFile::GetPath($section["PICTURE"])?>" alt="">
                        <?}?>
                    </div>
                    <div class="catalog-list__card-descr"><?=$section["NAME"]?>
                    </div>
                </a>
          <?}?>

        </div>

	<?endif;?>

	<?if(!empty($arResult['ELEMENTS'])):?>
		<?
			global $searchFilter;

		?>
		<h2>Найдено в каталоге товаров:</h2>
		<?foreach($arResult['ELEMENTS'] as $section_id => $ids):?>
			<? $arSection = CIBlockSection::GetByID($section_id)->Fetch();

			$searchFilter['ID'] = $ids;
            ?>
            <div class="catalog-list__sub-title">
                <?=$arSection['NAME']?>
            </div>

            <div class="catalog-list__items-row">
			<?$APPLICATION->IncludeComponent(
                  "bitrix:catalog.section",
                  "",
                  Array(
                    "MESS_NOT_AVAILABLE" => "Нет в продаже",
                    "IBLOCK_TYPE" => "catalog",
                    "IBLOCK_ID" => "4",
                    "SECTION_ID" => "",
                    "SECTION_CODE" => "",
                    "SECTION_USER_FIELDS" => array(),
                    "ELEMENT_SORT_FIELD" => "sort",
                    "ELEMENT_SORT_ORDER" => "asc",
                    "ELEMENT_SORT_FIELD2" => "id",
                    "ELEMENT_SORT_ORDER2" => "desc",
                    "FILTER_NAME" => "searchFilter",
                    "INCLUDE_SUBSECTIONS" => "Y",
                    "SHOW_ALL_WO_SECTION" => "Y",
                    "SECTION_URL" => "",
                    "DETAIL_URL" => "/catalog/#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
                    "BASKET_URL" => "/personal/basket.php",
                    "ACTION_VARIABLE" => "action",
                    "PRODUCT_ID_VARIABLE" => "id",
                    "PRODUCT_QUANTITY_VARIABLE" => "quantity",
                    "PRODUCT_PROPS_VARIABLE" => "prop",
                    "SECTION_ID_VARIABLE" => "SECTION_ID",
                    "META_KEYWORDS" => "-",
                    "META_DESCRIPTION" => "-",
                    "BROWSER_TITLE" => "",
                    "SET_BROWSER_TITLE" => "N",
                    "ADD_SECTIONS_CHAIN" => "N",
                    "DISPLAY_COMPARE" => "N",
                    "SET_TITLE" => "Y",
                    "SET_STATUS_404" => "N",
                    "PAGE_ELEMENT_COUNT" => $arParams["PAGE_RESULT_COUNT"], //count($arResult["ITEM_IDS"])
                    "LINE_ELEMENT_COUNT" => 3,
                    "PROPERTY_CODE" => array(),
                    "OFFERS_LIMIT" => "5",
                    "PRICE_CODE" => array("BASE","DISCOUNT"),
                    "USE_PRICE_COUNT" => "N",
                    "SHOW_PRICE_COUNT" => "1",
                    "PRICE_VAT_INCLUDE" => "Y",
                    "PRODUCT_PROPERTIES" => array("USER_OFFER"),
                    "USE_PRODUCT_QUANTITY" => "N",
                    "CACHE_TYPE" => "A",
                    "CACHE_TIME" => "36000000",
                    "CACHE_FILTER" => "N",
                    "CACHE_GROUPS" => "N",
                    "PAGER_TEMPLATE" => ".default",
                    "DISPLAY_TOP_PAGER" => "N",
                    "DISPLAY_BOTTOM_PAGER" => "Y",
                    "PAGER_TITLE" => "Страница",
                    "PAGER_SHOW_ALWAYS" => "N",
                    "PAGER_DESC_NUMBERING" => "N",
                    "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
                    "PAGER_SHOW_ALL" => "N",
                    "HIDE_NOT_AVAILABLE" => "N",
                    "CONVERT_CURRENCY" => "N",
                    "AJAX_OPTION_JUMP" => "N",
                    "AJAX_OPTION_STYLE" => "Y",
                    "AJAX_OPTION_HISTORY" => "N"
                    )
                );?>
            </div>
		<?endforeach;?>

	<?endif;?>

    <?if(!empty($arResult['EVENTS'])):?>
        <?
        $arFilter = [
            'IBLOCK_ID' => Settings::IBLOCK_ID_EVENTS_NEW,
            'ID' => $arResult['EVENTS']
        ];
        $APPLICATION->IncludeComponent(
            "devinsight:elements.list",
            "eventsListDesktop",
            [
                'mode' => 'archive',
                'flagHideHeader' => true,
                'addHeaderLabel' => 'Предстоящие мероприятия',
                'arFilter' => $arFilter,
                'arSelectProperties' => [
                    'DESKTOP_LIST_NAME',
                    'DESKTOP_LIST_DOCTOR',
                    'DESKTOP_LIST_DOCTOR_SPEC',
                    'DESKTOP_LIST_DATE',
                    'DESKTOP_LIST_PLACE',
                    'DESKTOP_LIST_PRICE',
                    'DESKTOP_LIST_IMAGE',
                    'DESKTOP_LIST_CITY',
                ],
                'arNav' => [
                    'nTopCount' => 30
                ],
                'arOrder' => [
                    'SORT' => 'ASC'
                ],

            ]
        );

        $arFilter = [
            'IBLOCK_ID' => Settings::IBLOCK_ID_EVENTS_NEW,
            '!PROPERTY_ARCHIVE_FLAG' => false,
            'ACTIVE_DATE' => '',
            'ID' => $arResult['EVENTS']
        ];
        $APPLICATION->IncludeComponent(
            "devinsight:elements.list",
            "eventsListDesktop",
            [
                'arFilter' => $arFilter,
                'addHeaderLabel' => 'Архивные мероприятия',
                'arSelectProperties' => [
                    'DESKTOP_LIST_NAME',
                    'DESKTOP_LIST_DOCTOR',
                    'DESKTOP_LIST_DOCTOR_SPEC',
                    'DESKTOP_LIST_DATE',
                    'DESKTOP_LIST_PLACE',
                    'DESKTOP_LIST_PRICE',
                    'DESKTOP_LIST_IMAGE',
                    'DESKTOP_LIST_CITY',
                    'ARCHIVE_FLAG_NO_DETAIL',
                ],
                'arNav' => [
                    'nTopCount' => 15
                ],
                'arOrder' => [
                    'SORT' => 'ASC'
                ],
                'template' => [
                    'url' => 'archive/'
                ],
                'mode' => 'archive',
                'flagHideHeader' => true,


            ]
        );
        ?>
    <?endif;?>
<?endif;?>
</div>
