<?php

namespace App\Models;

use Database\Factories\MemberSectorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'active_count', 'sort_order'])]
class MemberSector extends Model
{
    /** @use HasFactory<MemberSectorFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['active_count' => 'integer', 'sort_order' => 'integer'];
    }
}
