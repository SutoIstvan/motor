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
    public const MAX_WIDTH = 450;
    public const QUALITY = 90;
    public const EMAIL_WIDTH = 600;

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

        return self::resize($source, $target, self::MAX_WIDTH, function_exists('imagewebp'), $relativePath);
    }

    /**
     * Фото для писем рассылки: JPEG шириной до 600px (mail_имя.jpg рядом с оригиналом).
     * Не WebP, потому что Outlook для Windows WebP не показывает. Создаётся при первой отправке.
     * Возвращает абсолютный URL (в письме относительные ссылки не работают).
     */
    public static function emailUrl(?string $relativePath): string
    {
        if (!$relativePath || !is_file(public_path(ltrim($relativePath, '/')))) {
            return asset('default.png');
        }

        $mailPath = self::mailPath($relativePath);
        $target = public_path($mailPath);

        if (is_file($target) || self::resize(public_path(ltrim($relativePath, '/')), $target, self::EMAIL_WIDTH, false, $relativePath)) {
            return asset($mailPath);
        }

        return asset($relativePath);
    }

    private static function mailPath(string $relativePath): string
    {
        $relativePath = ltrim($relativePath, '/');
        $dir = pathinfo($relativePath, PATHINFO_DIRNAME);
        $name = pathinfo($relativePath, PATHINFO_FILENAME);

        return ($dir === '.' ? '' : $dir . '/') . 'mail_' . $name . '.jpg';
    }

    private static function resize(string $source, string $target, int $maxWidth, bool $webp, string $relativePath): bool
    {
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

            $scale = min(1, $maxWidth / $width);
            $newWidth = (int) round($width * $scale);
            $newHeight = (int) round($height * $scale);

            $thumb = imagecreatetruecolor($newWidth, $newHeight);
            // белый фон для PNG с прозрачностью
            imagefill($thumb, 0, 0, imagecolorallocate($thumb, 255, 255, 255));
            imagecopyresampled($thumb, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            $ok = $webp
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

        foreach ([self::thumbPath($relativePath), self::mailPath($relativePath)] as $path) {
            if (is_file(public_path($path))) {
                @unlink(public_path($path));
            }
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
