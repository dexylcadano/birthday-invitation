<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\RsvpQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $event->questions()->create($this->validated($request));

        return back()->with('status', 'RSVP question added.');
    }

    public function update(Request $request, RsvpQuestion $question): RedirectResponse
    {
        $question->update($this->validated($request));

        return back()->with('status', 'RSVP question updated.');
    }

    public function destroy(RsvpQuestion $question): RedirectResponse
    {
        $question->delete();

        return back()->with('status', 'RSVP question removed.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:250'],
            'type' => ['required', Rule::in(['text', 'textarea', 'select', 'radio', 'checkbox'])],
            'options_text' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $options = collect(preg_split('/\r\n|\r|\n/', $validated['options_text'] ?? ''))
            ->map(fn ($option) => trim($option))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (in_array($validated['type'], ['select', 'radio', 'checkbox'], true) && count($options) < 2) {
            throw ValidationException::withMessages([
                'options_text' => 'Choice questions need at least two options, one per line.',
            ]);
        }

        return [
            'prompt' => $validated['prompt'],
            'type' => $validated['type'],
            'options' => in_array($validated['type'], ['select', 'radio', 'checkbox'], true) ? $options : null,
            'sort_order' => $validated['sort_order'],
            'is_required' => $request->boolean('is_required'),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
