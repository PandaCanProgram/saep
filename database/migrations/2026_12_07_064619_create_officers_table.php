<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officers', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->unsignedSmallInteger('term_start');
            $table->unsignedSmallInteger('term_end');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('image')->nullable();
            $table->string('portrait_left')->nullable();
            $table->string('portrait_top')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
            $table->index(['is_visible', 'term_end', 'term_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('officers');
    }
};
