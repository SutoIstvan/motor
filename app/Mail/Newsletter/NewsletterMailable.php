<?php

namespace App\Mail\Newsletter;

use App\Models\Contacts;
use App\Models\Motor;
use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

/**
 * Общее для всех писем рассылки:
 * - заголовки List-Unsubscribe / List-Unsubscribe-Post (кнопка «Отписаться» в Gmail/Yahoo/Outlook, RFC 8058);
 * - ссылки отписки и настроек в подвале;
 * - ссылки на сайт с UTM-метками, чтобы видеть переходы из рассылки в статистике.
 */
abstract class NewsletterMailable extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;

    public function __construct(public Subscriber $subscriber)
    {
    }

    /** Имя шаблона в resources/views/emails/newsletter (без расширения). */
    abstract protected function template(): string;

    /** Значение utm_campaign. */
    abstract protected function campaign(): string;

    /** Данные для шаблона, кроме общих. */
    protected function data(): array
    {
        return [];
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter.' . $this->template(),
            text: 'emails.newsletter.' . $this->template() . '-text',
            with: array_merge([
                'subscriber' => $this->subscriber,
                'contacts' => Contacts::find(1),
                'unsubscribeUrl' => $this->subscriber->unsubscribeUrl(),
                'preferencesUrl' => $this->subscriber->preferencesUrl(),
                'campaign' => $this->campaign(),
            ], $this->data()),
        );
    }

    public function headers(): Headers
    {
        return new Headers(text: [
            'List-Unsubscribe' => sprintf(
                '<%s>, <mailto:%s?subject=Leiratkozas>',
                $this->subscriber->oneClickUnsubscribeUrl(),
                config('newsletter.unsubscribe_mailto')
            ),
            'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
        ]);
    }

    public static function motorUrl(Motor $motor, string $campaign): string
    {
        return route('motor.show', $motor) . '?' . http_build_query([
            'utm_source' => 'newsletter',
            'utm_medium' => 'email',
            'utm_campaign' => $campaign,
        ]);
    }

    public static function price($value): string
    {
        return number_format((float) $value, 0, '.', ' ') . ' Ft';
    }
}
