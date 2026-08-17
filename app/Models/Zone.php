<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zone extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'geojson' => 'array',
        ];
    }

    public function rules(): HasMany
    {
        return $this->hasMany(JurisdictionRule::class);
    }
}
