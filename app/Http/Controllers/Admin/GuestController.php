<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGuest($request);

        Guest::query()->create($validated);

        return back()->with('status', 'Guest added.');
    }

    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $guest->update($this->validateGuest($request, $guest));

        return back()->with('status', 'Guest updated.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        $guest->delete();

        return back()->with('status', 'Guest removed.');
    }

    public function export(): StreamedResponse
    {
        $filename = 'guest-list-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function (): void {
            $stream = fopen('php://output', 'wb');
            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, ['Full name', 'Cellphone number', 'Email', 'Attendance', 'Notes', 'Added at']);

            Guest::query()->orderBy('full_name')->each(function (Guest $guest) use ($stream): void {
                fputcsv($stream, [
                    $guest->full_name,
                    $guest->cellphone_number,
                    $guest->email,
                    ucfirst($guest->attendance),
                    $guest->notes,
                    $guest->created_at?->toIso8601String(),
                ]);
            });

            fclose($stream);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array<string, mixed> */
    private function validateGuest(Request $request, ?Guest $guest = null): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'cellphone_number' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+().\-\s]{7,30}$/'],
            'email' => ['nullable', 'email:rfc', 'max:190', Rule::unique('guests', 'email')->ignore($guest?->id)],
            'attendance' => ['required', Rule::in(['pending', 'attending', 'declined'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'cellphone_number.regex' => 'Please enter a valid cellphone number.',
        ]);
    }
}
