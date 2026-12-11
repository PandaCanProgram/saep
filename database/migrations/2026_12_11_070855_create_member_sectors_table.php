<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_sectors', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150)->unique();
            $table->unsignedInteger('active_count')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        foreach (['Airline', 'Academe', 'Regulatory'] as $position => $name) {
            DB::table('member_sectors')->insert(['name' => $name, 'active_count' => 0, 'sort_order' => $position, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('member_sectors');
    }
};
