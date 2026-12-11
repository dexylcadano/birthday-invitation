<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\ProgramItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProgramController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $event->programItems()->create($this->validatedItem($request, 'program-create'));

        return $this->programSettings()->with('status', 'Program entry added.');
    }

    public function update(Request $request, ProgramItem $item): RedirectResponse
    {
        $item->update($this->validatedItem($request, 'program-'.$item->id));

        return $this->programSettings()->with('status', 'Program entry updated.');
    }

    public function destroy(ProgramItem $item): RedirectResponse
    {
        $item->delete();

        return $this->programSettings()->with('status', 'Program entry removed.');
    }

    private function validatedItem(Request $request, string $errorBag): array
    {
        $validator = Validator::make($request->all(), [
            'time_label' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'between:0,65535'],
        ], [], [
            'time_label' => 'time',
            'sort_order' => 'display order',
        ]);

        try {
            return $validator->validateWithBag($errorBag);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo($this->programSettingsUrl());
        }
    }

    private function programSettings(): RedirectResponse
    {
        return redirect()->to($this->programSettingsUrl());
    }

    private function programSettingsUrl(): string
    {
        return route('admin.dashboard', absolute: false).'#program-manager';
    }
}
