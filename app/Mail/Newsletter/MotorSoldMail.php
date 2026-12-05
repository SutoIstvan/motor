<?php

namespace App\Mail\Newsletter;

use App\Models\Motor;
use App\Models\Subscriber;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Collection;

/** «Elkelt a figyelt motor» + похожие мотоциклы. */
class MotorSoldMail extends NewsletterMailable
{
    public function __construct(Subscriber $subscriber, public Motor $motor, public Collection $suggestions)
    {
        parent::__construct($subscriber);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Elkelt a figyelt motor: ' . $this->motor->name);
    }

    protected function template(): string
    {
        return 'sold';
    }

    protected function campaign(): string
    {
        return 'sold';
    }
}
