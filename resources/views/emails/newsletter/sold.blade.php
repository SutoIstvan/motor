@extends('emails.newsletter.layout')

@section('title', 'Elkelt: ' . $motor->name)

@section('preheader')
    A(z) {{ $motor->name }} gazdára talált. Nézze meg hasonló kínálatunkat!
@endsection

@section('content')
    <tr>
        <td class="px" style="padding: 24px 32px 20px;">
            <p style="margin:0 0 6px; font-size:13px; letter-spacing:1px; text-transform:uppercase; font-weight:bold; color:#d74949;">
                Elkelt a figyelt motor
            </p>
            <h1 style="margin:0 0 10px; font-size:22px; line-height:28px; color:#222222;">{{ $motor->name }}</h1>
            <p style="margin:0; font-size:15px; line-height:22px; color:#444444;">
                Sajnos az Ön által figyelt motor gazdára talált, ezért a figyelést lezártuk.
                @if ($suggestions->isNotEmpty())
                    Ezeket a hasonló motorokat ajánljuk figyelmébe:
                @endif
            </p>
        </td>
    </tr>

    @foreach ($suggestions as $suggestion)
        @include('emails.newsletter.partials.motor-row', ['motor' => $suggestion])
    @endforeach

    <tr>
        <td class="px" style="padding: 4px 32px 32px;">
            @include('emails.newsletter.partials.button', ['url' => route('motors') . '?utm_source=newsletter&utm_medium=email&utm_campaign=' . $campaign, 'label' => 'Teljes kínálat'])
        </td>
    </tr>
@endsection
