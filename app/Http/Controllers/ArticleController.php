<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleIndexRequest;
use App\Models\Article;
use App\Models\Officer;
use App\Models\SocietyEvent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(ArticleIndexRequest $request): View
    {
        $filters = $request->validated();
        $search = trim($filters['q'] ?? '');
        $category = $filters['category'] ?? '';
        $isFiltered = $search !== '' || $category !== '';
        $featured = $isFiltered ? null : Article::published()->whereNotIn('category', array_keys(Article::NEWS_CATEGORIES))->where('is_featured', true)->latest('published_at')->first();

        $articles = Article::published()
            ->when(! $isFiltered, fn (Builder $query): Builder => $query->whereNotIn('category', array_keys(Article::NEWS_CATEGORIES)))
            ->when($featured, fn (Builder $query): Builder => $query->whereKeyNot($featured->id))
            ->when($category !== '', fn (Builder $query): Builder => $query->where('category', $category))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereLike('title', '%'.$search.'%')
                        ->orWhereLike('excerpt', '%'.$search.'%')
                        ->orWhereLike('author_name', '%'.$search.'%');
                });
            })
            ->latest('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $boardTerm = Officer::visible()->orderByDesc('term_end')->orderByDesc('term_start')->first();

        return view('welcome', [
            'articles' => $articles,
            'featured' => $featured,
            'latestStories' => Article::published()->latest('published_at')->limit(3)->get(),
            'categories' => array_diff_key(Article::CATEGORIES, Article::NEWS_CATEGORIES),
            'category' => $category,
            'categoryLabel' => Article::CATEGORIES[$category] ?? '',
            'search' => $search,
            'isFiltered' => $isFiltered,
            'hasDemoArticles' => Article::published()->where('is_demo', true)->exists(),
            'news' => Article::published()->whereIn('category', array_keys(Article::NEWS_CATEGORIES))->latest('published_at')->limit(3)->get(),
            'events' => SocietyEvent::published()->upcoming()->orderBy('starts_at')->limit(3)->get(),
            'boardTerm' => $boardTerm,
            'boardPreview' => $boardTerm ? Officer::visible()->where('term_start', $boardTerm->term_start)->where('term_end', $boardTerm->term_end)->orderBy('sort_order')->orderBy('id')->limit(4)->get() : collect(),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->published_at !== null && $article->published_at->lte(now()), 404);

        return view('articles.show', [
            'article' => $article,
            'relatedArticles' => Article::published()->whereKeyNot($article->id)
                ->where('category', $article->category)->latest('published_at')->limit(3)->get(),
        ]);
    }
}
