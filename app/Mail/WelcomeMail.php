<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;


class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $verificationLink;

    public function __construct($name, $verificationLink)
    {
        $this->name = $name;
        $this->verificationLink = $verificationLink;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Faqy Tech',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcomeEmail',
        );
    }
}
