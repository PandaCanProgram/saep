<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'news' => Article::query()->where('category', 'news')->count(),
                'drafts' => Article::query()->whereIn('category', array_keys(Article::NEWS_CATEGORIES))->whereNull('published_at')->count(),
            ],
            'recentArticles' => Article::query()->whereIn('category', array_keys(Article::NEWS_CATEGORIES))->latest('updated_at')->limit(6)->get(),
        ]);
    }
}
