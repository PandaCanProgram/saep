<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class InquiryAcknowledged extends Mailable
{
    use Queueable, SerializesModels;

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            replyTo: [new Address(config('society.email'), 'SAEP Secretariat')],
            subject: 'We received your inquiry - SAEP',
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.inquiry-acknowledged');
    }

    public function headers(): Headers
    {
        return new Headers(text: ['Auto-Submitted' => 'auto-replied', 'X-Auto-Response-Suppress' => 'All']);
    }
}
