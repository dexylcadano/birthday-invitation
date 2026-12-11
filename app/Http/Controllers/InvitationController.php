<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Rsvp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function index(Request $request): View
    {
        $event = Event::query()->with('programItems')->firstOrFail();

        abort_unless($event->is_published || Auth::check(), 404);

        $guest = null;
        if ($request->filled('invite')) {
            $guest = Guest::query()
                ->with('rsvp')
                ->where('event_id', $event->id)
                ->where('token', $request->string('invite'))
                ->first();
        }

        return view('invitation', compact('event', 'guest'));
    }

    public function store(Request $request): RedirectResponse
    {
        $event = Event::query()->firstOrFail();

        if ($event->rsvp_deadline?->isPast()) {
            return back()->withErrors(['rsvp' => 'The RSVP window has closed. Please contact the host directly.'])->withInput();
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'cellphone_number' => ['required', 'string', 'max:30', 'regex:/^[0-9+().\-\s]{7,30}$/'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'attendance' => ['required', Rule::in(['attending', 'declined'])],
            'invite_token' => ['nullable', 'string', 'max:64'],
            'website' => ['nullable', 'size:0'],
        ], [
            'cellphone_number.regex' => 'Please enter a valid cellphone number.',
            'attendance.required' => 'Please confirm whether you can attend.',
        ]);

        DB::transaction(function () use ($event, $validated): void {
            $guest = null;
            if (! empty($validated['invite_token'])) {
                $guest = Guest::query()
                    ->where('event_id', $event->id)
                    ->where('token', $validated['invite_token'])
                    ->first();
            }

            $email = strtolower($guest?->email ?? $validated['email']);
            $guest ??= Guest::query()->firstOrCreate(
                ['event_id' => $event->id, 'email' => $email],
                ['full_name' => $validated['full_name']],
            );

            $guest->update(['full_name' => $validated['full_name']]);

            $rsvp = Rsvp::query()->updateOrCreate(
                ['event_id' => $event->id, 'guest_id' => $guest->id],
                [
                    'full_name' => $validated['full_name'],
                    'cellphone_number' => $validated['cellphone_number'],
                    'email' => $email,
                    'attendance' => $validated['attendance'],
                ],
            );
        });

        return redirect()->route('invitation', array_filter(['invite' => $validated['invite_token'] ?? null]))
            ->with('rsvp_success', 'Your RSVP is in. The host has saved your response.')
            ->with('rsvp_attendance', $validated['attendance']);
    }

    public function unsubscribe(Guest $guest): View
    {
        $guest->update(['unsubscribed_at' => now()]);

        return view('unsubscribe', compact('guest'));
    }
}
