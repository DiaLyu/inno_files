<?php

namespace Comly\ImageConverter\Domain;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

enum TargetFormat: string
{
    case Webp = 'webp';
    case Avif = 'avif';

    public function mimeType(): string
    {
        return 'image/' . $this->value;
    }

    public function extension(): string
    {
        return $this->value;
    }

    /**
     * @param string[] $values
     * @return self[]
     */
    public static function listFrom(array $values): array
    {
        $formats = [];

        foreach ($values as $value) {
            $format = self::tryFrom(strtolower(trim((string) $value)));

            if ($format !== null) {
                $formats[$format->value] = $format;
            }
        }

        return array_values($formats);
    }

    /**
     * @param self[] $formats
     * @return string[]
     */
    public static function values(array $formats): array
    {
        return array_map(static fn (self $format): string => $format->value, $formats);
    }
}
