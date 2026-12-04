<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\ReminderRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReminderController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $event->reminderRules()->create($this->validated($request));

        return back()->with('status', 'Reminder rule added.');
    }

    public function update(Request $request, ReminderRule $reminder): RedirectResponse
    {
        $reminder->update($this->validated($request));

        return back()->with('status', 'Reminder rule updated.');
    }

    public function destroy(ReminderRule $reminder): RedirectResponse
    {
        $reminder->delete();

        return back()->with('status', 'Reminder rule removed.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'kind' => ['required', Rule::in(['weekly', 'days_before'])],
            'days_before' => ['nullable', 'required_if:kind,days_before', 'integer', 'min:0', 'max:365'],
            'weekday' => ['nullable', 'required_if:kind,weekly', 'integer', 'between:0,6'],
            'send_at' => ['required', 'date_format:H:i'],
            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:4000'],
        ]);

        $validated['days_before'] = $validated['kind'] === 'days_before' ? $validated['days_before'] : null;
        $validated['weekday'] = $validated['kind'] === 'weekly' ? $validated['weekday'] : null;
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
