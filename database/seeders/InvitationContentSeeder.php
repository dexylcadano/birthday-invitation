<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class InvitationContentSeeder extends Seeder
{
    public const EVENT_FIELDS = [
        'title', 'celebrant_name', 'age', 'headline', 'description', 'event_at', 'timezone',
        'venue_name', 'venue_address', 'maps_url', 'is_published',
    ];

    public const PROGRAM_FIELDS = ['time_label', 'title', 'description', 'sort_order'];

    public function run(): void
    {
        if (Guest::query()->exists()) {
            throw new RuntimeException('Import invitation content before transferring guest records or collecting RSVPs.');
        }

        $snapshot = json_decode(
            File::get(base_path('.deploy/invitation-content.json')),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        if (! is_array($snapshot['event'] ?? null) || ! is_array($snapshot['program_items'] ?? null)) {
            throw new RuntimeException('The invitation snapshot must contain an event and a program list.');
        }

        DB::transaction(function () use ($snapshot): void {
            $event = Event::query()->orderBy('id')->firstOrFail();
            $event->update(Arr::only($snapshot['event'], self::EVENT_FIELDS));
            $event->programItems()->delete();
            $event->programItems()->createMany(array_map(
                fn (array $item): array => Arr::only($item, self::PROGRAM_FIELDS),
                $snapshot['program_items'],
            ));
        });
    }
}
