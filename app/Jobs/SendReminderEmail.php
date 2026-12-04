<?php

namespace App\Jobs;

use App\Mail\ReminderMail;
use App\Models\EmailLog;
use App\Models\Guest;
use App\Models\ReminderRule;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendReminderEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public Guest $guest,
        public ReminderRule $rule,
        public EmailLog $emailLog,
        public int $daysRemaining,
    ) {}

    public function handle(): void
    {
        Mail::to($this->guest->email)->send(
            new ReminderMail($this->guest, $this->rule, $this->emailLog, $this->daysRemaining),
        );
        $this->emailLog->update(['status' => 'sent', 'sent_at' => now(), 'error' => null]);
    }

    public function failed(?Throwable $exception): void
    {
        $this->emailLog->update([
            'status' => 'failed',
            'error' => $exception?->getMessage() ?? 'The queued reminder email failed.',
        ]);
    }
}
