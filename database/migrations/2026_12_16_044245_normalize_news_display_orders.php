<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $articles = DB::table('articles')->where('category', 'news')
            ->orderBy('sort_order')->orderByDesc('published_at')->orderByDesc('id')->get(['id', 'sort_order']);
        if ($articles->pluck('sort_order')->unique()->count() === $articles->count()) {
            return;
        }

        foreach ($articles as $position => $article) {
            DB::table('articles')->where('id', $article->id)->update(['sort_order' => $position]);
        }
    }

    /** Duplicate order values cannot be reconstructed after normalization. */
    public function down(): void {}
};
