{{-- Компактная карточка для подборки и «похожих»: фото слева, текст и кнопка справа (на телефоне — друг под другом). --}}
@php
    $url = \App\Mail\Newsletter\NewsletterMailable::motorUrl($motor, $campaign);
@endphp
<tr>
    <td class="px" style="padding: 0 32px 20px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border:1px solid #eeeeee; border-radius:8px;">
            <tr>
                <td class="col" width="220" valign="top" style="padding:0; width:220px;">
                    <a href="{{ $url }}" target="_blank">
                        <img src="{{ \App\Services\ThumbnailService::emailUrl($motor->main_image) }}" width="220" alt="{{ $motor->name }}"
                             style="display:block; width:100%; max-width:220px; height:auto; border:0; border-radius:8px 0 0 8px;">
                    </a>
                </td>
                <td class="col" valign="top" style="padding:14px 16px;">
                    <p style="margin:0 0 6px; font-size:17px; line-height:22px; font-weight:bold; color:#222222;">
                        <a href="{{ $url }}" target="_blank" style="color:#222222; text-decoration:none;">{{ $motor->name }}</a>
                    </p>
                    <p style="margin:0 0 6px; font-size:17px; line-height:22px; font-weight:bold; color:#d74949;">
                        {{ \App\Mail\Newsletter\NewsletterMailable::price($motor->price) }}
                    </p>
                    <p style="margin:0 0 12px; font-size:13px; line-height:18px; color:#666666;">
                        {{ $motor->year }} &middot; {{ number_format($motor->km, 0, '', ' ') }} km &middot; {{ $motor->cylinders_cm3 }} cm³
                    </p>
                    @include('emails.newsletter.partials.button', ['url' => $url, 'label' => 'Részletek', 'center' => false, 'padding' => '9px 22px', 'size' => '14px'])
                </td>
            </tr>
        </table>
    </td>
</tr>
