<?php

namespace App\Services;

use App\Jobs\SendInvitationEmail;
use App\Models\EmailLog;
use App\Models\Guest;
use Illuminate\Support\Str;

class InvitationMailer
{
    public function queueInvitation(Guest $guest): EmailLog
    {
        $guest->loadMissing('event');

        $log = EmailLog::query()->create([
            'event_id' => $guest->event_id,
            'guest_id' => $guest->id,
            'rsvp_id' => $guest->rsvp?->id,
            'type' => 'invitation',
            'recipient' => $guest->email,
            'subject' => $guest->event->invitation_subject,
            'status' => 'queued',
            'unique_key' => 'invitation:'.$guest->id.':'.Str::uuid(),
        ]);

        SendInvitationEmail::dispatch($guest, $log);
        $guest->update(['invitation_sent_at' => now()]);

        return $log;
    }
}
