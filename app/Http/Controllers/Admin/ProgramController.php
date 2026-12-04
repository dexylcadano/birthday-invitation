<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\ProgramItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $event->programItems()->create($this->validated($request));

        return back()->with('status', 'Program item added.');
    }

    public function update(Request $request, ProgramItem $program): RedirectResponse
    {
        $program->update($this->validated($request));

        return back()->with('status', 'Program item updated.');
    }

    public function destroy(ProgramItem $program): RedirectResponse
    {
        $program->delete();

        return back()->with('status', 'Program item removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'time_label' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);
    }
}
