<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Rsvp;
use App\Models\RsvpAnswer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function index(Request $request): View
    {
        $event = Event::query()
            ->with(['programItems', 'questions' => fn ($query) => $query->where('is_active', true)])
            ->firstOrFail();

        abort_unless($event->is_published || Auth::check(), 404);

        $guest = null;
        if ($request->filled('invite')) {
            $guest = Guest::query()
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
            'email' => ['required', 'email:rfc', 'max:190'],
            'attendance' => ['required', Rule::in(['attending', 'maybe', 'declined'])],
            'guest_count' => ['required', 'integer', 'min:1', 'max:10'],
            'message' => ['nullable', 'string', 'max:2000'],
            'email_consent' => ['accepted'],
            'invite_token' => ['nullable', 'string', 'max:64'],
            'website' => ['nullable', 'size:0'],
        ]);

        $questions = $event->questions()->where('is_active', true)->get();
        $questionRules = [];

        foreach ($questions as $question) {
            $key = "questions.{$question->id}";
            $required = $question->is_required ? 'required' : 'nullable';

            if ($question->type === 'checkbox') {
                $questionRules[$key] = [$required, 'array', $question->is_required ? 'min:1' : 'max:20'];
                $questionRules[$key.'.*'] = ['string', Rule::in($question->options ?? [])];
            } elseif (in_array($question->type, ['select', 'radio'], true)) {
                $questionRules[$key] = [$required, 'string', Rule::in($question->options ?? [])];
            } else {
                $questionRules[$key] = [$required, 'string', 'max:2000'];
            }
        }

        $answers = Validator::make($request->all(), $questionRules)->validate()['questions'] ?? [];

        DB::transaction(function () use ($event, $request, $validated, $answers): void {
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
                    'email' => $email,
                    'attendance' => $validated['attendance'],
                    'guest_count' => $validated['guest_count'],
                    'message' => $validated['message'] ?? null,
                    'email_consent' => true,
                    'submission_fingerprint' => hash_hmac(
                        'sha256',
                        ($request->ip() ?? 'unknown').'|'.substr((string) $request->userAgent(), 0, 255),
                        (string) config('app.key'),
                    ),
                ],
            );

            $rsvp->answers()->delete();
            foreach ($answers as $questionId => $answer) {
                if ($answer === null || $answer === '' || $answer === []) {
                    continue;
                }

                RsvpAnswer::query()->create([
                    'rsvp_id' => $rsvp->id,
                    'rsvp_question_id' => $questionId,
                    'answer' => is_array($answer) ? array_values($answer) : [$answer],
                ]);
            }
        });

        return redirect()->route('invitation', array_filter(['invite' => $validated['invite_token'] ?? null]))
            ->with('rsvp_success', 'Your RSVP is in. The host has saved your response.');
    }

    public function unsubscribe(Guest $guest): View
    {
        $guest->update(['unsubscribed_at' => now()]);

        return view('unsubscribe', compact('guest'));
    }
}
