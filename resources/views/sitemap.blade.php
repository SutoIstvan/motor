{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($pages as $page)
    <url>
        <loc>{{ $page['loc'] }}</loc>
        <changefreq>{{ $page['changefreq'] }}</changefreq>
        <priority>{{ $page['priority'] }}</priority>
    </url>
@endforeach
@foreach ($motors as $motor)
    <url>
        <loc>{{ route('motor.show', $motor) }}</loc>
        @if ($motor->updated_at)
        <lastmod>{{ $motor->updated_at->toAtomString() }}</lastmod>
        @endif
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
        @foreach (collect([$motor->main_image])->merge($motor->images->pluck('url'))->filter()->unique()->take(20) as $image)
        <image:image>
            <image:loc>{{ asset($image) }}</image:loc>
        </image:image>
        @endforeach
    </url>
@endforeach
</urlset>
