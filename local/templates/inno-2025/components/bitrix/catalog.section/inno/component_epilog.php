<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Catalog\SubscribeTable;
use Bitrix\Catalog\Product\SubscribeManager;

/**
 * @var array $arParams
 * @var array $templateData
 * @var string $templateFolder
 * @var CatalogSectionComponent $component
 */

global $APPLICATION;

if (isset($templateData['TEMPLATE_THEME']))
{
	$APPLICATION->SetAdditionalCSS($templateFolder.'/themes/'.$templateData['TEMPLATE_THEME'].'/style.css');
	$APPLICATION->SetAdditionalCSS('/bitrix/css/main/themes/'.$templateData['TEMPLATE_THEME'].'/style.css', true);
}

if (!empty($templateData['TEMPLATE_LIBRARY']))
{
	$loadCurrency = false;
	if (!empty($templateData['CURRENCIES']))
	{
		$loadCurrency = \Bitrix\Main\Loader::includeModule('currency');
	}

	CJSCore::Init($templateData['TEMPLATE_LIBRARY']);

	if ($loadCurrency)
	{
		?>
		<script>
			BX.Currency.setCurrencies(<?=$templateData['CURRENCIES']?>);
		</script>
		<?
	}
}

//	lazy load and big data json answers
$request = \Bitrix\Main\Context::getCurrent()->getRequest();
if ($request->isAjaxRequest() && ($request->get('action') === 'showMore' || $request->get('action') === 'deferredLoad'))
{
	$content = ob_get_contents();
	ob_end_clean();

	list(, $itemsContainer) = explode('<!-- items-container -->', $content);
	list(, $paginationContainer) = explode('<!-- pagination-container -->', $content);
	list(, $epilogue) = explode('<!-- component-end -->', $content);

	if ($arParams['AJAX_MODE'] === 'Y')
	{
		$component->prepareLinks($paginationContainer);
	}

	$component::sendJsonAnswer(array(
		'items' => $itemsContainer,
		'pagination' => $paginationContainer,
		'epilogue' => $epilogue,
	));
}

global $USER;
$userId = $USER->GetID();
$subsctibed = $subID = [];

if ($userId > 0){
    foreach ($arResult['LIST'] as $k => $item) {

        $filter = array(
            'ITEM_ID' => $item['ID'],
            '=SITE_ID' => SITE_ID,
            /*array(
                'LOGIC' => 'OR',
                array('=DATE_TO' => false),
                array('>DATE_TO' => date($DB->dateFormatToPHP(\CLang::getDateFormat('FULL')), time()))
            )*/
        );

        if ($userId > 0)
            $filter['USER_ID'] = $userId;
        else{
            if (!empty($_SESSION['SUBSCRIBE_PRODUCT']['TOKEN']) && !empty($_SESSION['SUBSCRIBE_PRODUCT']['USER_CONTACT'])){
                $filter['=Bitrix\Catalog\SubscribeAccessTable:SUBSCRIBE.TOKEN'] = $_SESSION['SUBSCRIBE_PRODUCT']['TOKEN'];
                $filter['=Bitrix\Catalog\SubscribeAccessTable:SUBSCRIBE.USER_CONTACT'] = $_SESSION['SUBSCRIBE_PRODUCT']['USER_CONTACT'];
            }else{
                $item['IS_SUBSCRIBED'] = false;
            }
        }

        $queryObject = SubscribeTable::getList(array('select' => array('*'), 'filter' => $filter));
        $subscribeManager = new SubscribeManager;
        $listRealItemId = [];

        while ($subscribe = $queryObject->fetch()) {
            $id = $subscribe['ITEM_ID'];

            $subscribeManager->setSessionOfSibscribedProducts($id);
            $listRealItemId[] = $id;
            $subID[$id] = $subscribe['ID'];
        }

        if (in_array($item['ID'], $listRealItemId)){
            $item['IS_SUBSCRIBED'] = true;
            $subsctibed[] = $item['ID'];
        }else{
            $item['IS_SUBSCRIBED'] = false;
        }
    }

    if(!empty($subsctibed)){
        ?><script>
            let sub = [<?=implode(',',$subsctibed)?>];
            let subscribed = <?=CUtil::PHPToJSObject($subID); // передаем массив в JS?>;

            for (let i = 0; i < sub.length; i++){
                var el = document.querySelector('.js--product[data-parentid="' + sub[i] + '"]')
                if(!!el){
                    el.classList.add('--subscribed')
                    if(!!subscribed[sub[i]]){
                        el.setAttribute('data-sub', subscribed[sub[i]])
                    }
                }else{
                    el.classList.remove('--subscribed')
                }
            }
        </script><?php
    }
}