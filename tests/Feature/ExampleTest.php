<?php

namespace Tests\Feature;

use App\Mail\ReminderMail;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Guest;
use App\Models\ReminderRule;
use App\Models\RsvpQuestion;
use App\Models\User;
use App\Support\AccessibleColor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_imported_invitation_preserves_personalized_guest_fields(): void
    {
        $event = $this->createEvent();
        $guest = Guest::query()->create([
            'event_id' => $event->id,
            'full_name' => 'Invited Guest',
            'email' => 'invited@example.com',
        ]);

        $this->get(route('invitation', ['invite' => $guest->token]))
            ->assertOk()
            ->assertSee('id="open-envelope"', false)
            ->assertSee('data-target="'.$event->event_at->toIso8601String().'"', false)
            ->assertSee('value="'.$guest->token.'"', false)
            ->assertSee('value="Invited Guest"', false)
            ->assertSee('value="invited@example.com"', false)
            ->assertSee('name="email_consent"', false)
            ->assertSee('value="maybe"', false)
            ->assertDontSee('name="contact_number"', false)
            ->assertDontSee('data-preview=', false);
    }

    public function test_invitation_exposes_validation_feedback(): void
    {
        $event = $this->createEvent();

        $errors = new \Illuminate\Support\ViewErrorBag;
        $errors->put('default', new \Illuminate\Support\MessageBag([
            'attendance' => ['Please choose an attendance option.'],
        ]));
        $this->view('invitation', ['event' => $event, 'guest' => null, 'errors' => $errors])
            ->assertSee('data-rsvp-feedback="true"', false)
            ->assertSee('role="alert"', false)
            ->assertSee('Please choose an attendance option.');
    }

    public function test_invitation_success_uses_real_server_confirmation(): void
    {
        $this->createEvent();
        $this->withSession(['rsvp_success' => 'Your RSVP is in. The host has saved your response.'])
            ->get(route('invitation'))
            ->assertOk()
            ->assertSee('data-rsvp-feedback="true"', false)
            ->assertSee('Your RSVP is in. The host has saved your response.');
    }

    public function test_public_invitation_renders_and_accepts_a_dynamic_rsvp(): void
    {
        $event = $this->createEvent();
        $question = RsvpQuestion::query()->create([
            'event_id' => $event->id,
            'prompt' => 'Choose your look',
            'type' => 'radio',
            'options' => ['Editorial', 'Disco'],
            'is_required' => true,
            'is_active' => true,
            'sort_order' => 10,
        ]);

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee('ICON / AFTER DARK')
            ->assertSee('Choose your look');

        $this->post(route('rsvp.store'), [
            'full_name' => 'Jamie Rivera',
            'email' => 'jamie@example.com',
            'attendance' => 'attending',
            'guest_count' => 2,
            'message' => 'Cannot wait!',
            'email_consent' => '1',
            'questions' => [$question->id => 'Editorial'],
        ])->assertRedirect();

        $this->assertDatabaseHas('guests', ['email' => 'jamie@example.com']);
        $this->assertDatabaseHas('rsvps', [
            'email' => 'jamie@example.com',
            'attendance' => 'attending',
            'guest_count' => 2,
        ]);
        $this->assertDatabaseHas('rsvp_answers', ['rsvp_question_id' => $question->id]);
    }

    public function test_administrator_must_sign_in_to_reach_the_studio(): void
    {
        $this->createEvent();
        $user = User::factory()->create();

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->actingAs($user)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Invitation studio');
    }

    public function test_due_reminders_are_sent_once_and_logged(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2027-02-09 09:00:00', 'Asia/Manila'));

        $event = $this->createEvent('2027-02-14 18:30:00');
        $guest = Guest::query()->create([
            'event_id' => $event->id,
            'full_name' => 'Taylor Santos',
            'email' => 'taylor@example.com',
        ]);
        ReminderRule::query()->create([
            'event_id' => $event->id,
            'name' => 'Five days',
            'kind' => 'days_before',
            'days_before' => 5,
            'send_at' => '09:00',
            'subject' => 'Five days to go',
            'body' => 'Hello {name}, only {days} days remain.',
            'is_active' => true,
        ]);

        $this->artisan('reminders:send --force')->assertSuccessful();
        $this->artisan('reminders:send --force')->assertSuccessful();

        Mail::assertSent(ReminderMail::class, 1);
        $this->assertSame(1, EmailLog::query()->where('guest_id', $guest->id)->count());
        $this->assertDatabaseHas('email_logs', ['recipient' => 'taylor@example.com', 'status' => 'sent']);
    }

    public function test_event_update_without_a_new_portrait_preserves_the_existing_image(): void
    {
        Storage::fake('public');
        $event = $this->createEvent();
        $event->update(['hero_image' => 'celebrants/existing.jpg']);
        Storage::disk('public')->put('celebrants/existing.jpg', 'existing image');

        $this->actingAs(User::factory()->create())
            ->put(route('admin.events.update', $event), $this->eventPayload($event))
            ->assertRedirect();

        $this->assertSame('celebrants/existing.jpg', $event->fresh()->hero_image);
        Storage::disk('public')->assertExists('celebrants/existing.jpg');
    }

    public function test_dark_theme_colors_receive_accessible_foreground_fallbacks(): void
    {
        $event = $this->createEvent();
        $event->update([
            'accent_color' => '#000000',
            'secondary_color' => '#000000',
        ]);

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee('--accent-on-dark: #f4f0e8', false)
            ->assertSee('--hot-on-dark: #f4f0e8', false)
            ->assertSee('--hot-contrast: #f4f0e8', false);

        $this->assertGreaterThanOrEqual(
            4.5,
            AccessibleColor::contrastRatio(
                AccessibleColor::onBackground('#000000', '#08080a'),
                '#08080a',
            ),
        );
    }

    public function test_valid_portrait_upload_works_when_realpath_is_unavailable(): void
    {
        Storage::fake('public');
        $event = $this->createEvent();
        $event->update(['hero_image' => 'celebrants/old.jpg']);
        Storage::disk('public')->put('celebrants/old.jpg', 'old image');

        $sourceImage = UploadedFile::fake()->image('celebrant.jpg', 900, 1200)->size(500);
        $uploadWithUnavailableRealPath = new class($sourceImage->getPathname(), 'celebrant.jpg', 'image/jpeg', UPLOAD_ERR_OK, true) extends UploadedFile
        {
            public function getRealPath(): string|false
            {
                return false;
            }
        };

        $payload = $this->eventPayload($event);
        $payload['hero_image'] = $uploadWithUnavailableRealPath;

        $this->actingAs(User::factory()->create())
            ->put(route('admin.events.update', $event), $payload)
            ->assertRedirect();

        $storedPath = $event->fresh()->hero_image;
        $this->assertNotSame('celebrants/old.jpg', $storedPath);
        $this->assertStringStartsWith('celebrants/', $storedPath);
        Storage::disk('public')->assertExists($storedPath);
        Storage::disk('public')->assertMissing('celebrants/old.jpg');
    }

    private function createEvent(string $eventAt = '2027-02-14 18:30:00'): Event
    {
        return Event::query()->create([
            'title' => 'ICON / AFTER DARK',
            'celebrant_name' => 'Alexandra',
            'age' => 40,
            'description' => 'An iconic birthday night.',
            'event_at' => $eventAt,
            'timezone' => 'Asia/Manila',
            'rsvp_deadline' => '2027-02-12 23:59:00',
            'venue_name' => 'The Grand Ballroom',
            'venue_address' => 'Taguig, Metro Manila',
            'is_published' => true,
        ]);
    }

    private function eventPayload(Event $event): array
    {
        $event->refresh();

        return [
            'title' => $event->title,
            'celebrant_name' => $event->celebrant_name,
            'age' => $event->age,
            'eyebrow' => $event->eyebrow,
            'headline' => $event->headline,
            'description' => $event->description,
            'event_at' => $event->event_at->format('Y-m-d\TH:i'),
            'timezone' => $event->timezone,
            'rsvp_deadline' => $event->rsvp_deadline?->format('Y-m-d\TH:i'),
            'venue_name' => $event->venue_name,
            'venue_address' => $event->venue_address,
            'maps_url' => $event->maps_url,
            'dress_code_title' => $event->dress_code_title,
            'dress_code_body' => $event->dress_code_body,
            'hero_image_alt' => $event->hero_image_alt,
            'portrait_x' => $event->portrait_x,
            'portrait_y' => $event->portrait_y,
            'portrait_scale' => $event->portrait_scale,
            'accent_color' => $event->accent_color,
            'secondary_color' => $event->secondary_color,
            'invitation_subject' => $event->invitation_subject,
            'invitation_message' => $event->invitation_message,
            'is_published' => '1',
        ];
    }
}
