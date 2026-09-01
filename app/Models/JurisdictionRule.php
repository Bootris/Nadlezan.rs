<?php

namespace App\Models;

use App\Enums\Confidence;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class JurisdictionRule extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'confidence' => Confidence::class,
            'priority' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function objectType(): BelongsTo
    {
        return $this->belongsTo(ObjectType::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function street(): BelongsTo
    {
        return $this->belongsTo(Street::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function legalActs(): BelongsToMany
    {
        return $this->belongsToMany(LegalAct::class)
            ->using(RuleLegalAct::class)
            ->withPivot(['id', 'article', 'excerpt', 'note'])
            ->withTimestamps()
            ->orderBy('jurisdiction_rule_legal_act.id'); // curated insertion order = display order
    }
}
