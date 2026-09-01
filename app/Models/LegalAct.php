<?php

namespace App\Models;

use App\Enums\LegalActType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LegalAct extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'type' => LegalActType::class,
        ];
    }

    public function jurisdictionRules(): BelongsToMany
    {
        return $this->belongsToMany(JurisdictionRule::class)
            ->using(RuleLegalAct::class)
            ->withPivot(['id', 'article', 'excerpt', 'note'])
            ->withTimestamps();
    }
}
