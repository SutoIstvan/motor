<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Согласие посетителя на необязательные (функциональные) cookie и сохранённые настройки каталога.
 *
 * cookie_consent ставится баннером (resources/views/layouts/cookie-consent.blade.php) через JS,
 * поэтому она и cookie настроек исключены из шифрования в EncryptCookies.
 */
class CookieConsent
{
    public const COOKIE = 'cookie_consent';
    public const ACCEPTED = 'accepted';
    public const REJECTED = 'rejected';

    /** Настройки каталога, сохраняются только при согласии */
    public const MOTORS_VIEW = 'motors_view';
    public const MOTORS_PER_PAGE = 'motors_per_page';
    public const MOTORS_ORDER = 'motors_order';

    public const MOTORS_VIEWS = ['grid', 'list'];
    public const MOTORS_PER_PAGES = ['24', '48', '99', 'all'];
    public const MOTORS_ORDERS = [
        'asc', 'desc',
        'name_asc', 'name_desc',
        'year_asc', 'year_desc',
        'cylinders_cm3_asc', 'cylinders_cm3_desc',
    ];

    /** Все функциональные cookie — удаляются при отказе (сервером и баннером) */
    public const OPTIONAL = [self::MOTORS_VIEW, self::MOTORS_PER_PAGE, self::MOTORS_ORDER];

    /** 1 год в минутах */
    public const LIFETIME = 525600;

    public static function accepted(Request $request): bool
    {
        return $request->cookie(self::COOKIE) === self::ACCEPTED;
    }

    public static function motorsView(Request $request): string
    {
        return self::preference($request, 'view', self::MOTORS_VIEW, self::MOTORS_VIEWS, 'grid');
    }

    /** '24' | '48' | '99' | 'all' */
    public static function motorsPerPage(Request $request): string
    {
        $requested = $request->query('perPage');

        // старые ссылки «Összes» передавали число мотоциклов вместо 'all'
        if (is_string($requested) && ctype_digit($requested) && (int) $requested > 99) {
            $request->query->set('perPage', 'all');
        }

        return self::preference($request, 'perPage', self::MOTORS_PER_PAGE, self::MOTORS_PER_PAGES, '24');
    }

    /** Пустая строка — сортировка по умолчанию (сначала последние обновлённые) */
    public static function motorsOrder(Request $request): string
    {
        return self::preference($request, 'order', self::MOTORS_ORDER, self::MOTORS_ORDERS, '');
    }

    /**
     * Значение настройки: явный параметр запроса > сохранённый в cookie (если есть согласие) > по умолчанию.
     * Явный параметр с пустым/неизвестным значением = сброс к значению по умолчанию (cookie удаляется).
     * Без согласия cookie настройки не пишется, а существующая удаляется.
     */
    private static function preference(Request $request, string $param, string $cookie, array $allowed, string $default): string
    {
        $accepted = self::accepted($request);
        $saved = $request->cookie($cookie);
        $savedValid = in_array($saved, $allowed, true);

        if ($request->query->has($param)) {
            $requested = $request->query($param);
            $value = in_array($requested, $allowed, true) ? $requested : $default;
            $store = $accepted;
        } else {
            $value = $accepted && $savedValid ? $saved : $default;
            $store = $accepted && $saved !== null && !$savedValid;
        }

        if ($store && $value !== $saved) {
            if ($value === $default) {
                Cookie::queue(Cookie::forget($cookie));
            } else {
                // httpOnly = false: при отказе от cookie баннер удаляет её сразу из JS
                Cookie::queue(Cookie::make($cookie, $value, self::LIFETIME, null, null, null, false, false, 'lax'));
            }
        } elseif (!$accepted && $saved !== null) {
            Cookie::queue(Cookie::forget($cookie));
        }

        return $value;
    }
}
