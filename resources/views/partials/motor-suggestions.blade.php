{{--
    Сетка карточек мотоциклов (блок «Hasonló motorok» на странице мотоцикла и подборка на 404).
    Параметры: $motors — коллекция, $title — заголовок блока.
--}}
@once
<style>
    .similar-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #f7f7f7;
        border-radius: 5px;
        border-bottom: 1px solid var(--e-global-color-accent);
        box-shadow: 0px 0px 3px -1px rgb(139 139 139 / 40%);
        color: inherit;
        text-decoration: none;
        overflow: hidden;
        transition: box-shadow 0.2s ease-in-out;
    }
    .similar-card:hover {
        color: inherit;
    }
    .similar-card__img img {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        height: auto;
        object-fit: cover;
    }
    .similar-card__body {
        padding: 10px 12px 12px;
    }
    .similar-card__title {
        font-weight: 700;
        font-size: 15px;
        line-height: 1.3;
        min-height: 2.6em;
        color: var(--e-global-color-primary);
    }
    .similar-card__price {
        font-family: 'Jost', sans-serif;
        font-size: 18px;
        color: #d74949;
        margin: 4px 0 6px;
    }
    .similar-card__price small {
        font-size: 12px;
        text-decoration: line-through;
        margin-left: 6px;
    }
    .similar-card__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 4px 12px;
        font-size: 13px;
        color: #727272;
    }
</style>
@endonce

@if ($motors->isNotEmpty())
    <div class="container mb-5">
        <h4 class="title text-dark d-flex justify-content-center mb-4 mt-4">
            {{ $title }}
        </h4>

        <div class="row g-3">
            @foreach ($motors as $similar)
                <div class="col-6 col-lg-3">
                    <a href="{{ route('motor.show', $similar) }}" class="similar-card">
                        <div class="similar-card__img">
                            <img src="{{ \App\Services\ThumbnailService::url($similar->main_image) }}"
                                 alt="{{ $similar->name }}" loading="lazy" decoding="async" width="400" height="300">
                        </div>
                        <div class="similar-card__body">
                            <div class="similar-card__title">{{ $similar->name }}</div>
                            <div class="similar-card__price">
                                {{ number_format($similar->price, 0, '.', ' ') }} Ft
                                @if ($similar->discount_price)
                                    <small>{{ number_format($similar->discount_price, 0, '.', ' ') }} Ft</small>
                                @endif
                            </div>
                            <div class="similar-card__meta">
                                <span>{{ $similar->year }}</span>
                                <span>{{ $similar->cylinders_cm3 }} cm<sup>3</sup></span>
                                <span>{{ number_format($similar->km, 0, '', ' ') }} km</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif
