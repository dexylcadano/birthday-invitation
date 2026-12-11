<?php

namespace Tests\Feature;

use App\Mail\ReminderMail;
use App\Mail\PartyInvitationMail;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Guest;
use App\Models\ReminderRule;
use App\Models\Rsvp;
use App\Models\RsvpQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase { refreshDatabase as private refreshDatabaseAfterIsolationCheck; }

    public function refreshDatabase(): void
    {
        $expected = 'madonna_birthday_invitation_test';
        if (! app()->environment('testing')
            || DB::connection()->getDatabaseName() !== $expected
            || DB::selectOne('SELECT DATABASE() AS current_database')->current_database !== $expected) {
            throw new \RuntimeException('Refusing to refresh a database outside the dedicated test database.');
        }

        $this->refreshDatabaseAfterIsolationCheck();
    }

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
            ->assertSee('name="cellphone_number"', false)
            ->assertSee('value="attending"', false)
            ->assertSee('value="declined"', false)
            ->assertDontSee('name="email_consent"', false)
            ->assertDontSee('value="maybe"', false)
            ->assertDontSee('name="guest_count"', false)
            ->assertDontSee('name="message"', false)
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

    public function test_attending_rsvp_opens_confirmation_without_calendar_button(): void
    {
        $this->createEvent();

        $this->withSession(['_token' => 'test-token'])->followingRedirects()->post(route('rsvp.store'), [
            '_token' => 'test-token',
            'full_name' => 'Jamie Rivera',
            'cellphone_number' => '+63 912 345 6789',
            'email' => 'jamie@example.com',
            'attendance' => 'attending',
        ])->assertOk()
            ->assertSee('id="rsvp-confirmation"', false)
            ->assertSee('We look forward to seeing you at the celebration.')
            ->assertDontSee('Add to Google Calendar')
            ->assertDontSee('calendar.google.com')
            ->assertDontSee('jamie%40example.com');

        $this->assertDatabaseHas('rsvps', ['email' => 'jamie@example.com', 'attendance' => 'attending']);
    }

    public function test_declining_rsvp_has_a_distinct_confirmation_without_calendar_button(): void
    {
        $this->createEvent();

        $this->withSession(['_token' => 'test-token'])->followingRedirects()->post(route('rsvp.store'), [
            '_token' => 'test-token',
            'full_name' => 'Jamie Rivera',
            'cellphone_number' => '+63 912 345 6789',
            'email' => 'jamie@example.com',
            'attendance' => 'declined',
        ])->assertOk()
            ->assertSee('id="rsvp-confirmation"', false)
            ->assertSee('We appreciate you letting us know. You will be missed!')
            ->assertDontSee('Add to Google Calendar');

        $this->assertDatabaseHas('rsvps', ['email' => 'jamie@example.com', 'attendance' => 'declined']);
    }

    public function test_validation_error_does_not_show_confirmation_dialog(): void
    {
        $this->createEvent();

        $this->withSession(['_token' => 'test-token'])->followingRedirects()->post(route('rsvp.store'), [
            '_token' => 'test-token',
            'full_name' => 'Jamie Rivera',
            'cellphone_number' => '+63 912 345 6789',
            'email' => 'not-an-email',
            'attendance' => 'attending',
        ])->assertOk()
            ->assertDontSee('id="rsvp-confirmation"', false)
            ->assertSee('Please check your response.');

        $this->assertDatabaseCount('rsvps', 0);
    }

    public function test_email_sender_name_uses_the_configured_celebrant(): void
    {
        $event = $this->createEvent();
        $guest = Guest::query()->create([
            'event_id' => $event->id,
            'full_name' => 'Invited Guest',
            'email' => 'invited@example.com',
        ]);
        $emailLog = new EmailLog;
        $reminderRule = new ReminderRule(['subject' => 'The countdown continues']);

        $mailables = [
            new PartyInvitationMail($guest, $emailLog),
            new ReminderMail($guest, $reminderRule, $emailLog, 5),
        ];

        foreach ($mailables as $mailable) {
            $sender = $mailable->envelope()->from;

            $this->assertSame((string) config('mail.from.address'), $sender->address);
            $this->assertSame("Alexandra's Birthday", $sender->name);
        }
    }

    public function test_party_invitation_email_matches_the_invitation_design(): void
    {
        $event = $this->createEvent();
        $event->update([
            'invitation_message' => 'Join us for dinner, dancing, and a night to remember.',
        ]);
        $guest = Guest::query()->create([
            'event_id' => $event->id,
            'full_name' => 'Invited Guest',
            'email' => 'invited@example.com',
        ]);

        $html = (new PartyInvitationMail($guest, new EmailLog))->render();
        $text = preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html)));

        $this->assertStringContainsString('A private invitation', $text);
        $this->assertStringContainsString('A little mystery. A lot of glamour.', $text);
        $this->assertStringContainsString("Alexandra's", $text);
        $this->assertStringContainsString('40th Birthday Celebration', $text);
        $this->assertStringContainsString('Hello Invited Guest,', $text);
        $this->assertStringContainsString('Join us for dinner, dancing, and a night to remember.', $text);
        $this->assertStringNotContainsString('Dress to impress', $text);
        $this->assertStringContainsString('Open your invitation', $text);
        $this->assertStringContainsString('See you under the disco ball.', $text);
        $this->assertStringContainsString('background:#29050e', $html);
        $this->assertStringContainsString(route('invitation', ['invite' => $guest->token]), $html);
    }

    public function test_public_invitation_renders_and_accepts_the_simplified_rsvp(): void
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
            ->assertSee('name="cellphone_number"', false)
            ->assertDontSee('Choose your look')
            ->assertDontSee('DRESS TO IMPRESS');

        $this->post(route('rsvp.store'), [
            'full_name' => 'Jamie Rivera',
            'cellphone_number' => '+63 912 345 6789',
            'email' => 'jamie@example.com',
            'attendance' => 'attending',
        ])->assertRedirect();

        $this->assertDatabaseHas('guests', ['email' => 'jamie@example.com']);
        $this->assertDatabaseHas('rsvps', [
            'email' => 'jamie@example.com',
            'cellphone_number' => '+63 912 345 6789',
            'attendance' => 'attending',
        ]);
        $this->assertDatabaseMissing('rsvp_answers', ['rsvp_question_id' => $question->id]);
    }

    public function test_rsvps_table_retains_only_the_required_response_fields(): void
    {
        $columns = Schema::getColumnListing('rsvps');

        foreach (['id', 'event_id', 'guest_id', 'full_name', 'cellphone_number', 'email', 'attendance', 'created_at', 'updated_at'] as $column) {
            $this->assertContains($column, $columns);
        }

        foreach (['guest_count', 'message', 'email_consent', 'submission_fingerprint'] as $column) {
            $this->assertNotContains($column, $columns);
        }
    }

    public function test_administrator_must_sign_in_to_reach_the_studio(): void
    {
        $this->createEvent();
        $user = User::factory()->create();

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->actingAs($user)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Invitation studio')
            ->assertDontSee('name="eyebrow"', false)
            ->assertSee('name="invitation_subject"', false)
            ->assertSee('name="invitation_message"', false)
            ->assertDontSee('name="dress_code_title"', false)
            ->assertDontSee('name="dress_code_body"', false)
            ->assertDontSee('Custom questions')
            ->assertDontSee('href="#question-manager"', false)
            ->assertDontSee('>Maybe<', false);

        $this->assertFalse(Route::has('admin.questions.store'));
        $this->assertFalse(Route::has('admin.questions.update'));
        $this->assertFalse(Route::has('admin.questions.destroy'));
    }

    public function test_events_table_does_not_retain_removed_content_settings(): void
    {
        $this->assertFalse(Schema::hasColumn('events', 'eyebrow'));
        $this->assertFalse(Schema::hasColumn('events', 'dress_code_title'));
        $this->assertFalse(Schema::hasColumn('events', 'dress_code_body'));
        $this->assertTrue(Schema::hasColumns('events', ['invitation_subject', 'invitation_message']));
    }

    public function test_administrator_can_remove_an_rsvp_response(): void
    {
        $event = $this->createEvent();
        $rsvp = Rsvp::query()->create([
            'event_id' => $event->id,
            'full_name' => 'Jamie Rivera',
            'cellphone_number' => '+63 912 345 6789',
            'email' => 'jamie@example.com',
            'attendance' => 'attending',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Remove response');

        $this->actingAs($user)
            ->delete(route('admin.rsvps.destroy', $rsvp))
            ->assertRedirect();

        $this->assertDatabaseMissing('rsvps', ['id' => $rsvp->id]);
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

        Mail::assertSent(ReminderMail::class, function (ReminderMail $mail): bool {
            $html = $mail->render();
            $text = preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html)));

            return str_contains($text, 'A little mystery. A lot of glamour.')
                && str_contains($text, '5 DAYS UNTIL THE NIGHT')
                && str_contains($text, 'Hello Taylor Santos, only 5 days remain.')
                && str_contains($text, 'Review details & RSVP')
                && str_contains($text, 'See you under the disco ball.')
                && ! str_contains($text, 'Dress to impress');
        });
        Mail::assertSent(ReminderMail::class, 1);
        $this->assertSame(1, EmailLog::query()->where('guest_id', $guest->id)->count());
        $this->assertDatabaseHas('email_logs', ['recipient' => 'taylor@example.com', 'status' => 'sent']);

        Carbon::setTestNow();
    }

    public function test_reminders_only_run_during_the_configured_hour(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2027-02-09 09:15:00', 'Asia/Manila'));

        $event = $this->createEvent('2027-02-14 18:30:00');
        Guest::query()->create([
            'event_id' => $event->id,
            'full_name' => 'Morgan Reyes',
            'email' => 'morgan@example.com',
        ]);
        $rule = ReminderRule::query()->create([
            'event_id' => $event->id,
            'name' => 'Five days at ten',
            'kind' => 'days_before',
            'days_before' => 5,
            'send_at' => '10:00',
            'subject' => 'Five days to go',
            'body' => 'Hello {name}, only {days} days remain.',
            'is_active' => true,
        ]);

        $this->artisan('reminders:send')
            ->expectsOutput('Queued 0 reminder email(s).')
            ->assertSuccessful();
        Mail::assertNothingSent();

        $rule->update(['send_at' => '09:00']);

        $this->artisan('reminders:send')
            ->expectsOutput('Queued 1 reminder email(s).')
            ->assertSuccessful();
        Mail::assertSent(ReminderMail::class, 1);

        Carbon::setTestNow();
    }

    public function test_weekly_reminders_exclude_declined_and_unsubscribed_guests(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2027-02-08 09:00:00', 'Asia/Manila'));

        $event = $this->createEvent('2027-02-14 18:30:00');
        $eligible = Guest::query()->create([
            'event_id' => $event->id,
            'full_name' => 'Eligible Guest',
            'email' => 'eligible@example.com',
        ]);
        $declined = Guest::query()->create([
            'event_id' => $event->id,
            'full_name' => 'Declined Guest',
            'email' => 'declined@example.com',
        ]);
        $unsubscribed = Guest::query()->create([
            'event_id' => $event->id,
            'full_name' => 'Unsubscribed Guest',
            'email' => 'unsubscribed@example.com',
            'unsubscribed_at' => now(),
        ]);
        $declined->rsvp()->create([
            'event_id' => $event->id,
            'full_name' => $declined->full_name,
            'cellphone_number' => '+63 912 345 6789',
            'email' => $declined->email,
            'attendance' => 'declined',
        ]);
        ReminderRule::query()->create([
            'event_id' => $event->id,
            'name' => 'Monday countdown',
            'kind' => 'weekly',
            'weekday' => now()->dayOfWeek,
            'send_at' => '09:00',
            'subject' => 'Weekly countdown',
            'body' => 'Hello {name}, only {days} days remain.',
            'is_active' => true,
        ]);

        $this->artisan('reminders:send --force')
            ->expectsOutput('Queued 1 reminder email(s).')
            ->assertSuccessful();

        Mail::assertSent(ReminderMail::class, fn (ReminderMail $mail): bool => $mail->guest->is($eligible));
        Mail::assertSent(ReminderMail::class, 1);
        $this->assertDatabaseHas('email_logs', ['recipient' => $eligible->email, 'status' => 'sent']);
        $this->assertDatabaseMissing('email_logs', ['recipient' => $declined->email]);
        $this->assertDatabaseMissing('email_logs', ['recipient' => $unsubscribed->email]);

        Carbon::setTestNow();
    }

    public function test_administrator_can_create_and_update_a_reminder_rule(): void
    {
        $event = $this->createEvent();
        $user = User::factory()->create();
        $payload = [
            'name' => 'Five-day countdown',
            'kind' => 'days_before',
            'days_before' => 5,
            'weekday' => 0,
            'send_at' => '09:00',
            'subject' => 'Five days remaining',
            'body' => 'Hello {name}, the celebration is five days away.',
            'is_active' => '1',
        ];

        $this->actingAs($user)
            ->post(route('admin.reminders.store', $event), $payload)
            ->assertRedirect();

        $rule = ReminderRule::query()->where('event_id', $event->id)->firstOrFail();

        $this->actingAs($user)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('action="/admin/reminders/'.$rule->id.'"', false)
            ->assertSee('name="_token"', false);

        $payload['subject'] = 'Only five days to go';

        $this->actingAs($user)
            ->put(route('admin.reminders.update', $rule), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('reminder_rules', [
            'id' => $rule->id,
            'subject' => 'Only five days to go',
            'is_active' => true,
        ]);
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

    public function test_invalid_theme_colors_receive_safe_defaults(): void
    {
        $event = $this->createEvent();
        $event->update([
            'accent_color' => 'invalid',
            'secondary_color' => '#123',
        ]);

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee('--host-accent: #D9B66D', false)
            ->assertSee('--host-secondary: #DA4D82', false);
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

    public function test_rsvp_can_be_submitted_and_updated_by_cellphone_without_email(): void
    {
        $this->createEvent();
        $this->get(route('invitation'))->assertOk()->assertDontSee('name="email"', false);
        $data = ['full_name' => 'Jamie Rivera', 'cellphone_number' => '+63 912 345 6789', 'attendance' => 'attending'];
        $this->post(route('rsvp.store'), $data)->assertSessionHasNoErrors();
        $this->post(route('rsvp.store'), array_merge($data, ['attendance' => 'declined']))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('rsvps', 1);
        $this->assertDatabaseHas('rsvps', ['cellphone_number' => '+63 912 345 6789', 'attendance' => 'declined']);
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
            'headline' => $event->headline,
            'description' => $event->description,
            'event_at' => $event->event_at->format('Y-m-d\TH:i'),
            'timezone' => $event->timezone,
            'rsvp_deadline' => $event->rsvp_deadline?->format('Y-m-d\TH:i'),
            'venue_name' => $event->venue_name,
            'venue_address' => $event->venue_address,
            'maps_url' => $event->maps_url,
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
