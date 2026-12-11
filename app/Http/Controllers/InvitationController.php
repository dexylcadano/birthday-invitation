<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Support\PhilippineMobileNumber;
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

        return view('invitation', [
            'event' => $event,
            'mobileNumberPattern' => PhilippineMobileNumber::INPUT_PATTERN,
        ]);
    }

    public function storeRsvp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'cellphone_number' => ['bail', 'required', 'string', 'max:16', 'regex:/\A'.PhilippineMobileNumber::INPUT_PATTERN.'\z/'],
            'attendance' => ['required', Rule::in(['attending', 'declined'])],
            'website' => ['nullable', 'size:0'],
        ], [
            'cellphone_number.regex' => 'Enter a Philippine cellphone number, such as 0917 123 4567 or +63 917 123 4567.',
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

        return redirect()->to(route('invitation').'#rsvp')
            ->with('rsvp_success', true)
            ->with('rsvp_attendance', $guest->attendance);
    }
}
