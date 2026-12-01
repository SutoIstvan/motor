<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * Генерирует уменьшенные копии фото мотоциклов для карточек каталога.
 *
 * Миниатюра лежит рядом с оригиналом: storage/motors/12/image_x.jpg
 * -> storage/motors/12/thumb_image_x.webp (или .jpg, если GD без WebP).
 * Если миниатюры нет, отдаётся оригинал, так что страница не ломается.
 */
class ThumbnailService
{
    public const MAX_WIDTH = 400;
    public const QUALITY = 90;

    public static function thumbPath(string $relativePath): string
    {
        $relativePath = ltrim($relativePath, '/');
        $dir = pathinfo($relativePath, PATHINFO_DIRNAME);
        $name = pathinfo($relativePath, PATHINFO_FILENAME);
        $ext = function_exists('imagewebp') ? 'webp' : 'jpg';

        return ($dir === '.' ? '' : $dir . '/') . 'thumb_' . $name . '.' . $ext;
    }

    /**
     * URL для карточки: миниатюра, если есть, иначе оригинал.
     */
    public static function url(?string $relativePath): string
    {
        if (!$relativePath) {
            return asset('default.png');
        }

        $thumb = self::thumbPath($relativePath);

        return is_file(public_path($thumb)) ? asset($thumb) : asset($relativePath);
    }

    /**
     * Создаёт миниатюру. Возвращает true при успехе. Ошибки не пробрасывает,
     * чтобы сбой ресайза не ломал сохранение мотоцикла в админке.
     */
    public static function generate(?string $relativePath, bool $force = false): bool
    {
        if (!$relativePath) {
            return false;
        }

        $source = public_path(ltrim($relativePath, '/'));
        $target = public_path(self::thumbPath($relativePath));

        if (!is_file($source)) {
            return false;
        }

        if (!$force && is_file($target)) {
            return true;
        }

        try {
            $info = @getimagesize($source);
            if (!$info) {
                return false;
            }

            [$width, $height, $type] = $info;

            $image = match ($type) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
                IMAGETYPE_PNG => @imagecreatefrompng($source),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($source) : false,
                default => false,
            };

            if (!$image) {
                return false;
            }

            if ($type === IMAGETYPE_JPEG) {
                $image = self::applyExifOrientation($image, $source);
                $width = imagesx($image);
                $height = imagesy($image);
            }

            $scale = min(1, self::MAX_WIDTH / $width);
            $newWidth = (int) round($width * $scale);
            $newHeight = (int) round($height * $scale);

            $thumb = imagecreatetruecolor($newWidth, $newHeight);
            // белый фон для PNG с прозрачностью
            imagefill($thumb, 0, 0, imagecolorallocate($thumb, 255, 255, 255));
            imagecopyresampled($thumb, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            $ok = function_exists('imagewebp')
                ? imagewebp($thumb, $target, self::QUALITY)
                : imagejpeg($thumb, $target, self::QUALITY);

            imagedestroy($image);
            imagedestroy($thumb);

            return (bool) $ok;
        } catch (\Throwable $e) {
            Log::warning('Thumbnail generation failed for ' . $relativePath . ': ' . $e->getMessage());

            return false;
        }
    }

    public static function delete(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $target = public_path(self::thumbPath($relativePath));

        if (is_file($target)) {
            @unlink($target);
        }
    }

    /**
     * Фото с телефона часто хранят поворот в EXIF. GD его игнорирует,
     * поэтому без поворота миниатюра может оказаться на боку.
     */
    private static function applyExifOrientation($image, string $source)
    {
        if (!function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($source);
        $orientation = $exif['Orientation'] ?? 1;

        $rotated = match ((int) $orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };

        if ($rotated) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }
}
