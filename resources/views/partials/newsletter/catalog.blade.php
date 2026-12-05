{{--
    Каталог: «сохранённый поиск». Берёт текущие фильтры (márka, kivitel, ár-ig) и подписывает на новые мотоциклы
    только с ними. Параметры: $brands, $categories (коллекции из HomeController@motors).
--}}
@php
    $nlBrandIds = array_values(array_filter(array_map('intval', (array) request('brand_id', []))));
    $nlCategoryIds = array_values(array_filter(array_map('intval', (array) request('category_id', []))));
    $nlMaxPrice = (int) preg_replace('/\D/', '', (string) request('price_to', ''));

    $nlLabels = array_filter([
        $brands->whereIn('id', $nlBrandIds)->pluck('name')->implode(', '),
        $categories->whereIn('id', $nlCategoryIds)->pluck('name')->implode(', '),
        $nlMaxPrice ? 'max. ' . number_format($nlMaxPrice, 0, '.', ' ') . ' Ft' : null,
    ]);
@endphp

@include('partials.newsletter.assets')

<div class="nl-catalog">
    <form class="nl-form" action="{{ route('newsletter.subscribe') }}" method="POST" data-newsletter-form novalidate>
        <div class="nl-fields">
            <div class="nl-catalog-title">
                <i class="fa-regular fa-bell" style="color:#d74949"></i>
                {{ $nlLabels ? 'Értesítést kérek, ha ilyen motor érkezik' : 'Nem találta, amit keres? Értesítjük, ha új motor érkezik' }}
            </div>
            @if ($nlLabels)
                <div class="nl-catalog-filters">Szűrők: {{ implode(' · ', $nlLabels) }}</div>
            @else
                <div class="nl-catalog-filters">Tipp: állítson be szűrőket (márka, kivitel, ár), és csak a megfelelő motorokról küldünk levelet.</div>
            @endif

            @include('partials.newsletter.fields', ['source' => 'catalog'])
            @foreach ($nlBrandIds as $id)
                <input type="hidden" name="brand_ids[]" value="{{ $id }}">
            @endforeach
            @foreach ($nlCategoryIds as $id)
                <input type="hidden" name="category_ids[]" value="{{ $id }}">
            @endforeach
            @if ($nlMaxPrice)
                <input type="hidden" name="max_price" value="{{ $nlMaxPrice }}">
            @endif

            <div class="nl-row">
                <label for="nl-catalog-email" class="visually-hidden">E-mail cím</label>
                <input type="email" name="email" id="nl-catalog-email" class="nl-email" placeholder="E-mail cím" autocomplete="email" maxlength="191" required>
                <button type="submit" class="nl-btn">Értesítést kérek</button>
            </div>
            @include('partials.newsletter.consent', ['id' => 'nl-catalog'])
        </div>
        <div class="nl-message" role="status" aria-live="polite"></div>
    </form>
</div>
