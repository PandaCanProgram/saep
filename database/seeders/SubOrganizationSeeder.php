<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubOrganizationSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('sub_organizations')->exists()) {
            return;
        }

        $network = config('society.network');
        $position = 0;
        foreach ($network as $organization) {
            $entries = $organization['chapters'] ?? [$organization];
            foreach ($entries as $entry) {
                $links = [];
                foreach ($entry['social_links'] ?? [] as $link) {
                    $links[$link['label']] = $link['url'];
                }
                $record = array_intersect_key($entry, array_flip(['name', 'preview_description', 'description', 'contact_label', 'contact_person', 'email', 'phone', 'phone_number', 'location', 'address', 'website']));
                $record['type'] = isset($organization['chapters']) ? 'School organization' : $organization['type'];
                $record['leadership_name'] = $entry['founding_governor'] ?? null;
                $record['leadership_label'] = isset($entry['founding_governor']) ? 'Founding Governor (2025 publication)' : null;
                $record['social_links'] = json_encode($links, JSON_THROW_ON_ERROR);
                $record['sort_order'] = $position++;
                $record['is_visible'] = true;
                $record['created_at'] = now();
                $record['updated_at'] = now();
                DB::table('sub_organizations')->insert($record);
            }
        }
    }
}
