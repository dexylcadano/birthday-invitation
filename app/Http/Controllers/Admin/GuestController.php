<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use App\Services\InvitationMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GuestController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:190', Rule::unique('guests')->where('event_id', $event->id)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $event->guests()->create($validated);

        return back()->with('status', 'Guest added to the invitation list.');
    }

    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => [
                'required', 'email:rfc', 'max:190',
                Rule::unique('guests')->where('event_id', $guest->event_id)->ignore($guest->id),
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($guest, $validated): void {
            $guest->update($validated);
            $guest->rsvp?->update([
                'full_name' => $validated['full_name'],
                'email' => strtolower($validated['email']),
            ]);
        });

        return back()->with('status', 'Guest updated.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        $guest->delete();

        return back()->with('status', 'Guest removed.');
    }

    public function send(Guest $guest, InvitationMailer $mailer): RedirectResponse
    {
        if ($guest->unsubscribed_at) {
            return back()->withErrors(['email' => 'This guest unsubscribed from invitation email.']);
        }

        $mailer->queueInvitation($guest);

        return back()->with('status', "Invitation queued for {$guest->email}.");
    }

    public function sendPending(Event $event, InvitationMailer $mailer): RedirectResponse
    {
        $count = 0;
        $event->guests()
            ->whereNull('invitation_sent_at')
            ->whereNull('unsubscribed_at')
            ->each(function (Guest $guest) use ($mailer, &$count): void {
                $mailer->queueInvitation($guest);
                $count++;
            });

        return back()->with('status', "{$count} pending invitation(s) queued.");
    }
}
