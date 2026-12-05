{{-- Один мотоцикл крупно: фото 600px, название, цена, характеристики, описание, кнопка «Részletek». --}}
@php
    $url = \App\Mail\Newsletter\NewsletterMailable::motorUrl($motor, $campaign);
    $price = fn ($v) => \App\Mail\Newsletter\NewsletterMailable::price($v);
@endphp
<tr>
    <td style="padding:0;">
        <a href="{{ $url }}" target="_blank">
            <img src="{{ \App\Services\ThumbnailService::emailUrl($motor->main_image) }}" width="600" alt="{{ $motor->name }}"
                 style="display:block; width:100%; max-width:600px; height:auto; border:0;">
        </a>
    </td>
</tr>
<tr>
    <td class="px" style="padding: 24px 32px 8px;">
        <h1 style="margin:0 0 8px; font-size:24px; line-height:30px; color:#222222;">{{ $motor->name }}</h1>

        <p style="margin:0 0 12px; font-size:22px; line-height:28px; font-weight:bold; color:#d74949;">
            {{ $price($motor->price) }}
            @if (!empty($oldPrice))
                <span style="font-size:15px; font-weight:normal; color:#999999; text-decoration:line-through;">&nbsp;{{ $price($oldPrice) }}</span>
            @elseif ($motor->discount_price && $motor->discount_price > $motor->price)
                <span style="font-size:15px; font-weight:normal; color:#999999; text-decoration:line-through;">&nbsp;{{ $price($motor->discount_price) }}</span>
            @endif
        </p>

        <p style="margin:0 0 16px; font-size:14px; line-height:20px; color:#666666;">
            {{ $motor->year }} &middot; {{ number_format($motor->km, 0, '', ' ') }} km &middot; {{ $motor->cylinders_cm3 }} cm³ &middot; {{ $motor->performance }} kW
        </p>

        @if ($motor->short_description)
            <p style="margin:0 0 24px; font-size:15px; line-height:22px; color:#444444;">{{ $motor->short_description }}</p>
        @endif
    </td>
</tr>
<tr>
    <td class="px" style="padding: 0 32px 32px;">
        @include('emails.newsletter.partials.button', ['url' => $url, 'label' => 'Részletek'])
    </td>
</tr>
