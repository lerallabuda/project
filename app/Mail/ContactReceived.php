<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactReceived extends Mailable
{
    public function __construct(public ContactMessage $contact)
    {
    }

    public function envelope(): Envelope
    {
        // переводы строк вырезаем, чтобы нельзя было подмешать лишние заголовки письма
        $clean = fn (string $v) => str_replace(["\r", "\n"], ' ', $v);

        return new Envelope(
            replyTo: [new Address($this->contact->email, $clean($this->contact->name))],
            subject: '[Zen Co.] ' . $clean($this->contact->subject),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-received');
    }
}