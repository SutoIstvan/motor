@extends('layouts.pages')

{{--
    Страница 404 для всего сайта.
    Для /motor/... переменные передаёт HomeController::motorNotFound ($soldMotor — проданный/архивный мотоцикл, если найден),
    для остальных адресов подборку подставляет View::composer в AppServiceProvider.
--}}
@php
    $soldMotor = $soldMotor ?? null;
    $suggestedMotors = $suggestedMotors ?? collect();
@endphp

@section('title', $soldMotor ? $soldMotor->name . ' - már nem elérhető | Márka Motorcenter' : 'Az oldal nem található | Márka Motorcenter')

@section('stylesheet')
<meta name="robots" content="noindex, follow" />
@endsection

@section('content')
<section>
    <div class="container py-5 text-center">
        <div class="display-1 fw-bold text-secondary" style="opacity: .35;">404</div>

        @if ($soldMotor)
            <h1 class="h3 mt-3 mb-3">Ez a motor már nem elérhető</h1>
            <p class="mb-4" style="color: #6c757d;">
                A(z) <strong>{{ $soldMotor->name }}</strong> időközben gazdára talált vagy lekerült a kínálatunkból.<br>
                Nézze meg hasonló motorjainkat!
            </p>
        @else
            <h1 class="h3 mt-3 mb-3">Az oldal nem található</h1>
            <p class="mb-4" style="color: #6c757d;">
                A keresett oldal nem létezik, vagy a motor már nem elérhető.<br>
                Nézze meg aktuális kínálatunkat!
            </p>
        @endif

        <a href="{{ route('motors') }}" class="btn btn-dark me-2 mb-2">Összes motor</a>
        <a href="{{ route('index') }}" class="btn btn-outline-secondary mb-2">Főoldal</a>
    </div>

    @include('partials.motor-suggestions', [
        'motors' => $suggestedMotors,
        'title' => $soldMotor ? 'Hasonló motorok' : 'Ajánlott motorok',
    ])
</section>
@endsection
