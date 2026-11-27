<?php

namespace App\Mail;

use App\Models\PartnershipInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PartnershipInquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PartnershipInquiry $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Partnership Proposal: ' . $this->inquiry->organization_name . ' (' . $this->inquiry->contact_person . ')',
            replyTo: [$this->inquiry->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.partnership-inquiry',
        );
    }
}

