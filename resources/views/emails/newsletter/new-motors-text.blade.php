{!! $motors->count() === 1 ? 'Új motor érkezett' : $motors->count() . ' új motor érkezett' !!} – Márka Motorcenter

@foreach ($motors as $motor)
{!! $motor->name !!}
{!! \App\Mail\Newsletter\NewsletterMailable::price($motor->price) !!} | {!! $motor->year !!} | {!! number_format($motor->km, 0, '', ' ') !!} km | {!! $motor->cylinders_cm3 !!} cm3
@if ($motors->count() === 1 && $motor->short_description)
{!! $motor->short_description !!}
@endif
Részletek: {!! \App\Mail\Newsletter\NewsletterMailable::motorUrl($motor, $campaign) !!}

@endforeach
@include('emails.newsletter.partials.footer-text')
