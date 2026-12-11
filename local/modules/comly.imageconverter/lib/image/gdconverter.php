<?php

namespace Comly\ImageConverter\Image;

use Comly\ImageConverter\Domain\TargetFormat;
use GdImage;
use RuntimeException;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Если нет Imagick. ICC-профиль не сохраняет.
 */
final class GdConverter implements ConverterInterface
{
    private const AVIF_SPEED = 6;

    public static function isAvailable(): bool
    {
        return extension_loaded('gd');
    }

    public function supports(TargetFormat $format): bool
    {
        if (!self::isAvailable()) {
            return false;
        }

        $info = gd_info();

        return match ($format) {
            TargetFormat::Webp => !empty($info['WebP Support']) && function_exists('imagewebp'),
            TargetFormat::Avif => !empty($info['AVIF Support']) && function_exists('imageavif'),
        };
    }

    public function convert(ConversionRequest $request): void
    {
        $image = $this->load($request->sourceFile);

        $written = match ($request->format) {
            TargetFormat::Webp => imagewebp(
                $image,
                $request->targetFile,
                $request->lossless && defined('IMG_WEBP_LOSSLESS') ? IMG_WEBP_LOSSLESS : $request->quality
            ),
            TargetFormat::Avif => imageavif($image, $request->targetFile, $request->quality, self::AVIF_SPEED),
        };

        if (!$written) {
            throw new RuntimeException('GD did not write the result.');
        }
    }

    private function load(string $sourceFile): GdImage
    {
        $type = @getimagesize($sourceFile)[2] ?? null;

        $image = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourceFile),
            IMAGETYPE_PNG => @imagecreatefrompng($sourceFile),
            default => false,
        };

        if (!$image instanceof GdImage) {
            throw new RuntimeException('GD could not read the source image.');
        }

        if (!imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        return $type === IMAGETYPE_JPEG ? $this->autoOrient($image, $sourceFile) : $image;
    }

    private function autoOrient(GdImage $image, string $sourceFile): GdImage
    {
        $orientation = function_exists('exif_read_data') ? (int) (@exif_read_data($sourceFile)['Orientation'] ?? 1) : 1;

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };

        return $rotated instanceof GdImage ? $rotated : $image;
    }
}
