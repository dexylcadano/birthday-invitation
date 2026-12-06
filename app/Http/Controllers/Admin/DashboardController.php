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
            'guests' => fn ($query) => $query->with('rsvp')->latest(),
            'rsvps' => fn ($query) => $query->latest(),
            'reminderRules',
        ]);

        $stats = [
            'invited' => $event->guests->count(),
            'attending' => $event->rsvps->where('attendance', 'attending')->count(),
            'declined' => $event->rsvps->where('attendance', 'declined')->count(),
        ];

        $emailLogs = EmailLog::query()->latest()->limit(20)->get();

        return view('admin.dashboard', compact('event', 'stats', 'emailLogs'));
    }
}
