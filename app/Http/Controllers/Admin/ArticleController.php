<?php

namespace App\Http\Controllers\Admin;

use App\ContentImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['type' => ['sometimes', Rule::in(array_keys(Article::CONTENT_TYPES))], 'q' => ['nullable', 'string', 'max:120']]);
        $type = $filters['type'] ?? 'news';
        $search = trim($filters['q'] ?? '');
        $articles = Article::query()
            ->where('category', $type)
            ->when($search !== '', fn ($query) => $query->whereLike('title', '%'.$search.'%'))
            ->latest('updated_at')->orderByDesc('id')->paginate(12)->withQueryString();

        return view('admin.articles.index', compact('articles', 'type', 'search'));
    }

    public function create(Request $request): View
    {
        $filters = $request->validate(['type' => ['sometimes', Rule::in(array_keys(Article::CONTENT_TYPES))]]);
        $type = $filters['type'] ?? 'news';
        $article = new Article;

        return view('admin.articles.form', compact('article', 'type'));
    }

    public function store(ArticleRequest $request, ContentImages $images): RedirectResponse
    {
        $article = new Article;
        $this->save($request, $article, $images);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Post created.');
    }

    public function edit(Article $article): View
    {
        abort_unless($article->isNewsUpdate(), 404);

        return view('admin.articles.form', ['article' => $article, 'type' => $article->contentType()]);
    }

    public function update(ArticleRequest $request, Article $article, ContentImages $images): RedirectResponse
    {
        abort_unless($article->isNewsUpdate(), 404);

        $this->save($request, $article, $images);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Post updated.');
    }

    public function destroy(Article $article, ContentImages $images): RedirectResponse
    {
        abort_unless($article->isNewsUpdate(), 404);

        $type = $article->contentType();
        $image = $article->image;
        $article->delete();
        $images->delete($image);

        return redirect()->route('admin.articles.index', ['type' => $type])->with('status', 'Post deleted.');
    }

    public function preview(Article $article): View
    {
        abort_unless($article->isNewsUpdate(), 404);

        return view('articles.show', ['article' => $article, 'relatedArticles' => collect(), 'previewMode' => true]);
    }

    private function save(ArticleRequest $request, Article $article, ContentImages $images): void
    {
        $data = $request->safe()->except(['type', 'status', 'image', 'remove_image']);
        if (! $article->exists) {
            $data['slug'] = $this->generateSlug($data['title']);
            $data['category'] = $request->validated('type');
            $data['author_name'] = Str::limit($request->user()->name, 150, '');
        }

        $data['published_at'] = $request->validated('status') === 'draft' ? null : ($article->published_at?->isPast() ? $article->published_at : now());
        $data['is_demo'] = false;
        $previousImage = $article->image;
        $newImage = $request->hasFile('image') ? $images->store($request->file('image'), 'articles') : null;
        if ($newImage !== null || $request->boolean('remove_image')) {
            $data['image'] = $newImage;
        }

        try {
            $article->fill($data)->save();
        } catch (Throwable $exception) {
            $images->delete($newImage);
            throw $exception;
        }

        if ($article->image !== $previousImage) {
            $images->delete($previousImage);
        }
    }

    private function generateSlug(string $title): string
    {
        $base = rtrim(Str::limit(Str::slug($title), 200, ''), '-') ?: 'post';
        $slug = $base;
        $suffix = 2;
        while (Article::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
