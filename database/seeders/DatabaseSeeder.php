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
            'title' => 'Birthday Party',
            'celebrant_name' => 'Aldie Campayan',
            'age' => 50,
            'headline' => 'Own the night',
            'description' => 'Step into a cinematic celebration of reinvention, fearless style, and the people who make every era worth remembering.',
            'event_at' => '2026-12-07 18:30:00',
            'timezone' => 'Asia/Manila',
            'venue_name' => 'The Grand Ballroom',
            'venue_address' => 'The Tropics at MacArthur Park Resort and Convention Center',
            'maps_url' => 'https://maps.app.goo.gl/p2hyRhf9moQoKSjg9',
            'is_published' => true,
        ]);

        foreach ([
            ['time_label' => '5:00 PM', 'title' => 'Guests Arrival & Pre-Program', 'description' => 'Online registration', 'sort_order' => 10],
            ['time_label' => '7:15 PM', 'title' => 'The grand entrance', 'description' => 'Find your table and get ready for the celebrant reveal.', 'sort_order' => 20],
            ['time_label' => '7:30 PM', 'title' => 'Dinner in chapters', 'description' => 'A three-course menu, stories, and a toast to every era.', 'sort_order' => 30],
            ['time_label' => '9:00 PM', 'title' => 'The floor is yours', 'description' => 'Dance set, cake, and a room full of icons.', 'sort_order' => 40],
        ] as $item) {
            $event->programItems()->updateOrCreate(['sort_order' => $item['sort_order']], $item);
        }
    }
}
