<?php

namespace App\Mail;

use App\Models\EmailLog;
use App\Models\Guest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PartyInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Guest $guest, public EmailLog $emailLog) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                (string) config('mail.from.address'),
                $this->guest->event->celebrant_name."'s Birthday",
            ),
            subject: $this->guest->event->invitation_subject,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.party-invitation');
    }
}
