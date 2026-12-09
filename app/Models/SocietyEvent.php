<?php

namespace App\Models;

use Database\Factories\SocietyEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'summary', 'description', 'format', 'location', 'starts_at', 'ends_at', 'published_at', 'is_demo'])]
class SocietyEvent extends Model
{
    /** @use HasFactory<SocietyEventFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'published_at' => 'datetime', 'is_demo' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @param Builder<SocietyEvent> $query */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** @param Builder<SocietyEvent> $query */
    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where(function (Builder $query): void {
            $query->where('ends_at', '>=', now())
                ->orWhere(function (Builder $query): void {
                    $query->whereNull('ends_at')->where('starts_at', '>=', now());
                });
        });
    }

    /** @param Builder<SocietyEvent> $query */
    #[Scope]
    protected function past(Builder $query): void
    {
        $query->where(function (Builder $query): void {
            $query->where('ends_at', '<', now())
                ->orWhere(function (Builder $query): void {
                    $query->whereNull('ends_at')->where('starts_at', '<', now());
                });
        });
    }
}
