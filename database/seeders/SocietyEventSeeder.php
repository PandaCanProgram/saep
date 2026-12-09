<?php

namespace Database\Seeders;

use App\Models\SocietyEvent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SocietyEventSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $events = [
            ['title' => 'Aerospace perspectives: a community forum', 'format' => 'Forum', 'location' => 'Sample venue · Metro Manila', 'days' => 14, 'summary' => 'A preview of how society forums and community conversations will appear on the website.'],
            ['title' => 'Engineering conversations: learning together', 'format' => 'Webinar', 'location' => 'Online · Example schedule', 'days' => 21, 'summary' => 'An illustrative event page for technical learning, knowledge sharing, and professional connection.'],
            ['title' => 'A look back: conversations in aerospace', 'format' => 'Community event', 'location' => 'Sample venue · Metro Manila', 'days' => -14, 'summary' => 'An example of how completed events can be kept in the society event archive.'],
        ];

        foreach ($events as $event) {
            $startsAt = now()->addDays($event['days'])->startOfDay()->addHours(2);
            SocietyEvent::firstOrCreate(['slug' => Str::slug($event['title'])], [
                'title' => $event['title'],
                'summary' => $event['summary'],
                'description' => "This is a sample event to demonstrate the SAEP website layout. The schedule, location, and activity are illustrative. It is not an announced or scheduled society event.\n\nPublished events can include an overview, a full schedule, venue information, and attendance instructions. Confirmed details should be supplied by the society before an event is announced.\n\nFor actual society events and membership questions, please contact the SAEP Secretariat.",
                'format' => $event['format'],
                'location' => $event['location'],
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addHours(2),
                'published_at' => now()->subDay(),
                'is_demo' => true,
            ]);
        }
    }
}
