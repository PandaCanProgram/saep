<?php

namespace Database\Seeders;

use App\Models\Officer;
use Illuminate\Database\Seeder;

class OfficerSeeder extends Seeder
{
    public function run(): void
    {
        if (Officer::query()->exists()) {
            return;
        }

        foreach (config('society.officers') as $position => $entry) {
            $officer = new Officer([
                'name' => $entry['name'], 'role' => $entry['role'],
                'term_start' => 2024, 'term_end' => 2027, 'sort_order' => $position,
                'is_visible' => true,
            ]);
            $officer->portrait_left = $entry['portrait_left'];
            $officer->portrait_top = $entry['portrait_top'];
            $officer->save();
        }
    }
}
