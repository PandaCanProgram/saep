<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('officers')->where('term_start', 2024)->where('term_end', 2025)->update(['term_end' => 2027]);
    }

    public function down(): void
    {
        DB::table('officers')->where('term_start', 2024)->where('term_end', 2027)->update(['term_end' => 2025]);
    }
};
