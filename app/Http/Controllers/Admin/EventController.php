<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'celebrant_name' => ['required', 'string', 'max:150'],
            'age' => ['nullable', 'integer', 'min:1', 'max:150'],
            'headline' => ['required', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:2000'],
            'event_at' => ['required', 'date'],
            'timezone' => ['required', 'timezone:all'],
            'venue_name' => ['required', 'string', 'max:190'],
            'venue_address' => ['required', 'string', 'max:1000'],
            'maps_url' => ['nullable', 'url:http,https', 'max:2000'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $event->update($validated);

        return redirect()->to(route('admin.dashboard').'#invitation-settings')
            ->with('status', 'Invitation settings updated.');
    }
}
