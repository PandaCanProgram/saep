<?php

namespace App\Models;

use Database\Factories\SubOrganizationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'type', 'preview_description', 'description', 'leadership_label', 'leadership_name', 'contact_label', 'contact_person', 'email', 'phone', 'phone_number', 'location', 'address', 'website', 'social_links', 'sort_order', 'is_visible'])]
class SubOrganization extends Model
{
    /** @use HasFactory<SubOrganizationFactory> */
    use HasFactory;

    public const TYPES = ['Overseas organization', 'Student federation', 'School organization'];

    public const SOCIAL_PLATFORMS = ['Facebook', 'Instagram', 'LinkedIn', 'X', 'TikTok'];

    protected function casts(): array
    {
        return ['social_links' => 'array', 'sort_order' => 'integer', 'is_visible' => 'boolean'];
    }

    /** @param Builder<SubOrganization> $query */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    /** @param Builder<SubOrganization> $query */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /** @return HasMany<SubOrganizationOfficer, $this> */
    public function officers(): HasMany
    {
        return $this->hasMany(SubOrganizationOfficer::class)->orderBy('sort_order')->orderBy('id');
    }

    public function phoneNumber(): string
    {
        return preg_replace('/[^0-9+]/', '', $this->phone_number ?: ($this->phone ?? ''));
    }
}
