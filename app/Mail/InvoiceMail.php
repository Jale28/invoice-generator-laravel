<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Invoice from Invoice Generator',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',  // this is the view we’ll create next
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
