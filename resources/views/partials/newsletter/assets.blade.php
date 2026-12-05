{{--
    Общие стили и JS форм подписки (подключается один раз на страницу через @once).
    - Отправка через fetch: страница не перезагружается, ответ показывается под формой.
    - Cloudflare Turnstile загружается только при первом фокусе на форме, чтобы не тормозить каждую страницу.
      Режим interaction-only: обычно невидим, проверку показывает только при подозрении на бота.
--}}
@once
<style>
    .nl-form { position: relative; }
    .nl-form .nl-row { display: flex; flex-wrap: wrap; gap: 10px; }
    .nl-form .nl-email {
        flex: 1 1 220px; min-width: 0; padding: 11px 20px; font-size: 16px;
        border: 1px solid #d9d9d9; border-radius: 50px; outline: none; background: #fff; color: #333;
    }
    .nl-form .nl-email:focus { border-color: #d74949; box-shadow: 0 0 0 3px rgba(215, 73, 73, .15); }
    .nl-form .nl-btn {
        flex: 0 0 auto; padding: 11px 26px; font-size: 16px; font-weight: 500; color: #fff;
        background: #d74949; border: 0; border-radius: 50px; cursor: pointer; transition: background-color .2s ease-in-out;
    }
    .nl-form .nl-btn:hover { background: #951e1e; }
    .nl-form .nl-btn:disabled { opacity: .65; cursor: wait; }
    .nl-form .nl-consent { display: flex; gap: 8px; align-items: flex-start; margin-top: 10px; font-size: 13px; line-height: 1.4; }
    .nl-form .nl-consent input { margin-top: 3px; flex: 0 0 auto; accent-color: #d74949; }
    .nl-form .nl-consent a { color: #d74949; }
    .nl-form .nl-check { display: flex; gap: 8px; align-items: center; margin-top: 10px; font-size: 14px; }
    .nl-form .nl-check input { accent-color: #d74949; }
    .nl-form .nl-hp { position: absolute !important; left: -10000px !important; width: 1px; height: 1px; overflow: hidden; }
    .nl-form .nl-turnstile:not(:empty) { margin-top: 10px; }
    .nl-form .nl-message { display: none; margin-top: 10px; padding: 10px 14px; border-radius: 8px; font-size: 14px; }
    .nl-form .nl-message.is-ok { display: block; background: #e9f7ef; color: #1e7b45; }
    .nl-form .nl-message.is-error { display: block; background: #fdecec; color: #b42323; }
    .nl-form.is-done .nl-fields { display: none; }

    /* футер (тёмный фон) */
    .nl-footer { padding: 0 0 50px; margin-bottom: 50px; border-bottom: 1px solid rgba(255, 255, 255, .12); }
    .nl-footer h4 { color: #fff; margin-bottom: 6px; }
    .nl-footer p.nl-lead { color: rgba(255, 255, 255, .75); margin-bottom: 0; }
    .nl-footer .nl-consent { color: rgba(255, 255, 255, .7); }
    .nl-footer .nl-email { border-color: transparent; }

    /* блок на главной */
    .nl-home { padding: 70px 0; background: #f7f7f7; }
    .nl-home .nl-card { max-width: 820px; margin: 0 auto; padding: 40px; background: #fff; border-radius: 12px; border-bottom: 2px solid #d74949; box-shadow: 0 0 60px rgba(0, 0, 0, .06); }
    .nl-home h6 { color: #d74949; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }
    .nl-home .nl-filters { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 12px; }
    .nl-home .nl-filters select, .nl-home .nl-filters input { flex: 1 1 180px; padding: 9px 14px; font-size: 15px; border: 1px solid #d9d9d9; border-radius: 50px; background: #fff; color: #555; }
    .nl-home .nl-filters-toggle { font-size: 14px; color: #d74949; background: none; border: 0; padding: 0; margin-top: 10px; text-decoration: underline; cursor: pointer; }
    @media (max-width: 576px) { .nl-home .nl-card { padding: 24px 18px; } }

    /* «Árfigyelés» на странице мотоцикла */
    .nl-watch-toggle { display: inline-flex; align-items: center; gap: 8px; }
    .nl-watch { margin-top: 12px; padding: 18px; background: #f7f7f7; border-radius: 10px; border-left: 3px solid #d74949; }
    .nl-watch[hidden] { display: none; }
    .nl-watch p { margin-bottom: 10px; font-size: 14px; }

    /* каталог: «értesítést kérek ilyen motorokról» */
    .nl-catalog { margin: 0 0 20px; padding: 18px 20px; background: #f7f7f7; border-radius: 10px; }
    .nl-catalog .nl-catalog-title { font-weight: 600; margin-bottom: 4px; }
    .nl-catalog .nl-catalog-filters { font-size: 14px; color: #666; margin-bottom: 10px; }
</style>

<script>
    (function () {
        var SITEKEY = @json(config('services.turnstile.key'));
        var loader = null;

        function loadTurnstile() {
            if (loader) return loader;

            loader = new Promise(function (resolve, reject) {
                if (window.turnstile) return resolve(window.turnstile);

                // на странице «Felvásárlás» Turnstile уже подключён — ждём его, а не грузим второй раз
                var existing = document.querySelector('script[src*="challenges.cloudflare.com/turnstile"]');
                if (existing) {
                    var tries = 0;
                    var timer = setInterval(function () {
                        if (window.turnstile) { clearInterval(timer); resolve(window.turnstile); }
                        else if (++tries > 100) { clearInterval(timer); reject(new Error('turnstile')); }
                    }, 100);
                    return;
                }

                window.__nlTurnstileLoaded = function () { resolve(window.turnstile); };
                var s = document.createElement('script');
                s.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=__nlTurnstileLoaded';
                s.async = true;
                s.onerror = function () { loader = null; reject(new Error('turnstile')); };
                document.head.appendChild(s);
            });

            return loader;
        }

        function ensureWidget(form) {
            if (form._nlReady) return form._nlReady;

            form._nlReady = loadTurnstile().then(function (turnstile) {
                form._nlWidget = turnstile.render(form.querySelector('.nl-turnstile'), {
                    sitekey: SITEKEY,
                    appearance: 'interaction-only',
                    language: 'hu',
                    callback: function (token) {
                        form._nlToken = token;
                        if (form._nlWaiting) { form._nlWaiting(token); form._nlWaiting = null; }
                    },
                    'expired-callback': function () { form._nlToken = null; },
                    'error-callback': function () { form._nlToken = null; }
                });
            }).catch(function (e) { form._nlReady = null; throw e; });

            return form._nlReady;
        }

        function getToken(form) {
            return ensureWidget(form).then(function () {
                if (form._nlToken) return form._nlToken;

                return new Promise(function (resolve, reject) {
                    form._nlWaiting = resolve;
                    setTimeout(function () { reject(new Error('turnstile-timeout')); }, 30000);
                });
            });
        }

        function showMessage(form, text, ok) {
            var box = form.querySelector('.nl-message');
            box.textContent = text;
            box.className = 'nl-message ' + (ok ? 'is-ok' : 'is-error');
        }

        function init(form) {
            if (form._nlInit) return;
            form._nlInit = true;

            form.addEventListener('focusin', function () { ensureWidget(form).catch(function () {}); }, { once: true });

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!form.checkValidity()) { form.reportValidity(); return; }

                var btn = form.querySelector('.nl-btn');
                btn.disabled = true;
                showMessage(form, 'Küldés…', true);

                getToken(form)
                    .then(function (token) {
                        var data = new FormData(form);
                        data.set('cf-turnstile-response', token);

                        return fetch(form.action, {
                            method: 'POST',
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin',
                            body: data
                        });
                    })
                    .then(function (res) {
                        return res.json().catch(function () { return {}; }).then(function (json) {
                            if (res.ok && json.ok) {
                                showMessage(form, json.message, true);
                                form.classList.add('is-done');
                                return;
                            }

                            var msg = 'Hiba történt, kérjük, próbálja újra később.';
                            if (res.status === 422 && json.errors) {
                                msg = Object.values(json.errors)[0][0];
                            } else if (res.status === 429) {
                                msg = 'Túl sok próbálkozás. Kérjük, próbálja újra egy perc múlva.';
                            } else if (res.status === 419) {
                                msg = 'Az oldal lejárt. Kérjük, frissítse az oldalt, és próbálja újra.';
                            }
                            showMessage(form, msg, false);
                        });
                    })
                    .catch(function () {
                        showMessage(form, 'A robotszűrő nem töltődött be. Kérjük, ellenőrizze az internetkapcsolatot, és próbálja újra.', false);
                    })
                    .finally(function () {
                        btn.disabled = false;
                        // токен Turnstile одноразовый
                        form._nlToken = null;
                        if (window.turnstile && form._nlWidget !== undefined) window.turnstile.reset(form._nlWidget);
                    });
            });
        }

        function initAll() {
            document.querySelectorAll('form[data-newsletter-form]').forEach(init);

            // кнопки, раскрывающие скрытый блок (Árfigyelés, фильтры на главной)
            document.querySelectorAll('[data-nl-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = document.getElementById(btn.getAttribute('data-nl-toggle'));
                    if (!target) return;
                    target.hidden = !target.hidden;
                    btn.setAttribute('aria-expanded', String(!target.hidden));
                    if (!target.hidden) {
                        var input = target.querySelector('input[type=email], select');
                        if (input) input.focus();
                    }
                });
            });
        }

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll);
        else initAll();
    })();
</script>
@endonce
