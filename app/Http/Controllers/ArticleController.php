<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function show(Article $article): View
    {
        abort_unless($article->isNewsUpdate() && $article->published_at !== null && $article->published_at->lte(now()), 404);

        return view('articles.show', [
            'article' => $article,
            'relatedArticles' => Article::published()->whereKeyNot($article->id)
                ->whereIn('category', array_keys(Article::NEWS_CATEGORIES))->latest('published_at')->limit(3)->get(),
        ]);
    }

    public function legacy(Article $article): RedirectResponse
    {
        abort_unless($article->isNewsUpdate() && $article->published_at !== null && $article->published_at->lte(now()), 404);

        return redirect()->route('articles.show', $article, 301);
    }
}
