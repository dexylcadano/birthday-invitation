<?php

namespace App\Console\Commands;

use App\Jobs\SendReminderEmail;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Guest;
use App\Models\ReminderRule;
use Illuminate\Console\Command;
use Throwable;

class SendEventReminders extends Command
{
    protected $signature = 'reminders:send {--force : Ignore the configured hour when checking due rules}';

    protected $description = 'Queue due invitation reminder emails without sending duplicates';

    public function handle(): int
    {
        $queued = 0;

        Event::query()->where('is_published', true)->each(function (Event $event) use (&$queued): void {
            $now = now($event->timezone);
            $eventAt = $event->event_at->copy()->timezone($event->timezone);

            if ($eventAt->isPast()) {
                return;
            }

            $daysRemaining = (int) $now->copy()->startOfDay()->diffInDays($eventAt->copy()->startOfDay(), false);

            $event->reminderRules()->where('is_active', true)->each(
                function (ReminderRule $rule) use ($event, $now, $daysRemaining, &$queued): void {
                    if (! $this->option('force') && substr($rule->send_at, 0, 2) !== $now->format('H')) {
                        return;
                    }

                    $isDue = $rule->kind === 'days_before'
                        ? $rule->days_before === $daysRemaining
                        : $rule->weekday === $now->dayOfWeek;

                    if (! $isDue) {
                        return;
                    }

                    $event->guests()
                        ->whereNull('unsubscribed_at')
                        ->with('rsvp')
                        ->each(function (Guest $guest) use ($event, $rule, $now, $daysRemaining, &$queued): void {
                            if ($guest->rsvp?->attendance === 'declined') {
                                return;
                            }

                            $uniqueKey = "reminder:{$rule->id}:{$guest->id}:{$now->toDateString()}";
                            if (EmailLog::query()->where('unique_key', $uniqueKey)->exists()) {
                                return;
                            }

                            $log = EmailLog::query()->create([
                                'event_id' => $event->id,
                                'guest_id' => $guest->id,
                                'rsvp_id' => $guest->rsvp?->id,
                                'reminder_rule_id' => $rule->id,
                                'type' => 'reminder',
                                'recipient' => $guest->email,
                                'subject' => $rule->subject,
                                'status' => 'queued',
                                'unique_key' => $uniqueKey,
                            ]);

                            try {
                                SendReminderEmail::dispatch($guest, $rule, $log, $daysRemaining);
                                $queued++;
                            } catch (Throwable $exception) {
                                $log->update(['status' => 'failed', 'error' => $exception->getMessage()]);
                                report($exception);
                            }
                        });
                },
            );
        });

        $this->info("Queued {$queued} reminder email(s).");

        return self::SUCCESS;
    }
}
