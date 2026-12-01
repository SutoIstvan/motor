<?php

namespace App\Console\Commands;

use App\Models\Motor;
use App\Services\ThumbnailService;
use Illuminate\Console\Command;

class GenerateMotorThumbnails extends Command
{
    protected $signature = 'motors:thumbnails {--force : Пересоздать уже существующие миниатюры}';

    protected $description = 'Создаёт миниатюры для фото мотоциклов (для карточек каталога)';

    public function handle(): int
    {
        $force = (bool) $this->option('force');
        $created = 0;
        $missing = 0;
        $failed = 0;
        $done = [];

        Motor::withTrashed()->with('images')->chunkById(50, function ($motors) use ($force, &$created, &$missing, &$failed, &$done) {
            foreach ($motors as $motor) {
                $paths = collect([$motor->main_image])->merge($motor->images->pluck('url'))->filter();

                foreach ($paths as $path) {
                    $done[ltrim($path, '/')] = true;

                    if (!is_file(public_path(ltrim($path, '/')))) {
                        $missing++;
                        continue;
                    }

                    if (ThumbnailService::generate($path, $force)) {
                        $created++;
                    } else {
                        $failed++;
                        $this->warn("Не удалось обработать: {$path}");
                    }
                }
            }
        });

        // Фото галерей на диске (storage/motors/{id}/...) — даже если в таблице images нет записей
        // или база не синхронизирована с папками.
        $root = public_path('storage/motors');
        $seen = 0;
        if (is_dir($root)) {
            foreach (glob($root . '/*/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) as $file) {
                if (str_starts_with(basename($file), 'thumb_')) {
                    continue;
                }

                $relative = 'storage/motors/' . basename(dirname($file)) . '/' . basename($file);
                if (isset($done[$relative])) {
                    continue; // уже обработан по записи в БД
                }
                $seen++;

                if (ThumbnailService::generate($relative, $force)) {
                    $created++;
                } else {
                    $failed++;
                    $this->warn("Не удалось обработать: {$relative}");
                }

                if ($seen % 500 === 0) {
                    $this->line("  папки галерей: обработано {$seen}...");
                }
            }
        }

        $this->info("Готово: {$created}, файла нет на диске: {$missing}, ошибки обработки: {$failed}");

        return self::SUCCESS;
    }
}
