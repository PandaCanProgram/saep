<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $networkPreview = [];
        foreach (config('society.network') as $organization) {
            if (! empty($organization['chapters'])) {
                foreach ($organization['chapters'] as $chapter) {
                    $networkPreview[] = ['name' => $chapter['name'], 'type' => 'School organization', 'description' => $chapter['preview_description'] ?? $chapter['description']];
                }
            } else {
                $networkPreview[] = ['name' => $organization['name'], 'type' => $organization['type'], 'description' => $organization['preview_description'] ?? $organization['description']];
            }
        }

        return view('welcome', [
            'networkPreview' => $networkPreview,
            'news' => Article::published()->whereIn('category', array_keys(Article::NEWS_CATEGORIES))
                ->latest('published_at')->orderByDesc('id')->limit(3)->get(),
        ]);
    }
}
