{{-- «Пуленепробиваемая» кнопка: ячейка таблицы с фоном, работает и в Outlook. --}}
<table role="presentation" cellpadding="0" cellspacing="0" border="0" @if($center ?? true) align="center" @endif>
    <tr>
        <td align="center" bgcolor="#d74949" style="border-radius:50px; background:#d74949;">
            <a href="{{ $url }}" target="_blank"
               style="display:inline-block; padding:{{ $padding ?? '14px 36px' }}; font-family: Arial, Helvetica, sans-serif; font-size:{{ $size ?? '16px' }}; font-weight:bold; color:#ffffff; text-decoration:none; border-radius:50px;">
                {{ $label }}
            </a>
        </td>
    </tr>
</table>
