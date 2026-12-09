<?php

namespace App\Models;

use Database\Factories\OfficerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['name', 'role', 'term_start', 'term_end', 'sort_order', 'image', 'is_visible'])]
class Officer extends Model
{
    /** @use HasFactory<OfficerFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['term_start' => 'integer', 'term_end' => 'integer', 'sort_order' => 'integer', 'is_visible' => 'boolean'];
    }

    /** @param Builder<Officer> $query */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    public function termLabel(): string
    {
        return $this->term_start.'–'.$this->term_end;
    }

    public function termKey(): string
    {
        return $this->term_start.'-'.$this->term_end;
    }

    public function initials(): string
    {
        return Str::of($this->name)->replaceMatches('/^(Dr\.|Engr\.|Capt\.)\s*/i', '')
            ->explode(' ')->filter()->take(2)->map(fn (string $part): string => Str::upper(Str::substr($part, 0, 1)))->implode('');
    }
}
