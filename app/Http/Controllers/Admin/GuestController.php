<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Support\PhilippineMobileNumber;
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

        return redirect()->to(route('admin.dashboard', absolute: false).'#guest-manager')
            ->with('status', 'Guest removed.');
    }

    public function export(): StreamedResponse
    {
        $filename = 'guest-list-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function (): void {
            $stream = fopen('php://output', 'wb');
            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, ['Full name', 'Cellphone number', 'Attendance', 'Confirm At'], escape: '', eol: "\r\n");

            Guest::query()
                ->select(['full_name', 'cellphone_number', 'attendance', 'created_at'])
                ->orderBy('full_name')
                ->orderBy('id')
                ->each(function (Guest $guest) use ($stream): void {
                    fputcsv($stream, [
                        $this->spreadsheetText($guest->full_name),
                        $this->spreadsheetText(PhilippineMobileNumber::formatNational($guest->cellphone_number)),
                        ucfirst($guest->attendance),
                        $guest->created_at?->format('Y-m-d h:i:s A'),
                    ], escape: '', eol: "\r\n");
                });

            fclose($stream);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function spreadsheetText(string $value): string
    {
        // Treat formula-like entries and unformatted leading-zero numbers as text.
        return preg_match('/\A(?:[\t\r\n]|[\x00-\x20]*[=+\-@]|0[0-9]+\z)/', $value)
            ? "'".$value
            : $value;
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
