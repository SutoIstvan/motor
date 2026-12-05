<?php

namespace App\Http\Controllers;

use App\Models\Motor;

/**
 * Динамический sitemap.xml: строится из базы при каждом запросе,
 * поэтому новые мотоциклы появляются в нём сразу, а удалённые/архивные — пропадают.
 * Для каждого мотоцикла указаны фото (image sitemap) — так они лучше попадают в Google Картинки.
 */
class SitemapController extends Controller
{
    public function index()
    {
        $motors = Motor::query()
            ->select(['id', 'name', 'main_image', 'updated_at'])
            ->with(['images' => fn ($q) => $q->select(['id', 'motor_id', 'url'])->orderBy('position')])
            ->latest('updated_at')
            ->get();

        $pages = [
            ['loc' => route('index'),    'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('motors'),   'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('buying'),   'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('about'),    'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => route('help'),     'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => route('contacts'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ];

        return response()
            ->view('sitemap', compact('motors', 'pages'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
