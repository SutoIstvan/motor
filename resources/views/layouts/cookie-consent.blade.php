{{--
    Баннер согласия на cookie.
    cookie_consent = accepted | rejected (1 год). Сам выбор хранится всегда — это необходимая cookie,
    иначе баннер появлялся бы на каждой странице. Функциональные cookie (motors_view) пишутся только при accepted.
    Повторно открыть баннер: любой элемент с атрибутом data-cookie-settings.
    Изменение согласия рассылает событие "cookieconsent:change" (detail.value).
--}}
@php($cookieConsentValue = request()->cookie(\App\Support\CookieConsent::COOKIE))

<style>
    #cookie-consent {
        position: fixed;
        left: 16px;
        right: 16px;
        bottom: 16px;
        z-index: 99998;
        max-width: 760px;
        margin: 0 auto;
        padding: 18px 22px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, .18);
        border-bottom: 2px solid #d74949;
        font-size: 15px;
        line-height: 1.45;
        color: #333;
    }

    #cookie-consent[hidden] {
        display: none;
    }

    #cookie-consent p {
        margin: 0 0 12px;
    }

    #cookie-consent a {
        color: #d74949;
    }

    #cookie-consent .cookie-consent-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: flex-end;
    }

    #cookie-consent button {
        border: 0;
        border-radius: 50px;
        padding: 9px 20px;
        font-size: 15px;
        cursor: pointer;
        transition: background-color .2s ease-in-out;
    }

    #cookie-consent .cookie-consent-accept {
        background: #d74949;
        color: #fff;
    }

    #cookie-consent .cookie-consent-accept:hover {
        background: #c03b3b;
    }

    #cookie-consent .cookie-consent-reject {
        background: #ababab;
        color: #fff;
    }

    #cookie-consent .cookie-consent-reject:hover {
        background: #979797;
    }
</style>

<div id="cookie-consent" role="dialog" aria-live="polite" aria-label="Süti beállítások"
     @if (in_array($cookieConsentValue, [\App\Support\CookieConsent::ACCEPTED, \App\Support\CookieConsent::REJECTED], true)) hidden @endif>
    <p>
        Weboldalunk sütiket (cookie-kat) használ. A működéshez szükséges sütik mindig aktívak,
        a funkcionális sütik (pl. a motorlista megjelenítési módjának megjegyzése) csak az Ön hozzájárulásával kerülnek mentésre.
        Részletek: <a href="{{ route('gdpr') }}">Adatvédelmi tájékoztató</a>.
    </p>
    <div class="cookie-consent-actions">
        <button type="button" class="cookie-consent-reject" data-cookie-consent="{{ \App\Support\CookieConsent::REJECTED }}">Elutasítom</button>
        <button type="button" class="cookie-consent-accept" data-cookie-consent="{{ \App\Support\CookieConsent::ACCEPTED }}">Elfogadom</button>
    </div>
</div>

<script>
    (function () {
        var CONSENT = @json(\App\Support\CookieConsent::COOKIE);
        var ACCEPTED = @json(\App\Support\CookieConsent::ACCEPTED);
        // функциональные cookie, которые нужно удалить при отказе
        var OPTIONAL = @json(\App\Support\CookieConsent::OPTIONAL);
        var YEAR = 365 * 24 * 60 * 60;

        function setCookie(name, value, maxAge) {
            document.cookie = name + '=' + encodeURIComponent(value)
                + '; max-age=' + maxAge
                + '; path=/; SameSite=Lax'
                + (location.protocol === 'https:' ? '; Secure' : '');
        }

        function getCookie(name) {
            var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
            return match ? decodeURIComponent(match[1]) : null;
        }

        window.CookieConsent = {
            get: function () {
                return getCookie(CONSENT);
            },
            accepted: function () {
                return getCookie(CONSENT) === ACCEPTED;
            },
            // пишет функциональную cookie только при наличии согласия
            setOptional: function (name, value) {
                if (this.accepted()) {
                    setCookie(name, value, YEAR);
                }
            },
            open: function () {
                document.getElementById('cookie-consent').hidden = false;
            }
        };

        function choose(value) {
            setCookie(CONSENT, value, YEAR);

            if (value !== ACCEPTED) {
                OPTIONAL.forEach(function (name) {
                    setCookie(name, '', 0);
                });
            }

            document.getElementById('cookie-consent').hidden = true;
            document.dispatchEvent(new CustomEvent('cookieconsent:change', { detail: { value: value } }));
        }

        document.addEventListener('click', function (e) {
            var choice = e.target.closest('[data-cookie-consent]');
            if (choice) {
                choose(choice.getAttribute('data-cookie-consent'));
                return;
            }

            if (e.target.closest('[data-cookie-settings]')) {
                e.preventDefault();
                window.CookieConsent.open();
            }
        });
    })();
</script>
