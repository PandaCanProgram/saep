<?php

namespace Database\Seeders;

use App\Models\MemberSector;
use Illuminate\Database\Seeder;

class MemberSectorSeeder extends Seeder
{
    public function run(): void
    {
        if (MemberSector::query()->exists()) {
            return;
        }

        foreach (['Airline', 'Academe', 'Regulatory'] as $position => $name) {
            MemberSector::create(['name' => $name, 'active_count' => 0, 'sort_order' => $position]);
        }
    }
}
