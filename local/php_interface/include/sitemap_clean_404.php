<?php
/**
 * Очистка sitemap от URL с 404/410.
 * Крон: * * * * *  php -f .../sitemap_clean_404.php >> /home/bitrix/sitemap_clean.log 2>&1
 */

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../../');

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('BX_CRONTAB_SUPPORT', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;
use Bitrix\Seo\Sitemap\Job;

Loader::includeModule('seo');

// ========== НАСТРОЙКИ ==========
$sitemapId     = 2;
$indexFile     = $_SERVER['DOCUMENT_ROOT'] . '/sitemap.xml';
$stateFile     = __DIR__ . '/sitemap_clean.state';
$lockFile      = __DIR__ . '/sitemap_clean.lock';
$logCodesFile  = __DIR__ . '/sitemap_clean_codes.log'; // детальный лог кодов (можно отключить)
$removeCodes   = [404, 410];
$concurrency   = 15;
$retries       = 1;          // повторов при code=0
$connectTimeout = 5;
$timeout       = 20;

$lock = fopen($lockFile, 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    exit;
}

if (Job::findJob($sitemapId)) {
    exit; // генерация ещё идёт
}

if (!is_file($indexFile)) {
    exit;
}

clearstatcache(true, $indexFile);
$lastClean = is_file($stateFile) ? (int)file_get_contents($stateFile) : 0;
if (filemtime($indexFile) <= $lastClean) {
    exit; // sitemap не обновлялся
}

$ns = 'http://www.sitemaps.org/schemas/sitemap/0.9';

// --- файлы из индекса
$files = [];
$index = new DOMDocument();
if (!$index->load($indexFile)) {
    exit;
}

$locs = $index->getElementsByTagNameNS($ns, 'loc');
if ($locs->length === 0) {
    $locs = $index->getElementsByTagName('loc'); // fallback
}

foreach ($locs as $loc) {
    $path = parse_url(trim($loc->nodeValue), PHP_URL_PATH);
    if (!$path) {
        continue;
    }
    $local = $_SERVER['DOCUMENT_ROOT'] . $path;
    if (is_file($local)) {
        $files[] = $local;
    }
}

if (!$files) {
    // иногда индекс — один urlset, а не sitemapindex
    $files[] = $indexFile;
}

$totalRemoved = 0;
$codeStats    = []; // code => count

foreach ($files as $file) {
    $dom = new DOMDocument();
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;

    if (!$dom->load($file)) {
        continue;
    }

    $urlNodes = $dom->getElementsByTagNameNS($ns, 'url');
    if ($urlNodes->length === 0) {
        $urlNodes = $dom->getElementsByTagName('url');
    }

    $nodes = [];
    foreach ($urlNodes as $urlNode) {
        $locList = $urlNode->getElementsByTagNameNS($ns, 'loc');
        if ($locList->length === 0) {
            $locList = $urlNode->getElementsByTagName('loc');
        }
        $loc = $locList->item(0);
        if ($loc) {
            $url = trim($loc->nodeValue);
            if ($url === '') {
                continue;
            }
            $nodes[$url][] = $urlNode;
        }
    }

    if (!$nodes) {
        continue;
    }

    // HTTP-проверка только уникальных URL
    $codes = checkUrls(array_keys($nodes), $concurrency, $retries, $connectTimeout, $timeout);

    $removed = 0;
    foreach ($codes as $url => $code) {
        $codeStats[$code] = ($codeStats[$code] ?? 0) + 1;

        if (!in_array($code, $removeCodes, true)) {
            continue;
        }

        foreach ($nodes[$url] as $urlNode) {
            if ($urlNode->parentNode) {
                $urlNode->parentNode->removeChild($urlNode);
                $removed++;
            }
        }
    }

    if ($removed > 0) {
        $tmp = $file . '.tmp.' . getmypid();
        if ($dom->save($tmp) !== false) {
            rename($tmp, $file);
            $totalRemoved += $removed;
        } else {
            @unlink($tmp);
        }
    }
}

// фиксируем только после полного прохода
file_put_contents($stateFile, (string)time());

$statsLine = [];
ksort($codeStats);
foreach ($codeStats as $c => $n) {
    $statsLine[] = "{$c}:{$n}";
}

echo date('c') . " removed {$totalRemoved} URL(s); codes: " . implode(', ', $statsLine) . "\n";

flock($lock, LOCK_UN);
fclose($lock);


/**
 * GET-запросы пачками. Тело ответа выбрасываем.
 * Возвращает [url => http_code], 0 = сеть/таймаут после ретраев.
 */
function checkUrls(
        array $urls,
        int $concurrency,
        int $retries,
        int $connectTimeout,
        int $timeout
    ): array {
    $codes = array_fill_keys($urls, 0);
    $pending = $urls;

    for ($attempt = 0; $attempt <= $retries; $attempt++) {
        if (!$pending) {
            break;
        }

        $nextPending = [];

        foreach (array_chunk($pending, $concurrency) as $chunk) {
            $mh = curl_multi_init();
            $handles = [];

            foreach ($chunk as $url) {
                $ch = curl_init();

                $requestUrl = $url;
                $headers = [
                    'Accept: text/html,application/xhtml+xml',
                    'Connection: close',
                ];

                curl_setopt_array($ch, [
                    CURLOPT_URL            => $requestUrl,
                    CURLOPT_HTTPGET        => true,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => false,
                    CURLOPT_CONNECTTIMEOUT => $connectTimeout,
                    CURLOPT_TIMEOUT        => $timeout,
                    CURLOPT_USERAGENT      => 'SitemapCleaner/2.0',
                    CURLOPT_HTTPHEADER     => $headers,
                    CURLOPT_ENCODING       => '',
                    // тело не нужно — обрезаем чтением в никуда через WRITEFUNCTION
                    CURLOPT_WRITEFUNCTION  => static function ($ch, $data) {
                        return strlen($data);
                    },
                ]);

                curl_multi_add_handle($mh, $ch);
                $handles[$url] = $ch;
            }

            do {
                $status = curl_multi_exec($mh, $running);
                if ($running) {
                    curl_multi_select($mh, 1.0);
                }
            } while ($running && $status === CURLM_OK);

            foreach ($handles as $url => $ch) {
                $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
                $errno = curl_errno($ch);

                if ($code > 0) {
                    $codes[$url] = $code;
                } else {
                    // сеть/таймаут — на повтор
                    $codes[$url] = 0;
                    $nextPending[] = $url;
                }

                curl_multi_remove_handle($mh, $ch);
                curl_close($ch);
            }

            curl_multi_close($mh);
        }

        $pending = $nextPending;
    }

    return $codes;
}