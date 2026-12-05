Csökkent az ár – {!! $motor->name !!}

Az Ön által figyelt motor ára csökkent:
{!! \App\Mail\Newsletter\NewsletterMailable::price($oldPrice) !!} helyett most {!! \App\Mail\Newsletter\NewsletterMailable::price($motor->price) !!}

{!! $motor->year !!} | {!! number_format($motor->km, 0, '', ' ') !!} km | {!! $motor->cylinders_cm3 !!} cm3
@if ($motor->short_description)
{!! $motor->short_description !!}
@endif

Részletek: {!! \App\Mail\Newsletter\NewsletterMailable::motorUrl($motor, $campaign) !!}

@include('emails.newsletter.partials.footer-text')
