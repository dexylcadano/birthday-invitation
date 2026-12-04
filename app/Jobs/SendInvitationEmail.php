<?php

namespace App\Jobs;

use App\Mail\PartyInvitationMail;
use App\Models\EmailLog;
use App\Models\Guest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendInvitationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public Guest $guest, public EmailLog $emailLog) {}

    public function handle(): void
    {
        Mail::to($this->guest->email)->send(new PartyInvitationMail($this->guest, $this->emailLog));
        $this->emailLog->update(['status' => 'sent', 'sent_at' => now(), 'error' => null]);
    }

    public function failed(?Throwable $exception): void
    {
        $this->emailLog->update([
            'status' => 'failed',
            'error' => $exception?->getMessage() ?? 'The queued invitation email failed.',
        ]);
    }
}
