@extends('layouts.pages')

@section('title', $title . ' – Márka Motor center')

@section('stylesheet')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<section class="py-5" style="background:#f7f7f7;">
    <div class="container" style="max-width: 620px;">
        <div class="p-4 p-md-5 bg-white text-center" style="border-radius:10px; box-shadow:0 0 40px rgba(0,0,0,.06);">
            <h2 class="mb-3">{{ $title }}</h2>
            <p class="mb-4">{{ $message }}</p>

            @if ($subscriber)
                <form action="{{ route('newsletter.resubscribe', $subscriber->token) }}" method="POST" class="mb-3">
                    @csrf
                    <span class="text-muted small">Véletlenül iratkozott le?</span>
                    <button class="btn btn-link btn-sm p-0 align-baseline" style="color:#d74949;">Visszavonom, újra feliratkozom</button>
                </form>
            @endif

            <a href="{{ route('motors') }}" class="btn px-4" style="background:#d74949; color:#fff; border-radius:50px;">Motorok megtekintése</a>
        </div>
    </div>
</section>
@endsection
