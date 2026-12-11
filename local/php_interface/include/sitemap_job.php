<?php

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../../');

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('BX_CRONTAB_SUPPORT', true);

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;
use Bitrix\Seo\Sitemap\Job;

Loader::includeModule('seo');

$sitemapId = 2;

// Не создаём новую задачу, если старая ещё выполняется
if (!Job::findJob($sitemapId))
{
    Job::addJob($sitemapId);
}