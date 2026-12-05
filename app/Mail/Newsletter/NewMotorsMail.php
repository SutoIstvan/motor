<?php

namespace App\Mail\Newsletter;

use App\Models\Subscriber;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Collection;

/**
 * «Új motor érkezett». Один мотоцикл — большое фото, описание, кнопка «Részletek».
 * Несколько мотоциклов в одном окне рассылки — подборка карточками.
 */
class NewMotorsMail extends NewsletterMailable
{
    public function __construct(Subscriber $subscriber, public Collection $motors)
    {
        parent::__construct($subscriber);
    }

    public function envelope(): Envelope
    {
        $subject = $this->motors->count() === 1
            ? 'Új motor érkezett: ' . $this->motors->first()->name
            : $this->motors->count() . ' új motor érkezett a Márka Motorcenterbe';

        return new Envelope(subject: $subject);
    }

    protected function template(): string
    {
        return 'new-motors';
    }

    protected function campaign(): string
    {
        return 'new_motor';
    }
}
