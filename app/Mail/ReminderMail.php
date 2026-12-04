<?php

namespace App\Mail;

use App\Models\EmailLog;
use App\Models\Guest;
use App\Models\ReminderRule;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Guest $guest,
        public ReminderRule $rule,
        public EmailLog $emailLog,
        public int $daysRemaining,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->rule->subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.reminder');
    }
}
