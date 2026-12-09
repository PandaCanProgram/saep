<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Officer;
use App\Models\SocietyEvent;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'blogs' => Article::query()->whereNotIn('category', array_keys(Article::NEWS_CATEGORIES))->count(),
                'news' => Article::query()->where('category', 'news')->count(),
                'announcements' => Article::query()->where('category', 'announcements')->count(),
                'events' => SocietyEvent::query()->count(),
                'officers' => Officer::query()->count(),
                'drafts' => Article::query()->whereNull('published_at')->count() + SocietyEvent::query()->whereNull('published_at')->count(),
            ],
            'recentArticles' => Article::query()->latest('updated_at')->limit(6)->get(),
        ]);
    }
}
