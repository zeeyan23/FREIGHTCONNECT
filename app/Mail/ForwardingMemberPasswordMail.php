<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ForwardingMemberPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $password
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your FreightConnect Forwarding Member Password',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.forwarding-member-password',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}