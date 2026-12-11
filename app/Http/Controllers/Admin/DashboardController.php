<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $event = Event::query()->with('programItems')->firstOrFail();
        $guests = Guest::query()->orderBy('full_name')->get();

        return view('admin.dashboard', compact('event', 'guests'));
    }
}
