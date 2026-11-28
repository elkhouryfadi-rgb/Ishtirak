<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** The email with the 6-digit sign-up code. */
class SignupCodeMail extends Mailable
{
    use Queueable;

    public function __construct(
        public string $name,
        public string $code,
        public int $minutes,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Your Ishtirak code: {$this->code}");
    }

    public function content(): Content
    {
        return new Content(view: 'mail.signup-code');
    }
}
