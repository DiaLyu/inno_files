<?php

namespace Comly\ImageConverter\Image;

use Comly\ImageConverter\Domain\TargetFormat;
use Imagick;
use RuntimeException;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class ImagickConverter implements ConverterInterface
{
    /** 6 заметно медленнее при почти том же размере. */
    private const WEBP_METHOD = '4';
    /** 0 - медленно, 9 - быстро. */
    private const AVIF_SPEED = '6';

    /** Явный декодер, чтобы ImageMagick не определял формат (SVG, MVG) по содержимому. */
    private const DECODERS = ['image/jpeg' => 'jpeg', 'image/png' => 'png'];

    private const MAX_ICC_BYTES = 1024 * 1024;

    private static bool $limitsApplied = false;

    public function __construct(private readonly int $memoryLimitMb)
    {
    }

    public static function isAvailable(): bool
    {
        return extension_loaded('imagick') && class_exists(Imagick::class);
    }

    public function supports(TargetFormat $format): bool
    {
        return self::isAvailable() && in_array(strtoupper($format->value), Imagick::queryFormats(), true);
    }

    public function convert(ConversionRequest $request): void
    {
        $this->applyResourceLimits();

        $decoder = self::DECODERS[$request->sourceMime] ?? null;

        if ($decoder === null) {
            throw new RuntimeException('Unsupported source type.');
        }

        $image = new Imagick();

        try {
            $image->readImage($decoder . ':' . $request->sourceFile);
            $image->setFirstIterator();
            $this->autoOrient($image);
            $this->stripMetadataKeepingColorProfile($image);

            $image->setImageFormat($request->format->value);

            if ($request->format === TargetFormat::Webp) {
                $image->setOption('webp:method', self::WEBP_METHOD);
                $image->setOption('webp:lossless', $request->lossless ? 'true' : 'false');
            } else {
                $image->setOption('heic:speed', self::AVIF_SPEED);
                $image->setOption('heic:lossless', $request->lossless ? 'true' : 'false');
            }

            if (!$request->lossless) {
                $image->setImageCompressionQuality($request->quality);
            }

            if (!$image->writeImage($request->targetFile)) {
                throw new RuntimeException('Imagick did not write the result.');
            }
        } finally {
            $image->clear();
        }
    }

    /**
     * По умолчанию Imagick использует все ядра (OpenMP) и память без ограничений.
     */
    private function applyResourceLimits(): void
    {
        if (self::$limitsApplied) {
            return;
        }

        $bytes = $this->memoryLimitMb * 1024 * 1024;
        Imagick::setResourceLimit(Imagick::RESOURCETYPE_MEMORY, $bytes);
        Imagick::setResourceLimit(Imagick::RESOURCETYPE_MAP, $bytes * 2);

        if (defined(Imagick::class . '::RESOURCETYPE_THREAD')) {
            Imagick::setResourceLimit(Imagick::RESOURCETYPE_THREAD, 1);
        }

        self::$limitsApplied = true;
    }

    private function autoOrient(Imagick $image): void
    {
        switch ($image->getImageOrientation()) {
            case Imagick::ORIENTATION_TOPRIGHT:
                $image->flopImage();
                break;
            case Imagick::ORIENTATION_BOTTOMRIGHT:
                $image->rotateImage('#000', 180);
                break;
            case Imagick::ORIENTATION_BOTTOMLEFT:
                $image->flipImage();
                break;
            case Imagick::ORIENTATION_LEFTTOP:
                $image->transposeImage();
                break;
            case Imagick::ORIENTATION_RIGHTTOP:
                $image->rotateImage('#000', 90);
                break;
            case Imagick::ORIENTATION_RIGHTBOTTOM:
                $image->transverseImage();
                break;
            case Imagick::ORIENTATION_LEFTBOTTOM:
                $image->rotateImage('#000', -90);
                break;
            default:
                return;
        }

        $image->setImageOrientation(Imagick::ORIENTATION_TOPLEFT);
    }

    /**
     * ICC оставляем, иначе у Adobe RGB / Display P3 поплывут цвета.
     */
    private function stripMetadataKeepingColorProfile(Imagick $image): void
    {
        $profiles = $image->getImageProfiles('icc', true);
        $image->stripImage();

        if (isset($profiles['icc']) && self::isValidIccProfile($profiles['icc'])) {
            try {
                $image->profileImage('icc', $profiles['icc']);
            } catch (\ImagickException) {
                // Битый профиль: конвертируем без него.
            }
        }
    }

    /**
     * Профиль копируется в итоговый файл как есть, поэтому проверяем заголовок ICC
     * (размер, 'acsp' по смещению 36) и отсутствие кода.
     */
    public static function isValidIccProfile(string $profile): bool
    {
        $length = strlen($profile);

        if ($length < 128 || $length > self::MAX_ICC_BYTES || substr($profile, 36, 4) !== 'acsp') {
            return false;
        }

        if (unpack('N', substr($profile, 0, 4))[1] !== $length) {
            return false;
        }

        return !preg_match('~<\?|<%|<script~i', $profile);
    }
}
