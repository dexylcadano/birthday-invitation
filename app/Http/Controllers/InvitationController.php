<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function index(): View
    {
        $event = Event::query()->with('programItems')->firstOrFail();

        abort_unless($event->is_published, 404);

        return view('invitation', compact('event'));
    }

    public function storeRsvp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'cellphone_number' => ['required', 'string', 'max:30', 'regex:/^[0-9+().\-\s]{7,30}$/'],
            'attendance' => ['required', Rule::in(['attending', 'declined'])],
        ], [
            'cellphone_number.regex' => 'Please enter a valid contact number.',
            'attendance.required' => 'Please confirm whether you can attend.',
        ]);

        $fullName = trim($validated['full_name']);
        $cellphoneNumber = trim($validated['cellphone_number']);

        $guest = Guest::query()->firstOrNew([
            'full_name' => $fullName,
            'cellphone_number' => $cellphoneNumber,
        ]);
        $guest->attendance = $validated['attendance'];
        $guest->save();

        return redirect()->to(route('invitation').'#rsvp')->with('rsvp_success', true);
    }
}
