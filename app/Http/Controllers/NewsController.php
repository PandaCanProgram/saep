<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['category' => ['nullable', 'string', Rule::in(array_keys(Article::NEWS_CATEGORIES))]]);
        $category = $filters['category'] ?? '';

        return view('news.index', [
            'category' => $category,
            'articles' => Article::published()->whereIn('category', array_keys(Article::NEWS_CATEGORIES))
                ->when($category !== '', fn (Builder $query): Builder => $query->where('category', $category))
                ->latest('published_at')->paginate(9)->withQueryString(),
        ]);
    }
}
