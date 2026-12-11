<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('celebrant_name');
            $table->unsignedSmallInteger('age')->nullable();
            $table->string('headline');
            $table->text('description')->nullable();
            $table->dateTime('event_at');
            $table->string('timezone')->default('Asia/Manila');
            $table->string('venue_name');
            $table->text('venue_address');
            $table->text('maps_url')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('program_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('time_label');
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        $eventId = DB::table('events')->insertGetId([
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
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('program_items')->insert([
            ['event_id' => $eventId, 'time_label' => '5:00 PM', 'title' => 'Guests Arrival & Pre-Program', 'description' => 'Online registration', 'sort_order' => 10, 'created_at' => $now, 'updated_at' => $now],
            ['event_id' => $eventId, 'time_label' => '7:15 PM', 'title' => 'The grand entrance', 'description' => 'Find your table and get ready for the celebrant reveal.', 'sort_order' => 20, 'created_at' => $now, 'updated_at' => $now],
            ['event_id' => $eventId, 'time_label' => '7:30 PM', 'title' => 'Dinner in chapters', 'description' => 'A three-course menu, stories, and a toast to every era.', 'sort_order' => 30, 'created_at' => $now, 'updated_at' => $now],
            ['event_id' => $eventId, 'time_label' => '9:00 PM', 'title' => 'The floor is yours', 'description' => 'Dance set, cake, and a room full of icons.', 'sort_order' => 40, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('program_items');
        Schema::dropIfExists('events');
    }
};
