{{--
    Общий макет писем рассылки. Табличная вёрстка и inline-стили: почтовые клиенты
    (особенно Outlook) не поддерживают flex/grid и внешние CSS.
--}}
<!DOCTYPE html>
<html lang="hu" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <title>@yield('title')</title>
    <style>
        @media only screen and (max-width: 620px) {
            .container { width: 100% !important; }
            .px { padding-left: 16px !important; padding-right: 16px !important; }
            .col { display: block !important; width: 100% !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background:#f2f2f2; font-family: Arial, Helvetica, sans-serif; color:#333333;">

{{-- превью-текст в списке писем (скрыт в самом письме) --}}
<div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#f2f2f2;">
    @yield('preheader')
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f2f2f2;">
    <tr>
        <td align="center" style="padding: 24px 8px;">
            <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; background:#ffffff; border-radius:8px; overflow:hidden;">

                {{-- шапка --}}
                <tr>
                    <td class="px" align="left" style="padding: 20px 32px; border-bottom: 3px solid #d74949;">
                        <a href="{{ url('/') }}?utm_source=newsletter&amp;utm_medium=email&amp;utm_campaign={{ $campaign }}" target="_blank" style="text-decoration:none;">
                            <img src="{{ asset('assets/images/marka_logo.png') }}" width="183" height="40" alt="Márka Motorcenter" style="display:block; border:0; height:40px; width:183px;">
                        </a>
                    </td>
                </tr>

                @yield('content')

                {{-- подвал: контакты + отписка --}}
                <tr>
                    <td class="px" style="padding: 24px 32px; background:#fafafa; border-top:1px solid #eeeeee; font-size:12px; line-height:18px; color:#888888;">
                        <p style="margin:0 0 8px;">
                            <strong style="color:#555555;">Márka Motorcenter</strong><br>
                            {{ $contacts->address1 ?? '7030 Paks, Nyárfa utca 2.' }}<br>
                            Tel.: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contacts->phone ?? '+36302936241') }}" style="color:#888888;">{{ $contacts->phone ?? '+36 30 293 6241' }}</a>
                            &middot;
                            <a href="mailto:{{ $contacts->email ?? 'info@markamotor.hu' }}" style="color:#888888;">{{ $contacts->email ?? 'info@markamotor.hu' }}</a>
                        </p>
                        <p style="margin:0 0 8px;">
                            Ezt a levelet azért kapta, mert a <a href="{{ url('/') }}" style="color:#888888;">markamotor.hu</a> oldalon feliratkozott
                            ({{ $subscriber->email }}) értesítéseinkre.
                        </p>
                        <p style="margin:0;">
                            <a href="{{ $unsubscribeUrl }}" style="color:#d74949; font-weight:bold;">Leiratkozás</a>
                            &nbsp;&middot;&nbsp;
                            <a href="{{ $preferencesUrl }}" style="color:#888888;">Értesítési beállítások</a>
                            &nbsp;&middot;&nbsp;
                            <a href="{{ route('gdpr') }}" style="color:#888888;">Adatkezelési tájékoztató</a>
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
