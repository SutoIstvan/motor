@extends('layouts.pages')

@section('title', 'Leiratkozás – Márka Motor center')

@section('stylesheet')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<section class="py-5" style="background:#f7f7f7;">
    <div class="container" style="max-width: 620px;">
        <div class="p-4 p-md-5 bg-white text-center" style="border-radius:10px; box-shadow:0 0 40px rgba(0,0,0,.06);">
            @if ($subscriber->isActive())
                <h2 class="mb-3">Leiratkozás</h2>
                <p class="mb-4">
                    Biztosan nem szeretne több értesítést kapni a(z) <strong>{{ $subscriber->email }}</strong> címre?
                    Az új motorokról és a figyelt árakról sem küldünk több levelet.
                </p>

                <form action="{{ route('newsletter.unsubscribe.confirm', $subscriber->token) }}" method="POST" class="mb-4">
                    @csrf
                    <button class="btn btn-lg px-5" style="background:#d74949; color:#fff; border-radius:50px;">Leiratkozom</button>
                </form>

                <p class="small text-muted mb-0">
                    Csak kevesebb levelet szeretne? Az <a href="{{ route('newsletter.preferences', $subscriber->token) }}" style="color:#d74949;">értesítési beállításokban</a>
                    megadhatja, mely márkák és kivitelek érdeklik, vagy kikapcsolhatja az egyes motorok árfigyelését.
                </p>
            @else
                <h2 class="mb-3">Már leiratkozott</h2>
                <p class="mb-4">A(z) <strong>{{ $subscriber->email }}</strong> címre nem küldünk értesítést.</p>
                <a href="{{ route('newsletter.preferences', $subscriber->token) }}" style="color:#d74949;">Újra feliratkozom</a>
            @endif
        </div>
    </div>
</section>
@endsection
