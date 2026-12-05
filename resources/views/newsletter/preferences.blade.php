@extends('layouts.pages')

@section('title', 'Értesítési beállítások – Márka Motor center')

@section('stylesheet')
    {{-- страница по секретной ссылке — поисковикам здесь делать нечего --}}
    <meta name="robots" content="noindex, nofollow">
    <style>
        .nl-page { max-width: 760px; margin: 0 auto; }
        .nl-page .nl-box { padding: 24px; margin-bottom: 20px; background: #fff; border-radius: 10px; box-shadow: 0 0 40px rgba(0, 0, 0, .06); }
        .nl-page h5 { font-weight: 600; margin-bottom: 14px; }
        .nl-page .nl-options { columns: 2 180px; column-gap: 20px; }
        .nl-page .nl-options label { display: block; break-inside: avoid; margin-bottom: 4px; }
        .nl-page input[type=checkbox] { accent-color: #d74949; }
        .nl-page .btn-nl { background: #d74949; color: #fff; border-radius: 50px; padding: 9px 26px; border: 0; }
        .nl-page .btn-nl:hover { background: #951e1e; color: #fff; }
        .nl-page .watch-row { display: flex; align-items: center; gap: 14px; padding: 10px 0; border-bottom: 1px solid #eee; }
        .nl-page .watch-row:last-child { border-bottom: 0; }
        .nl-page .watch-row img { width: 90px; height: 60px; object-fit: cover; border-radius: 6px; }
    </style>
@endsection

@section('content')
<section class="py-5" style="background:#f7f7f7;">
    <div class="container nl-page">
        <div class="text-center mb-4">
            <h2>Értesítési beállítások</h2>
            <div class="text-muted">{{ $subscriber->email }}</div>
        </div>

        @if (session('newsletter_status'))
            <div class="alert alert-success">{{ session('newsletter_status') }}</div>
        @endif

        @if (!$subscriber->isActive())
            <div class="nl-box text-center">
                <p class="mb-3">Ön {{ $subscriber->unsubscribed_at->format('Y.m.d.') }} napon leiratkozott, jelenleg nem küldünk Önnek értesítést.</p>
                <form action="{{ route('newsletter.resubscribe', $subscriber->token) }}" method="POST">
                    @csrf
                    <button class="btn btn-nl">Újra feliratkozom az új motorokra</button>
                </form>
            </div>
        @else
            {{-- новые мотоциклы + фильтры --}}
            <form action="{{ route('newsletter.preferences.update', $subscriber->token) }}" method="POST" class="nl-box">
                @csrf
                @method('PUT')

                <h5>Új motorok</h5>
                <label class="d-flex gap-2 align-items-center mb-3">
                    <input type="checkbox" name="wants_new_motors" value="1" @checked($subscriber->wants_new_motors)>
                    Kérek értesítést, ha új motor érkezik
                </label>

                <p class="text-muted small mb-2">Ha nem jelöl be semmit, minden új motorról értesítjük.</p>

                <div class="mb-3">
                    <strong class="d-block mb-1">Márkák</strong>
                    <div class="nl-options">
                        @foreach ($brands as $brand)
                            <label>
                                <input type="checkbox" name="brand_ids[]" value="{{ $brand->id }}" @checked(in_array($brand->id, $subscriber->brand_ids ?? []))>
                                {{ $brand->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <strong class="d-block mb-1">Kivitel</strong>
                    <div class="nl-options">
                        @foreach ($categories as $category)
                            <label>
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" @checked(in_array($category->id, $subscriber->category_ids ?? []))>
                                {{ $category->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3" style="max-width: 260px;">
                    <label for="max_price" class="fw-bold mb-1">Maximális ár (Ft)</label>
                    <input type="number" name="max_price" id="max_price" min="0" step="100000" class="form-control" value="{{ $subscriber->max_price }}" placeholder="nincs korlát">
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <button class="btn btn-nl">Mentés</button>
            </form>

            {{-- отслеживаемые мотоциклы --}}
            <div class="nl-box">
                <h5>Árfigyelés</h5>
                @forelse ($subscriber->watches as $watch)
                    <div class="watch-row">
                        <img src="{{ \App\Services\ThumbnailService::url($watch->motor->main_image) }}" alt="{{ $watch->motor->name }}">
                        <div class="flex-grow-1">
                            @if ($watch->motor->trashed())
                                <strong>{{ $watch->motor->name }}</strong> <span class="badge bg-secondary">elkelt</span>
                            @else
                                <a href="{{ route('motor.show', $watch->motor) }}" class="fw-bold text-dark">{{ $watch->motor->name }}</a>
                                <div class="small text-muted">Jelenlegi ár: {{ number_format($watch->motor->price, 0, '.', ' ') }} Ft</div>
                            @endif
                        </div>
                        <form action="{{ route('newsletter.watch.remove', [$subscriber->token, $watch]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-secondary">Figyelés kikapcsolása</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted mb-0">Jelenleg egy motor árát sem figyeli. Az árfigyelést a motorok adatlapján, az ár alatt kapcsolhatja be.</p>
                @endforelse
            </div>

            <div class="nl-box text-center">
                <p class="mb-3">Egyáltalán nem szeretne levelet kapni tőlünk?</p>
                <a href="{{ route('newsletter.unsubscribe', $subscriber->token) }}" class="btn btn-outline-danger">Leiratkozás mindenről</a>
            </div>
        @endif

        {{-- GDPR: полное удаление --}}
        <div class="text-center small text-muted">
            <form action="{{ route('newsletter.destroy', $subscriber->token) }}" method="POST"
                  onsubmit="return confirm('Biztosan véglegesen törli e-mail címét és minden beállítását?');">
                @csrf
                @method('DELETE')
                Adatai végleges törlését is kérheti:
                <button class="btn btn-link btn-sm p-0 align-baseline">adataim törlése</button>
                · <a href="{{ route('gdpr') }}">Adatkezelési tájékoztató</a>
            </form>
        </div>
    </div>
</section>
@endsection
