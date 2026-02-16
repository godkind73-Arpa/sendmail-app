<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;


    public function __construct(public $details) {}

   
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Got a new message for you!',
        );
    }

    
    public function content(): Content
    {
        return new Content(
            view: 'custom_mail', 
        );
    }

 
    public function attachments(): array
    {
        return [];
    }
}