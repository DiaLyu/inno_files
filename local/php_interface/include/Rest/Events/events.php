<?php
if (!defined('B_PROLOG_INCLUDED')) return;

/**
 *	D7 события
 */
$eventManager = \Bitrix\Main\EventManager::getInstance();

/**
 *	Base
 */
//Действия при загрузке страницы
$eventManager->addEventHandler('main', 'OnPageStart', ['Rest\Main\Init', 'OnPageStartHandler']);
$eventManager->addEventHandler('main', 'OnPageStart', ['Rest\Main\Init', 'RedirectHandler']);

$eventManager->addEventHandler('main', 'OnBuildGlobalMenu', ['Rest\Main\Init', 'OnBuildGlobalMenuHandler']);

// Убираем атрибут type у ресурсов js в соответствии с html5
// Скрипт для замены текста на клиенте (в том числе в AJAX-вставках)
$eventManager->addEventHandler('main', 'OnEndBufferContent', ['Rest\Main\Init', 'OnEndBufferContentHandler']);

// Установка канониклов
$eventManager->addEventHandler('main', 'OnEpilog', ['Rest\Main\Init', 'setCanonical']);

// Установка last modified
$eventManager->addEventHandler('main', 'OnEpilog', ['Rest\Main\Init', 'SetLastModified'], 99);
$eventManager->addEventHandler('main', 'OnEpilog', ['Rest\Main\Init', 'LastModifiedOnIndexPage']);

/**
 *	Ограничения магазина
 */
//Показываем только группе пользователей
$eventManager->addEventHandler("sale", "onSalePaySystemRestrictionsClassNamesBuildList", ['Rest\Catalog\Admin', 'onSalePaySystemRestrictionsClassNamesBuildListHandler']);
$eventManager->addEventHandler("sale", "onSaleDeliveryRestrictionsClassNamesBuildList", ['Rest\Catalog\Admin', 'onSaleDeliveryRestrictionsClassNamesBuildListHandler']);

//Исключаем группу пользователей
$eventManager->addEventHandler("sale", "onSalePaySystemRestrictionsClassNamesBuildList", ['Rest\Catalog\Admin', 'onSalePaySystemRestrictionsClassNamesBuildListHandler2']);
$eventManager->addEventHandler("sale", "onSaleDeliveryRestrictionsClassNamesBuildList", ['Rest\Catalog\Admin', 'onSaleDeliveryRestrictionsClassNamesBuildListHandler2']);

/**
 *	Каталог
 */
$eventManager->addEventHandler("catalog", "OnGetOptimalPriceResult", ['Rest\Catalog\Price', 'OnGetOptimalPriceResultHandler']);

/**
 *	Корзина
 */
$eventManager->addEventHandler("sale", "OnBeforeBasketAdd", ['Rest\Catalog\Basket', 'OnBeforeBasketAddHandler']);

/**
 *	Заказы
 */
//При сохранении заказа, если он оформлен через юкассу, то сразу ставим признак PAID = Y
//$eventManager->addEventHandler("sale", "OnSaleOrderSaved", ['Rest\Catalog\Order', 'onSaleOrderSavedHandler']);

//Если клиент является клиентом дистрибьютора запишем это в заказ и HL
$eventManager->addEventHandler("sale", "OnOrderSave", ['Rest\Catalog\Order', 'OnOrderSaveHandler']);
$eventManager->addEventHandler("sale", "OnOrderSave", ['Rest\Catalog\Order', 'removeConverterXMLID']);
$eventManager->addEventHandler("sale", "OnOrderSave", ['Rest\Catalog\Order', 'AddOrderByDistributor']);

//Способ оплаты и доставки в комментарий менеджера
$eventManager->addEventHandler("sale", "OnSaleOrderBeforeSaved", ['Rest\Catalog\Order', 'OnSaleOrderBeforeSavedHandler']);

// изменение полей курса в заказе перед отправкой в юкассу
$eventManager->addEventHandler("sale", "OnSaleCheckPrepareData", ['Rest\Catalog\Order', 'OnSaleCheckPrepareDataHandler']);

//Заказы дистрибьютора не попадают в 1С
$eventManager->addEventHandler("sale", "OnBeforeOrderAdd", ['Rest\Catalog\Order', 'OnBeforeOrderAddHandler']);

$eventManager->addEventHandlerCompatible("sale", "OnSaleComponentOrderResultPrepared", ['Rest\Catalog\Order', 'OnSaleComponentOrderResultPreparedHandler']);

/**
 *	Пользователь
 */
$eventManager->addEventHandler("main", "OnAfterUserRegister", ['Rest\User', 'OnAfterUserRegisterHandler']);
$eventManager->addEventHandler("main", "OnBeforeUserUpdate", ['Rest\User', 'OnBeforeUserUpdateHandler']);
$eventManager->addEventHandler("main", "OnBeforeUserRegister", ['Rest\User', 'BeforeUserRegisterHandler']);
$eventManager->addEventHandler("main", "OnBeforeUserAdd", ['Rest\User', 'OnBeforeUserAddHandler']);

//При регистрации пользователя запрещаем ссылки, ограничиваем длину фио, фио должны быть разными
$eventManager->addEventHandler("main", "OnBeforeUserRegister", ['Rest\User', 'OnBeforeUserRegisterHandler']);

/**
 *	Почта
 */
//Отправка почтового шаблона ID=33. Тип - новый заказ
$eventManager->addEventHandler("sale", "OnOrderNewSendEmail", ['Rest\Message\Mail', 'OnOrderNewSendEmailHendler']);
$eventManager->addEventHandler("main", "OnBeforeEventSend", ['Rest\Message\Mail', 'OnBeforeEventSend']);

/**
 *	DevInsight
 */
$eventManager->addEventHandler("main", "OnAfterUserLogin", ['Rest\DevInsight\App', 'onAppLogin']);

/**
 *	Обмен 1С
 */
//$eventManager->addEventHandler("catalog", "OnSuccessCatalogImport1C", ['Rest\Transfer\F1C', 'startConverter']);
$eventManager->addEventHandler("catalog", "OnSuccessCatalogImport1C", ["Rest\Catalog\DevInSight","finish1C"]);
$eventManager->addEventHandler("iblock", "OnAfterIBlockElementImportXML", ["Rest\Catalog\DevInSight","updElemFields"]);
$eventManager->addEventHandler("iblock", "OnBeforeIBlockElementUpdate",  ["Rest\Catalog\DevInSight","exchangeIblockElementLogic"]);
$eventManager->addEventHandler("catalog", "OnSuccessCatalogImport1C", ["Rest\Catalog\DevInSight", "syncOffersToSku"]);

//Хрен знает почему - но ьез этого хука сносятся категории
$eventManager->addEventHandler("iblock", "OnBeforeIBlockElementAdd",  ["Rest\Catalog\DevInSight","exchangeIblockElementLogic"]);

/**
 *	ИБ
 */
// Копируем картинки при копировании инфоблоков
$eventManager->addEventHandler("iblock", "OnBeforeIBlockElementAdd", ['Rest\Iblock\Element', 'OnBeforeIBlockElementAddHandler']);

$eventManager->addEventHandler("iblock", "OnBeforeIBlockSectionUpdate", ['Rest\Iblock\Section', 'removeFrankenstain']);
$eventManager->addEventHandler("iblock", "OnAfterIBlockSectionUpdate", ['Rest\Iblock\Section', 'OnAfterIBlockSectionUpdateHandler']);
$eventManager->addEventHandler("iblock", "OnAfterIBlockElementUpdate", ['Rest\Iblock\Element', 'AfterIBlockElementUpdateHandler']);

/*
 * Поиск
 * */
//При индексации исключаю из индекса товары из корня
$eventManager->addEventHandler('search', 'BeforeIndex', ['Rest\Search', 'BeforeIndexHandler']);

$eventManager->addEventHandler('main','OnBeforeEndBufferContent','callOnBeforeEndBufferContent');
function callOnBeforeEndBufferContent()
{
    $isDevServ = \Bitrix\Main\Config\Option::get('main', 'update_devsrv');
    if ($isDevServ === 'Y')
    {
      global $APPLICATION;
      $APPLICATION->SetPageProperty("robots", "noindex, nofollow");
  
      file_put_contents(
        $_SERVER['DOCUMENT_ROOT'] . '/robots.txt',
        'User-Agent: *' . PHP_EOL . 'Disallow: /' . PHP_EOL
      );
    }
}