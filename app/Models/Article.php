<?php

namespace App\Models;

use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'excerpt', 'content', 'category', 'author_name', 'image', 'image_alt', 'published_at', 'is_featured', 'is_demo', 'sort_order'])]
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    public const CATEGORIES = [
        'blogs' => 'Blog',
        'society-news' => 'Society News',
        'engineering' => 'Engineering',
        'research' => 'Research & Innovation',
        'member-stories' => 'Member Stories',
        'careers' => 'Careers & Learning',
        'news' => 'News',
        'announcements' => 'Announcements',
    ];

    public const NEWS_CATEGORIES = ['news' => 'News'];

    public const CONTENT_TYPES = ['news' => 'News'];

    public function isNewsUpdate(): bool
    {
        return array_key_exists($this->category, self::NEWS_CATEGORIES);
    }

    public function contentType(): string
    {
        return array_key_exists($this->category, self::NEWS_CATEGORIES) ? $this->category : 'blogs';
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_demo' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @param Builder<Article> $query */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** @param Builder<Article> $query */
    #[Scope]
    protected function displayOrder(Builder $query): void
    {
        $query->orderBy('sort_order')->latest('published_at')->orderByDesc('id');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Journal';
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count($this->content) / 200));
    }
}
