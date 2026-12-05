Elkelt a figyelt motor – {!! $motor->name !!}

Sajnos az Ön által figyelt motor gazdára talált, ezért a figyelést lezártuk.
@if ($suggestions->isNotEmpty())

Hasonló motorok:
@foreach ($suggestions as $suggestion)
- {!! $suggestion->name !!} – {!! \App\Mail\Newsletter\NewsletterMailable::price($suggestion->price) !!}
  {!! \App\Mail\Newsletter\NewsletterMailable::motorUrl($suggestion, $campaign) !!}
@endforeach
@endif

Teljes kínálat: {!! route('motors') !!}

@include('emails.newsletter.partials.footer-text')
