<?php namespace Rest\Main;

/**
 * Класс для работы с событиями при запуске страницы
 */
class Init
{
    /**
     * Обработчик события до загрузки пролога
     * @param $data array
     */
    public static function OnPageStartHandler()
    {
        global $WEBP;

        /* Проверяем поддержку webp */
        if( strpos( $_SERVER['HTTP_ACCEPT'], 'image/webp' )!== false || strpos( $_SERVER['HTTP_USER_AGENT'], ' Chrome/' )!== false ) {
            $WEBP = true; // webp поддерживается
        } else {
            $WEBP = false; // webp не поддерживается
        }
    }

    /**
     * Определяем принадлежность страницы к старой верстке
     * @param $data array
     */
    public static function isOldPage()
    {
        global $APPLICATION;

        if (
            \CSite::InDir('/basket/')
            || \CSite::InDir('/order/')
            || \CSite::InDir('/personal/')
            || \CSite::InDir('/search/')
            || \CSite::InDir('/catalog/')
            || \CSite::InDir('/catalog/special/')
            || \CSite::InDir('/education/')
            || \CSite::InDir('/inno-digital/')
            || \CSite::InDir('/contacts/')
            || \CSite::InDir('/lecturers/')
            || \CSite::InDir('/news/')
            || \CSite::InDir('/auth/')
            || $APPLICATION->GetCurPage(false) === '/'
        ){
            return true;
        }else{
            return false;
        }
    }

    /**
     * Определяем что мы в корзине или оформлении заказа
     * @param $data array
     */
    public static function isOrderPage()
    {
        global $APPLICATION;

        if (
            \CSite::InDir('/basket/')
            || \CSite::InDir('/order/')
            || \CSite::InDir('/personal/cart/')
            || \CSite::InDir('/personal/cart/order/')
        ){
            return true;
        }else{
            return false;
        }
    }

    public static function OnBuildGlobalMenuHandler(&$adminMenu, &$moduleMenu)
    {
        $moduleMenu[] = array(
            "parent_menu" => "global_menu_services", // поместим в раздел "Сервис"
            "section" => "Сопутствующие товары",
            "sort" => 1100,                    // сортировка пункта меню
            "url" => "/bitrix/admin/cat_related.php",  // ссылка на пункте меню
            "text" => 'Сопутствующие товары',       // текст пункта меню
            "title" => 'Сопутствующие товары', // текст всплывающей подсказки
            "items" => array()          // остальные уровни меню сформируем ниже.
        );
    }

    // Убираем атрибут type у ресурсов js в соответствии с html5
    // Скрипт для замены текста на клиенте (в том числе в AJAX-вставках)
    public static function OnEndBufferContentHandler(&$content)
    {
        // Скрипт для замены текста на клиенте (в том числе в AJAX-вставках)
        $script = <<<JS
<script>
(function(){
  const FROM = /по запросу/gi;
  const TO = 'бесплатно';

  function replaceInNode(node) {
    if (node.nodeType === Node.TEXT_NODE) {
      const text = node.nodeValue;
      if (FROM.test(text)) node.nodeValue = text.replace(FROM, TO);
      FROM.lastIndex = 0;
      return;
    }
    if (node.nodeType === Node.ELEMENT_NODE) {
      const tag = node.tagName;
      if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'IFRAME') return;
      for (let i = 0; i < node.childNodes.length; i++) replaceInNode(node.childNodes[i]);
    }
  }

  function runReplace() {
    replaceInNode(document.body);
  }

  const mo = new MutationObserver((mutations) => {
    for (const m of mutations) {
      if (m.type === 'childList') {
        m.addedNodes.forEach(n => replaceInNode(n));
      } else if (m.type === 'characterData') {
        replaceInNode(m.target);
      }
    }
  });

  document.addEventListener('DOMContentLoaded', () => {
    runReplace();
    mo.observe(document.body, {subtree:true, childList:true, characterData:true});
  });

  if (document.readyState === 'interactive' || document.readyState === 'complete') {
    runReplace();
    mo.observe(document.body, {subtree:true, childList:true, characterData:true});
  }
})();
</script>
JS;

        // Вставляем перед </body>
        $content = str_ireplace('</body>', $script . '</body>', $content);

        // Убираем атрибут type у ресурсов js в соответствии с html5
        $content = str_replace(" type=\"text/javascript\"", false, $content);
        $content = str_replace("<meta http-equiv=\"Content-Type\" content=\"text/html; charset=UTF-8\" />", false, $content);
    }

    public static function setCanonical() {
      global $APPLICATION;

      if ($APPLICATION->GetPageProperty('canonical')) {
          return;
      }

      $request = \Bitrix\Main\Context::getCurrent()->getRequest();
      $host = preg_replace('/:\d+$/', '', $request->getHttpHost());

      $APPLICATION->AddHeadString(
          '<link rel="canonical" href="https://' . $host . $APPLICATION->GetCurPage() . '">',
          true
      );
  }

  public static function SetLastModified() {
		global $lastModified;
 
		// if (!$lastModified) $lastModified=time()-rand(1000, 100000);
 
		if ($lastModified)
		{
			// header("Cache-Control: public");
			header('Last-Modified: '.gmdate('D, d M Y H:i:s', $lastModified).' GMT');
 
			if (isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) && strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE']) >= $lastModified) {
				header('HTTP/1.1 304 Not Modified'); exit();
			}
		}
	}

  public static function LastModifiedOnIndexPage() {
    global $APPLICATION, $lastModified;

    if ($APPLICATION->GetCurPage(false) !== '/') {
        return;
    }
    
    $dates = [];

    // получение дат изменения у подключаемых файлов + index.php
    $files = [
        $_SERVER['DOCUMENT_ROOT'] . '/index.php',
        $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/header.php',
        $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/footer.php',
        // другие include-файлы главной
    ];
    foreach ($files as $file) {
        if (file_exists($file)) {
            $dates[] = filemtime($file);
        }
    }
    
    // берём дату последнего элемента каждого ИБ на главной 
    // баннеры на главной
    $res = \CIBlockElement::GetList(
        ['TIMESTAMP_X' => 'DESC'],
        [
            'IBLOCK_ID' => \Settings::IBLOCK_ID_BANNERS_MAIN_SITE,
            'ACTIVE' => 'Y',
        ],
        false,
        ['nTopCount' => 1],
        ['TIMESTAMP_X']
    );
    if ($el = $res->Fetch()) {
        $dates[] = MakeTimeStamp($el['TIMESTAMP_X']);
    }

    // Курсы
    $res = \CIBlockElement::GetList(
        ['TIMESTAMP_X' => 'DESC'],
        [
            'IBLOCK_ID' => COURSES_IB,
            'ACTIVE' => 'Y',
            '!PROPERTY_BANNER_ON_MAIN' => false,
        ],
        false,
        ['nTopCount' => 1],
        ['TIMESTAMP_X']
    );
    if ($el = $res->Fetch()) {
        $dates[] = MakeTimeStamp($el['TIMESTAMP_X']);
    }

    // Спецпредложения
    $res = \CIBlockElement::GetList(
        ['TIMESTAMP_X' => 'DESC'],
        [
            'IBLOCK_ID' => \Settings::IBLOCK_ID_CATALOG,
            'ACTIVE' => 'Y',
            '!PROPERTY_TOVAR_YAVLYAETSYA_SPETSPREDLOZHENIEM' => false,
            '>CATALOG_QUANTITY' => 0,
            '>CATALOG_PRICE_7' => 0
        ],
        false,
        ['nTopCount' => 1],
        ['TIMESTAMP_X']
    );
    if ($el = $res->Fetch()) {
        $dates[] = MakeTimeStamp($el['TIMESTAMP_X']);
    }

    // Новости
    $res = \CIBlockElement::GetList(
        ['TIMESTAMP_X' => 'DESC'],
        [
            'IBLOCK_ID' => \Settings::IBLOCK_ID_NEWS,
            'ACTIVE' => 'Y',
            '!PROPERTY_SHOW_ON_MAIN' => false
        ],
        false,
        ['nTopCount' => 1],
        ['TIMESTAMP_X']
    );
    if ($el = $res->Fetch()) {
        $dates[] = MakeTimeStamp($el['TIMESTAMP_X']);
    }

    // итог
    if ($dates) {
      $lastModified = max($dates);
      
      header('Last-Modified: '.gmdate('D, d M Y H:i:s', $lastModified).' GMT');

      if (isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) && strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE']) >= $lastModified) {
        header('HTTP/1.1 304 Not Modified'); exit();
      }
    }
  }

  public static function RedirectHandler() {
    // Редмрект с https://site.ru/eduCATION/ на https://site.ru/education/
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    if (
        str_starts_with(strtolower($path), '/api/') ||
        str_starts_with(strtolower($path), '/local/') ||
        str_starts_with(strtolower($path), '/ajax/')
    ) {
        return;
    }

    if ($path !== strtolower($path)) {
        $target = strtolower($path);

        if (!empty($_SERVER['QUERY_STRING'])) {
            $target .= '?' . $_SERVER['QUERY_STRING'];
        }

        LocalRedirect($target, true, '301 Moved Permanently');
    }
  }
}