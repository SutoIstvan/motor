<?php

namespace App\Mail\Newsletter;

use App\Models\Motor;
use App\Models\Subscriber;
use Illuminate\Mail\Mailables\Envelope;

/** «Csökkent az ár» — для тех, кто следит за ценой мотоцикла. */
class PriceDropMail extends NewsletterMailable
{
    public function __construct(Subscriber $subscriber, public Motor $motor, public int $oldPrice)
    {
        parent::__construct($subscriber);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Csökkent az ár: ' . $this->motor->name);
    }

    protected function template(): string
    {
        return 'price-drop';
    }

    protected function campaign(): string
    {
        return 'price_drop';
    }
}
