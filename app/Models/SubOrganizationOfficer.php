<?php

namespace App\Models;

use Database\Factories\SubOrganizationOfficerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'role', 'term_start', 'term_end', 'image', 'sort_order', 'is_visible'])]
class SubOrganizationOfficer extends Model
{
    /** @use HasFactory<SubOrganizationOfficerFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['term_start' => 'integer', 'term_end' => 'integer', 'sort_order' => 'integer', 'is_visible' => 'boolean'];
    }

    /** @return BelongsTo<SubOrganization, $this> */
    public function subOrganization(): BelongsTo
    {
        return $this->belongsTo(SubOrganization::class);
    }

    /** @param Builder<SubOrganizationOfficer> $query */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    public function termLabel(): ?string
    {
        return $this->term_start !== null && $this->term_end !== null ? $this->term_start.'–'.$this->term_end : null;
    }
}
