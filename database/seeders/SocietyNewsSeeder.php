<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SocietyNewsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $updates = [
            ['title' => 'One society. A new place to stay connected.', 'category' => 'news', 'image' => 'images/above-the-clouds.jpg', 'excerpt' => 'A preview of the society news experience: important updates, shared stories, and a clearer connection to the community.'],
            ['title' => 'Membership information, now easier to find.', 'category' => 'announcements', 'image' => 'images/saep-board-2024-2025.png', 'excerpt' => 'The membership page brings the society application QR and a direct form link into one convenient place.'],
            ['title' => 'Sharing knowledge across the aerospace community.', 'category' => 'news', 'image' => 'images/propulsion.jpg', 'excerpt' => 'An example of how society updates can connect professional experiences, learning, and the people behind flight.'],
        ];

        foreach ($updates as $index => $update) {
            Article::firstOrCreate(['slug' => Str::slug($update['title'])], [
                ...$update,
                'content' => "This is sample editorial content for the SAEP public website preview. It demonstrates how society news and announcements will be presented, rather than announcing an official activity or policy.\n\n## Stay connected\n\nThe society website includes a journal, news and announcements, events, the board roster, a contact page, and the membership application QR. These pages give visitors a clear route to the information they need.\n\n## A useful place for updates\n\nBefore an official update is published, its details, dates, and contact information should be confirmed by the society. Clear information makes it easier for readers to understand what is happening and what they can do next.",
                'image_alt' => $update['category'] === 'announcements' ? 'SAEP board roster for the 2024–2025 term' : 'An aerospace engineering perspective',
                'author_name' => 'SAEP editorial preview',
                'published_at' => now()->subDays($index + 1),
                'is_demo' => true,
            ]);
        }
    }
}
