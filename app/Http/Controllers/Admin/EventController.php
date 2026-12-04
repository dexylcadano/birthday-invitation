<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class EventController extends Controller
{
    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'celebrant_name' => ['required', 'string', 'max:100'],
            'age' => ['nullable', 'integer', 'min:1', 'max:150'],
            'eyebrow' => ['required', 'string', 'max:150'],
            'headline' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:3000'],
            'event_at' => ['required', 'date'],
            'timezone' => ['required', 'timezone'],
            'rsvp_deadline' => ['nullable', 'date', 'before_or_equal:event_at'],
            'venue_name' => ['required', 'string', 'max:150'],
            'venue_address' => ['required', 'string', 'max:500'],
            'maps_url' => ['nullable', 'url', 'max:2000'],
            'dress_code_title' => ['required', 'string', 'max:150'],
            'dress_code_body' => ['nullable', 'string', 'max:2000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,avif', 'max:8192'],
            'hero_image_alt' => ['nullable', 'string', 'max:180'],
            'portrait_x' => ['required', 'integer', 'between:0,100'],
            'portrait_y' => ['required', 'integer', 'between:0,100'],
            'portrait_scale' => ['required', 'numeric', 'between:1,1.5'],
            'accent_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'invitation_subject' => ['required', 'string', 'max:180'],
            'invitation_message' => ['nullable', 'string', 'max:4000'],
        ]);

        unset($validated['hero_image']);

        $oldImage = $event->hero_image;
        $newImage = null;

        if ($request->hasFile('hero_image')) {
            $newImage = $this->storePortrait($request->file('hero_image'));
            $validated['hero_image'] = $newImage;
        }

        $validated['is_published'] = $request->boolean('is_published');

        try {
            $event->update($validated);
        } catch (Throwable $exception) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return back()->with('status', 'Invitation details updated.');
    }

    private function storePortrait(UploadedFile $upload): string
    {
        // UploadedFile::store() resolves the temporary file through realpath().
        // Some Windows/PHP upload combinations return false there even though
        // the original temporary pathname is readable, so stream it directly.
        $temporaryPath = $upload->getPathname();

        if ($temporaryPath === '' || ! is_file($temporaryPath) || ! is_readable($temporaryPath)) {
            throw ValidationException::withMessages([
                'hero_image' => 'The uploaded image could not be read. Please select the file again and retry.',
            ]);
        }

        $extension = strtolower($upload->guessExtension() ?: $upload->extension() ?: 'jpg');
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;
        $storedPath = 'celebrants/'.Str::orderedUuid().'.'.$extension;
        $stream = fopen($temporaryPath, 'rb');

        if ($stream === false) {
            throw ValidationException::withMessages([
                'hero_image' => 'The uploaded image could not be opened. Please select the file again and retry.',
            ]);
        }

        try {
            $stored = Storage::disk('public')->put($storedPath, $stream);
        } catch (Throwable $exception) {
            report($exception);
            $stored = false;
        } finally {
            fclose($stream);
        }

        if (! $stored) {
            throw ValidationException::withMessages([
                'hero_image' => 'The image could not be saved. Please retry or contact the administrator.',
            ]);
        }

        return $storedPath;
    }
}
