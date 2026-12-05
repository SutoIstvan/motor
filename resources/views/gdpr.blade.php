@extends('layouts.pages')

@section('title', 'Adatkezelési tájékoztató – Márka Motor center')
@section('description', 'A Márka Motorcenter adatkezelési tájékoztatója: milyen személyes adatokat, milyen célból és meddig kezelünk, és milyen jogai vannak.')

@section('stylesheet')
<style>
    .gdpr-content h4 { margin-top: 2rem; margin-bottom: .75rem; }
    .gdpr-content h5 { margin-top: 1.25rem; margin-bottom: .5rem; font-size: 1.05rem; font-weight: 600; }
    .gdpr-content ul { padding-left: 1.25rem; }
    .gdpr-content li { margin-bottom: .35rem; }
    .gdpr-content a { color: #d74949; }
</style>
@endsection

@section('content')

<section>
    <div class="text-center mt-5">
        <h2>{{ $gdpr->title ?? 'Adatkezelési tájékoztató' }}</h2>
        @if ($gdpr)
            <div class="mb-1 text-muted">Hatályos: {{ $gdpr->updated_at->format('Y.m.d.') }}</div>
        @endif
    </div>

    <div class="container mb-5 mt-5 gdpr-content">
        {{-- HTML из админки (Oldalak szerkesztése → Adatvédelem), редактируют только администраторы --}}
        {!! $gdpr->content ?? '' !!}
    </div>
</section>

@endsection
