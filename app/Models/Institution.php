<?php

namespace App\Models;

use App\Enums\InstitutionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institution extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'type' => InstitutionType::class,
            'active' => 'boolean',
            'contacts_checked_at' => 'date',
        ];
    }

    public function rules(): HasMany
    {
        return $this->hasMany(JurisdictionRule::class);
    }
}
