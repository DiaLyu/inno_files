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

$job = Job::findJob($sitemapId);

if ($job)
{
    $job->doStep();
}