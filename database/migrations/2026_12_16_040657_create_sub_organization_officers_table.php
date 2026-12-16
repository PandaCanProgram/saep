<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_organization_officers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sub_organization_id')->constrained()->cascadeOnDelete();
            $table->string('name', 200);
            $table->string('role', 150);
            $table->unsignedSmallInteger('term_start')->nullable();
            $table->unsignedSmallInteger('term_end')->nullable();
            $table->string('image')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_organization_officers');
    }
};
