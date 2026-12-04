<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Rsvp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RsvpController extends Controller
{
    public function update(Request $request, Rsvp $rsvp): RedirectResponse
    {
        $validated = $request->validate([
            'attendance' => ['required', Rule::in(['attending', 'maybe', 'declined'])],
            'guest_count' => ['required', 'integer', 'min:1', 'max:10'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $rsvp->update($validated);

        return back()->with('status', 'RSVP updated.');
    }

    public function destroy(Rsvp $rsvp): RedirectResponse
    {
        $rsvp->delete();

        return back()->with('status', 'RSVP removed.');
    }

    public function export(Event $event): StreamedResponse
    {
        $filename = 'rsvps-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($event): void {
            $stream = fopen('php://output', 'wb');
            fputcsv($stream, ['Full name', 'Email', 'Attendance', 'Party size', 'Message', 'Submitted at']);

            $event->rsvps()->latest()->each(function (Rsvp $rsvp) use ($stream): void {
                fputcsv($stream, [
                    $rsvp->full_name,
                    $rsvp->email,
                    $rsvp->attendance,
                    $rsvp->guest_count,
                    $rsvp->message,
                    $rsvp->created_at?->toIso8601String(),
                ]);
            });

            fclose($stream);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
