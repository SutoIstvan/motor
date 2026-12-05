<?php

return [
    // Через сколько минут после сохранения мотоцикла (с галочкой) уходит письмо «új motor».
    // Время на то, чтобы поправить фото и описание. Мотоциклы, попавшие в одно окно, уходят одним письмом-подборкой.
    'new_motor_delay_minutes' => (int) env('NEWSLETTER_NEW_MOTOR_DELAY', 30),

    // Письмо о снижении цены уходит, только если цена не менялась столько минут (защита от опечаток в админке).
    'price_drop_delay_minutes' => (int) env('NEWSLETTER_PRICE_DROP_DELAY', 15),

    // Минимальное снижение цены в процентах, о котором стоит писать.
    'price_drop_min_percent' => (float) env('NEWSLETTER_PRICE_DROP_MIN_PERCENT', 1),

    // Не чаще одного письма о цене одного мотоцикла одному подписчику за N часов.
    'price_drop_cooldown_hours' => (int) env('NEWSLETTER_PRICE_DROP_COOLDOWN', 24),

    // Отписавшиеся удаляются из базы через N дней (GDPR: храним только для подтверждения отписки).
    'purge_unsubscribed_after_days' => (int) env('NEWSLETTER_PURGE_AFTER_DAYS', 365),

    // Адрес для mailto в заголовке List-Unsubscribe (запасной способ отписки).
    'unsubscribe_mailto' => env('NEWSLETTER_UNSUBSCRIBE_MAILTO', 'info@markamotor.hu'),
];
