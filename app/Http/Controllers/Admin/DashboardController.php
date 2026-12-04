<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\Event;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $event = Event::query()->firstOrFail();
        $event->load([
            'programItems',
            'questions',
            'guests' => fn ($query) => $query->with('rsvp')->latest(),
            'rsvps' => fn ($query) => $query->with(['guest', 'answers.question'])->latest(),
            'reminderRules',
        ]);

        $stats = [
            'invited' => $event->guests->count(),
            'attending' => $event->rsvps->where('attendance', 'attending')->sum('guest_count'),
            'maybe' => $event->rsvps->where('attendance', 'maybe')->count(),
            'declined' => $event->rsvps->where('attendance', 'declined')->count(),
        ];

        $emailLogs = EmailLog::query()->latest()->limit(20)->get();

        return view('admin.dashboard', compact('event', 'stats', 'emailLogs'));
    }
}
