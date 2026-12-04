<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => env('ADMIN_EMAIL', 'admin@invitation.test'),
        ], [
            'name' => env('ADMIN_NAME', 'Invitation Administrator'),
            'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe123!')),
        ]);

        $event = Event::query()->updateOrCreate(['id' => 1], [
            'title' => 'ICON / AFTER DARK',
            'celebrant_name' => 'Alexandra',
            'age' => 40,
            'eyebrow' => 'One night. One icon. A new era.',
            'headline' => 'Own the night',
            'description' => 'Step into a cinematic celebration of reinvention, fearless style, and the people who make every era worth remembering.',
            'event_at' => '2027-02-14 18:30:00',
            'timezone' => 'Asia/Manila',
            'rsvp_deadline' => '2027-02-07 23:59:00',
            'venue_name' => 'The Grand Ballroom',
            'venue_address' => 'Bonifacio Global City, Taguig, Metro Manila',
            'maps_url' => 'https://maps.google.com/',
            'dress_code_title' => 'Pop icon after dark',
            'dress_code_body' => 'Black, ivory, silver, or electric pink. Think sharp tailoring, liquid metallics, lace, gloves, statement eyewear, and one unforgettable detail. No costume required—make the reference your own.',
            'hero_image_alt' => 'Portrait of the birthday celebrant',
            'portrait_x' => 50,
            'portrait_y' => 35,
            'portrait_scale' => 1.00,
            'accent_color' => '#f6c453',
            'secondary_color' => '#ef2f82',
            'invitation_subject' => "You're invited: ICON / AFTER DARK",
            'invitation_message' => 'You are part of the story. Join us for a night of dinner, dancing, and a little beautiful rebellion.',
            'is_published' => true,
        ]);

        foreach ([
            ['time_label' => '6:30 PM', 'title' => 'Doors & portraits', 'description' => 'Arrival cocktails and editorial-style guest portraits.', 'sort_order' => 10],
            ['time_label' => '7:15 PM', 'title' => 'The grand entrance', 'description' => 'Find your table and get ready for the celebrant reveal.', 'sort_order' => 20],
            ['time_label' => '7:30 PM', 'title' => 'Dinner in chapters', 'description' => 'A three-course menu, stories, and a toast to every era.', 'sort_order' => 30],
            ['time_label' => '9:00 PM', 'title' => 'The floor is yours', 'description' => 'Dance set, cake, and a room full of icons.', 'sort_order' => 40],
        ] as $item) {
            $event->programItems()->updateOrCreate(['sort_order' => $item['sort_order']], $item);
        }

        foreach ([
            ['prompt' => 'Any dietary requirements we should know about?', 'type' => 'textarea', 'options' => null, 'is_required' => false, 'sort_order' => 10],
            ['prompt' => 'Which era will inspire your look?', 'type' => 'radio', 'options' => ['Monochrome editorial', 'Electric pop', 'Disco metallic', 'My own era'], 'is_required' => true, 'sort_order' => 20],
            ['prompt' => 'What should the DJ put on the list?', 'type' => 'text', 'options' => null, 'is_required' => false, 'sort_order' => 30],
        ] as $question) {
            $event->questions()->updateOrCreate(['sort_order' => $question['sort_order']], $question + ['is_active' => true]);
        }

        foreach ([
            [
                'name' => 'Weekly countdown', 'kind' => 'weekly', 'weekday' => 1, 'days_before' => null, 'send_at' => '09:00',
                'subject' => 'The countdown continues',
                'body' => 'Our iconic night is getting closer. Review the details and update your RSVP anytime.',
            ],
            [
                'name' => 'Five days remaining', 'kind' => 'days_before', 'weekday' => null, 'days_before' => 5, 'send_at' => '09:00',
                'subject' => 'Only five days until ICON / AFTER DARK',
                'body' => 'Five days to go. Finalize your look, check the venue, and get ready to own the night.',
            ],
        ] as $rule) {
            $event->reminderRules()->updateOrCreate(['name' => $rule['name']], $rule + ['is_active' => true]);
        }
    }
}
