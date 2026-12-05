@extends('emails.newsletter.layout')

@php
    $diff = max(0, $oldPrice - (int) $motor->price);
    $price = fn ($v) => \App\Mail\Newsletter\NewsletterMailable::price($v);
@endphp

@section('title', 'Csökkent az ár: ' . $motor->name)

@section('preheader')
    {{ $motor->name }}: {{ $price($oldPrice) }} helyett most {{ $price($motor->price) }} ({{ $price($diff) }}-tal olcsóbb).
@endsection

@section('content')
    <tr>
        <td class="px" style="padding: 24px 32px 16px;">
            <p style="margin:0 0 6px; font-size:13px; letter-spacing:1px; text-transform:uppercase; font-weight:bold; color:#d74949;">
                Csökkent az ár
            </p>
            <p style="margin:0; font-size:15px; line-height:22px; color:#444444;">
                Az Ön által figyelt motor ára <strong>{{ $price($diff) }}-tal</strong> csökkent.
            </p>
        </td>
    </tr>

    @include('emails.newsletter.partials.motor-hero', ['motor' => $motor, 'oldPrice' => $oldPrice])

    <tr>
        <td class="px" style="padding: 0 32px 24px; font-size:12px; line-height:18px; color:#999999;">
            Nem szeretne több értesítést erről a motorról? A figyelést az
            <a href="{{ $preferencesUrl }}" style="color:#999999;">értesítési beállításokban</a> kapcsolhatja ki.
        </td>
    </tr>
@endsection
