<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Database\Seeders\InvitationContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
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

    public function test_initial_deployment_imports_invitation_content_and_program(): void
    {
        File::partialMock()->shouldReceive('get')
            ->with(base_path('.deploy/invitation-content.json'))
            ->once()
            ->andReturn(json_encode([
                'event' => ['celebrant_name' => 'Deployment Celebrant'],
                'program_items' => [
                    [
                        'time_label' => '6:00 PM',
                        'title' => 'Welcome',
                        'description' => "Doors open\nGuests take their seats",
                        'sort_order' => 10,
                    ],
                ],
            ], JSON_THROW_ON_ERROR));

        $this->seed(InvitationContentSeeder::class);

        $event = Event::query()->firstOrFail();
        $this->assertSame('Deployment Celebrant', $event->celebrant_name);
        $this->assertSame(['Welcome'], $event->programItems()->pluck('title')->all());
        $this->assertSame("Doors open\nGuests take their seats", $event->programItems()->firstOrFail()->description);
        $this->assertDatabaseCount('guests', 0);
    }

    public function test_public_invitation_uses_database_event_content_and_requested_rsvp_form(): void
    {
        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee('Aldie Campayan')
            ->assertSee('DECEMBER 07, 2026')
            ->assertSee('The Grand Ballroom')
            ->assertSee('Guests Arrival & Pre-Program')
            ->assertSee('id="rsvp-form"', false)
            ->assertSee('name="full_name"', false)
            ->assertSee('name="cellphone_number"', false)
            ->assertSee('aria-describedby="rsvp-cellphone-hint"', false)
            ->assertSee('pattern="', false)
            ->assertSee('class="rsvp-attendance-options"', false)
            ->assertSee('name="attendance"', false)
            ->assertSee('value="attending"', false)
            ->assertSee('value="declined"', false)
            ->assertDontSee('name="email"', false)
            ->assertDontSee('name="invite_token"', false)
            ->assertDontSee('storage/', false);
    }

    public function test_database_celebrant_name_is_rendered_on_the_invitation(): void
    {
        Event::query()->firstOrFail()->update([
            'celebrant_name' => 'Updated Celebrant',
        ]);

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee('Updated Celebrant')
            ->assertDontSee('Aldie Campayan');
    }

    public function test_public_rsvp_adds_an_attending_guest_without_email(): void
    {
        $payload = [
            'full_name' => 'RSVP Guest',
            'cellphone_number' => '+63 917 555 1234',
            'attendance' => 'attending',
        ];

        $this->post(route('rsvp.store'), $payload)
            ->assertRedirect(route('invitation').'#rsvp')
            ->assertSessionHas('rsvp_success')
            ->assertSessionHas('rsvp_attendance', 'attending');

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee('id="rsvp-confirmation"', false)
            ->assertSee('We look forward to seeing you at the celebration.');

        $this->assertDatabaseHas('guests', [
            'full_name' => 'RSVP Guest',
            'cellphone_number' => '+63 917 555 1234',
            'email' => null,
            'attendance' => 'attending',
        ]);

        $this->post(route('rsvp.store'), array_merge($payload, ['attendance' => 'declined']))
            ->assertRedirect(route('invitation').'#rsvp')
            ->assertSessionHas('rsvp_attendance', 'declined');

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee('We appreciate you letting us know. You will be missed!');
        $this->assertSame(1, Guest::query()->where([
            'full_name' => $payload['full_name'],
            'cellphone_number' => $payload['cellphone_number'],
        ])->count());
        $this->assertDatabaseHas('guests', [
            'full_name' => 'RSVP Guest',
            'attendance' => 'declined',
        ]);
    }

    public function test_public_rsvp_requires_name_contact_number_and_attendance(): void
    {
        $this->from(route('invitation'))->post(route('rsvp.store'), [
            'full_name' => '',
            'cellphone_number' => '123',
        ])->assertRedirect(route('invitation'))
            ->assertSessionHasErrors(['full_name', 'cellphone_number', 'attendance']);

        $this->assertSame(0, Guest::query()->count());
    }

    public function test_public_rsvp_accepts_philippine_mobile_formats_and_rejects_invalid_numbers(): void
    {
        $payload = ['full_name' => 'Mobile Format Guest', 'attendance' => 'attending'];

        foreach (['09171234567', '+63 917 123 4567', '0895-123-4567', '+638131234567'] as $number) {
            $this->post(route('rsvp.store'), [...$payload, 'cellphone_number' => $number])
                ->assertRedirect(route('invitation').'#rsvp')
                ->assertSessionHas('rsvp_success');
        }

        foreach (['0917123456', '+63 09171234567', '02 8123 4567', '+1 415 555 2671'] as $number) {
            $this->from(route('invitation'))
                ->post(route('rsvp.store'), [...$payload, 'cellphone_number' => $number])
                ->assertRedirect(route('invitation'))
                ->assertSessionHasErrors('cellphone_number');
        }

        $this->assertDatabaseCount('guests', 4);
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_dashboard_contains_invitation_program_and_guest_list(): void
    {
        $user = User::factory()->create();
        $guest = Guest::query()->create([
            'full_name' => 'Madonna Louise',
            'cellphone_number' => '+63 917 123 4567',
            'email' => 'madonna@example.com',
            'attendance' => 'attending',
            'notes' => 'VIP table',
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Event settings')
            ->assertSee('Invitation title')
            ->assertSee('Celebrant name')
            ->assertSee('href="#program-manager"', false)
            ->assertSee('Program Flow')
            ->assertSee('Guests Arrival & Pre-Program')
            ->assertSee('Sub-flow bullets')
            ->assertSee('Guest List')
            ->assertSee('Download for Excel')
            ->assertSee('Madonna Louise')
            ->assertDontSee('>Save</button>', false)
            ->assertDontSee('guest-update-')
            ->assertDontSee('name="email"', false)
            ->assertDontSee('name="notes"', false)
            ->assertDontSee('madonna@example.com')
            ->assertDontSee('VIP table')
            ->assertSee(route('admin.guests.destroy', $guest, absolute: false))
            ->assertSee('Remove Madonna Louise from the guest list?')
            ->assertSee('>Remove</button>', false)
            ->assertDontSee('RSVP deadline')
            ->assertDontSee('Celebrant portrait')
            ->assertDontSee('Email subject')
            ->assertDontSee('Dress code')
            ->assertDontSee('RSVP manager')
            ->assertDontSee('Email reminder schedule')
            ->assertDontSee('Recent email activity');
    }

    public function test_administrator_can_update_fields_used_by_the_public_invitation(): void
    {
        $user = User::factory()->create();
        $event = Event::query()->firstOrFail();

        $this->actingAs($user)->put(route('admin.events.update', $event), [
            'title' => 'Updated Birthday Party',
            'celebrant_name' => 'Updated Celebrant',
            'age' => 51,
            'headline' => 'A new headline',
            'description' => 'Updated invitation description.',
            'event_at' => '2027-01-16T19:00',
            'timezone' => 'Asia/Manila',
            'venue_name' => 'Updated Ballroom',
            'venue_address' => 'Updated venue address',
            'maps_url' => 'https://maps.google.com/',
            'is_published' => '1',
        ])->assertRedirect(route('admin.dashboard').'#invitation-settings')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Updated Birthday Party',
            'celebrant_name' => 'Updated Celebrant',
            'venue_name' => 'Updated Ballroom',
            'is_published' => true,
        ]);

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee('Updated Celebrant')
            ->assertSee('Updated Birthday Party')
            ->assertSee('Updated Ballroom');
    }

    public function test_administrator_can_manage_the_program_shown_on_the_invitation(): void
    {
        $event = Event::query()->firstOrFail();
        $payload = [
            'time_label' => '6:45 PM',
            'title' => 'Welcome toast',
            'description' => "Welcome friends & family.\r\n  \r\nRaise a glass to the celebrant.",
            'sort_order' => 15,
        ];
        $settingsUrl = route('admin.dashboard').'#program-manager';
        $storeUrl = route('admin.program.store', $event);

        $this->post($storeUrl, $payload)->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create());

        $this->post($storeUrl, [...$payload, 'sort_order' => -1])
            ->assertRedirect($settingsUrl)
            ->assertSessionHasErrors(['sort_order'], errorBag: 'program-create');

        $this->post($storeUrl, $payload)->assertRedirect($settingsUrl);
        $item = $event->programItems()->where('title', $payload['title'])->firstOrFail();

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSeeInOrder(['Guests Arrival & Pre-Program', 'Welcome toast', 'The grand entrance'])
            ->assertSee('6:45 PM')
            ->assertSeeInOrder([
                '<li>Welcome friends &amp; family.</li>',
                '<li>Raise a glass to the celebrant.</li>',
            ], false)
            ->assertSee('<li>Online registration</li>', false)
            ->assertDontSee('<li></li>', false);

        $this->put(route('admin.program.update', $item), [
            ...$payload,
            'title' => 'Opening toast',
            'description' => "Invite everyone to stand.\nLead the toast.",
            'sort_order' => 5,
        ])->assertRedirect($settingsUrl);

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSeeInOrder(['Opening toast', 'Guests Arrival & Pre-Program'])
            ->assertSeeInOrder(['<li>Invite everyone to stand.</li>', '<li>Lead the toast.</li>'], false)
            ->assertDontSee('Welcome toast');

        $this->delete(route('admin.program.destroy', $item))->assertRedirect($settingsUrl);
        $this->get(route('invitation'))->assertOk()->assertDontSee('Opening toast');
    }

    public function test_administrator_can_add_update_and_remove_a_guest(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('admin.guests.store'), [
            'full_name' => 'Guest One',
            'cellphone_number' => '+63 912 345 6789',
            'email' => 'GUEST@example.com',
            'attendance' => 'pending',
            'notes' => 'Window seat',
        ])->assertRedirect();

        $guest = Guest::query()->where('email', 'guest@example.com')->firstOrFail();
        $this->assertSame('pending', $guest->attendance);

        $this->actingAs($user)->put(route('admin.guests.update', $guest), [
            'full_name' => 'Guest One Updated',
            'cellphone_number' => '09123456789',
            'attendance' => 'attending',
        ])->assertRedirect();

        $this->assertDatabaseHas('guests', [
            'id' => $guest->id,
            'full_name' => 'Guest One Updated',
            'cellphone_number' => '09123456789',
            'email' => 'guest@example.com',
            'attendance' => 'attending',
            'notes' => 'Window seat',
        ]);

        $this->actingAs($user)
            ->delete(route('admin.guests.destroy', $guest))
            ->assertRedirect(route('admin.dashboard').'#guest-manager')
            ->assertSessionHas('status', 'Guest removed.');

        $this->assertDatabaseMissing('guests', ['id' => $guest->id]);
    }

    public function test_guest_email_must_be_unique(): void
    {
        $user = User::factory()->create();
        Guest::query()->create([
            'full_name' => 'Existing Guest',
            'email' => 'existing@example.com',
            'attendance' => 'pending',
        ]);

        $this->actingAs($user)->post(route('admin.guests.store'), [
            'full_name' => 'Duplicate Guest',
            'email' => 'EXISTING@example.com',
            'attendance' => 'pending',
        ])->assertSessionHasErrors('email');

        $this->assertSame(1, Guest::query()->count());
    }

    public function test_administrator_can_download_an_excel_compatible_guest_list(): void
    {
        $user = User::factory()->create();
        $guest = Guest::query()->create([
            'full_name' => 'Export Guest',
            'cellphone_number' => '+63 998 765 4321',
            'email' => 'export@example.com',
            'attendance' => 'declined',
            'notes' => 'Sent regrets',
            'created_at' => '2026-12-11 18:30:45',
        ]);

        foreach ([
            '=1+1' => '+14155552671',
            'Blank Guest' => null,
            'Legacy Guest' => '0456546456',
            'Local Guest' => '0895-123-4567',
        ] as $name => $number) {
            Guest::query()->create([
                'full_name' => $name,
                'cellphone_number' => $number,
                'attendance' => 'pending',
                'created_at' => '2026-12-11 08:05:09',
            ]);
        }

        $response = $this->actingAs($user)->get(route('admin.guests.export'));

        $response->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('attachment; filename=guest-list-', $response->headers->get('content-disposition'));

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringNotContainsString('export@example.com', $csv);
        $this->assertStringNotContainsString('Sent regrets', $csv);

        $lines = explode("\r\n", rtrim(substr($csv, 3), "\r\n"));
        $this->assertSame(
            ['Full name', 'Cellphone number', 'Attendance', 'Confirm At'],
            str_getcsv(array_shift($lines), escape: ''),
        );
        $rows = array_map(fn (string $line): array => str_getcsv($line, escape: ''), $lines);
        $this->assertSame([
            ["'=1+1", "'+14155552671", 'Pending'],
            ['Blank Guest', '', 'Pending'],
            ['Export Guest', '0998 765 4321', 'Declined'],
            ['Legacy Guest', "'0456546456", 'Pending'],
            ['Local Guest', '0895 123 4567', 'Pending'],
        ], array_map(fn (array $row): array => array_slice($row, 0, 3), $rows));
        $confirmedAt = array_column($rows, 3, 0);
        $this->assertSame('2026-12-11 06:30:45 PM', $confirmedAt['Export Guest']);
        $this->assertSame('2026-12-11 08:05:09 AM', $confirmedAt['Blank Guest']);

        $this->assertSame('+63 998 765 4321', $guest->refresh()->cellphone_number);
    }

    public function test_database_retains_guest_list_and_invitation_content_tables_only(): void
    {
        $this->assertEqualsCanonicalizing([
            'id',
            'full_name',
            'cellphone_number',
            'email',
            'attendance',
            'notes',
            'created_at',
            'updated_at',
        ], Schema::getColumnListing('guests'));

        $this->assertEqualsCanonicalizing([
            'id',
            'title',
            'celebrant_name',
            'age',
            'headline',
            'description',
            'event_at',
            'timezone',
            'venue_name',
            'venue_address',
            'maps_url',
            'is_published',
            'created_at',
            'updated_at',
        ], Schema::getColumnListing('events'));

        $this->assertTrue(Schema::hasTable('program_items'));

        foreach ([
            'rsvp_questions',
            'rsvps',
            'rsvp_answers',
            'reminder_rules',
            'email_logs',
        ] as $table) {
            $this->assertFalse(Schema::hasTable($table), "The retired {$table} table still exists.");
        }
    }

    public function test_retired_invitation_and_email_routes_are_not_registered(): void
    {
        foreach ([
            'unsubscribe',
            'admin.guests.send',
            'admin.guests.send-pending',
            'admin.rsvps.export',
            'admin.rsvps.update',
            'admin.rsvps.destroy',
            'admin.reminders.store',
            'admin.reminders.update',
            'admin.reminders.destroy',
        ] as $name) {
            $this->assertFalse(Route::has($name), "The retired {$name} route is still registered.");
        }
    }
}
