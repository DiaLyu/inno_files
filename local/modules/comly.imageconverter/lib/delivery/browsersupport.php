<?php

namespace Comly\ImageConverter\Delivery;

use Comly\ImageConverter\Domain\TargetFormat;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class BrowserSupport
{
    /**
     * Safari не шлёт image/webp и image/avif в Accept для HTML, поэтому смотрим на версию.
     */
    private const SAFARI_MIN_VERSION = [
        'webp' => 14,
        'avif' => 17,
    ];

    /**
     * @param TargetFormat[] $formats
     * @return TargetFormat[] форматы из $formats, которые поддерживает клиент
     */
    public static function filter(array $formats, string $acceptHeader, string $userAgent): array
    {
        $acceptHeader = strtolower($acceptHeader);
        $safariVersion = self::safariVersion($userAgent);

        return array_values(array_filter(
            $formats,
            static fn (TargetFormat $format): bool => str_contains($acceptHeader, $format->mimeType())
                || ($safariVersion !== null && $safariVersion >= self::SAFARI_MIN_VERSION[$format->value])
        ));
    }

    private static function safariVersion(string $userAgent): ?int
    {
        if (
            !str_contains($userAgent, 'Safari/')
            || preg_match('~(?:Chrome|Chromium|CriOS|FxiOS|Edg|OPR)/~', $userAgent)
            || !preg_match('~Version/(\d+)~', $userAgent, $match)
        ) {
            return null;
        }

        return (int) $match[1];
    }
}
