<?php

namespace App\Models;

use App\Enums\ObjectCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObjectType extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'category' => ObjectCategory::class,
            'keywords' => 'array',
            'active' => 'boolean',
        ];
    }

    public function rules(): HasMany
    {
        return $this->hasMany(JurisdictionRule::class);
    }
}
