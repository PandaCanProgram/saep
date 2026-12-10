<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'news' => Article::published()->whereIn('category', array_keys(Article::NEWS_CATEGORIES))
                ->latest('published_at')->orderByDesc('id')->limit(3)->get(),
        ]);
    }
}
