@extends('emails.newsletter.layout')

@section('title', $motors->count() === 1 ? 'Új motor: ' . $motors->first()->name : 'Új motorok érkeztek')

@section('preheader')
    @if ($motors->count() === 1)
        {{ $motors->first()->name }} – {{ \App\Mail\Newsletter\NewsletterMailable::price($motors->first()->price) }}. Nézze meg elsőként!
    @else
        {{ $motors->pluck('name')->take(3)->implode(', ') }}{{ $motors->count() > 3 ? ' és még ' . ($motors->count() - 3) : '' }}
    @endif
@endsection

@section('content')
    <tr>
        <td class="px" style="padding: 24px 32px 16px;">
            <p style="margin:0; font-size:13px; letter-spacing:1px; text-transform:uppercase; font-weight:bold; color:#d74949;">
                {{ $motors->count() === 1 ? 'Új motor érkezett' : $motors->count() . ' új motor érkezett' }}
            </p>
        </td>
    </tr>

    @if ($motors->count() === 1)
        @include('emails.newsletter.partials.motor-hero', ['motor' => $motors->first()])
    @else
        @foreach ($motors as $motor)
            @include('emails.newsletter.partials.motor-row', ['motor' => $motor])
        @endforeach
        <tr>
            <td class="px" style="padding: 4px 32px 32px;">
                @include('emails.newsletter.partials.button', ['url' => route('motors') . '?utm_source=newsletter&utm_medium=email&utm_campaign=' . $campaign, 'label' => 'Összes motor'])
            </td>
        </tr>
    @endif
@endsection
