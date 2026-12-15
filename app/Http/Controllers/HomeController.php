<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\SubOrganization;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $networkPreview = SubOrganization::visible()->ordered()->get()->map(fn (SubOrganization $organization): array => [
            'name' => $organization->name,
            'type' => $organization->type,
            'description' => $organization->preview_description ?: $organization->description,
        ]);

        return view('welcome', [
            'networkPreview' => $networkPreview,
            'news' => Article::published()->whereIn('category', array_keys(Article::NEWS_CATEGORIES))
                ->latest('published_at')->orderByDesc('id')->limit(3)->get(),
        ]);
    }
}
