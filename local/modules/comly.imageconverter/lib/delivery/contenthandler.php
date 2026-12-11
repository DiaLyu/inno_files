<?php

namespace Comly\ImageConverter\Delivery;

use Bitrix\Main\Context;
use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Config\Settings;
use Comly\ImageConverter\Config\SettingsRepository;
use Comly\ImageConverter\Domain\QueuePriority;
use Comly\ImageConverter\ErrorLogger;
use Comly\ImageConverter\Module;
use Comly\ImageConverter\Queue\EnqueueBuffer;
use Comly\ImageConverter\Worker\Heartbeat;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * main:OnEndBufferContent: подмена ссылок на готовые варианты.
 * Картинки без варианта ставятся в очередь после отправки ответа.
 */
final class ContentHandler
{
    private const MAX_CONTENT_BYTES = 8 * 1024 * 1024;
    private const MAX_DISCOVERED_PER_HIT = 100;

    public static function onEndBufferContent(&$content): void
    {
        if (!is_string($content) || $content === '' || strlen($content) > self::MAX_CONTENT_BYTES) {
            return;
        }

        try {
            $settings = Module::get(SettingsRepository::class)->get();

            if (!$settings->enabled || !$settings->deliveryEnabled || !self::isApplicable($settings)) {
                return;
            }

            $content = self::process($content, $settings);
        } catch (\Throwable $exception) {
            ErrorLogger::log('DELIVERY', $exception);
        }
    }

    private static function process(string $content, Settings $settings): string
    {
        $request = Context::getCurrent()->getRequest();
        $server = Context::getCurrent()->getServer();

        $acceptedFormats = $settings->deliveryCheckAccept
            ? BrowserSupport::filter($settings->formats, (string) $server->get('HTTP_ACCEPT'), (string) $request->getUserAgent())
            : $settings->formats;

        if ($settings->deliveryCheckAccept && !headers_sent()) {
            header('Vary: Accept', false);
        }

        if ($acceptedFormats === [] && !$settings->lazyDiscovery) {
            return $content;
        }

        $paths = Module::get(Paths::class);
        $variantPaths = $paths->variantPaths();
        $locator = new VariantLocator(
            $paths->documentRoot,
            $paths->sourcePolicy($settings),
            $variantPaths,
            $acceptedFormats,
            $settings->formats,
        );

        $rewritten = (new HtmlRewriter($locator, $variantPaths->root(), self::ownHosts()))->rewrite($content);

        // Если воркер не запускается, не нагружаем БД на каждом хите.
        if (
            $settings->enabled
            && $settings->lazyDiscovery
            && ($missing = $locator->getMissing()) !== []
            && Module::get(Heartbeat::class)->isAlive()
        ) {
            Module::get(EnqueueBuffer::class)->add(
                array_fill_keys(array_slice($missing, 0, self::MAX_DISCOVERED_PER_HIT), null),
                $settings->formats,
                QueuePriority::PAGE,
                true
            );
        }

        return $rewritten;
    }

    private static function isApplicable(Settings $settings): bool
    {
        if (PHP_SAPI === 'cli' || (defined('ADMIN_SECTION') && ADMIN_SECTION === true)) {
            return false;
        }

        if (defined('COMLY_IMAGECONVERTER_SKIP_DELIVERY') && COMLY_IMAGECONVERTER_SKIP_DELIVERY === true) {
            return false;
        }

        if (!self::isHtmlResponse()) {
            return false;
        }

        $page = (string) parse_url((string) Context::getCurrent()->getRequest()->getRequestUri(), PHP_URL_PATH);

        if (str_starts_with($page, '/bitrix/')) {
            return false;
        }

        foreach ($settings->excludePages as $prefix) {
            if (str_starts_with($page, $prefix)) {
                return false;
            }
        }

        return true;
    }

    private static function isHtmlResponse(): bool
    {
        foreach (headers_list() as $header) {
            if (stripos($header, 'Content-Type:') === 0) {
                return stripos($header, 'text/html') !== false;
            }
        }

        return true;
    }

    /**
     * @return string[]
     */
    private static function ownHosts(): array
    {
        $hosts = [];
        $httpHost = (string) Context::getCurrent()->getRequest()->getHttpHost();

        if ($httpHost !== '') {
            $hosts[] = $httpHost;
            $hosts[] = preg_replace('/:\d+$/', '', $httpHost);
        }

        if (defined('SITE_SERVER_NAME') && SITE_SERVER_NAME !== '') {
            $hosts[] = SITE_SERVER_NAME;
        }

        return array_values(array_unique($hosts));
    }
}
