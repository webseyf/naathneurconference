<?php

namespace App\Mail;

use App\Models\DelegateRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DelegateRegistrationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public DelegateRegistration $registration)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Delegate Registration [' . $this->registration->reference_no . ']: ' . $this->registration->full_name,
            replyTo: [$this->registration->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.delegate-registration',
        );
    }
}

