--
Márka Motorcenter
{!! $contacts->address1 ?? '7030 Paks, Nyárfa utca 2.' !!}
Tel.: {!! $contacts->phone ?? '+36 30 293 6241' !!} | {!! $contacts->email ?? 'info@markamotor.hu' !!}

Ezt a levelet azért kapta, mert a markamotor.hu oldalon feliratkozott ({!! $subscriber->email !!}) értesítéseinkre.
Leiratkozás: {!! $unsubscribeUrl !!}
Értesítési beállítások: {!! $preferencesUrl !!}
