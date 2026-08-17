<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lookup extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'used_ai' => 'boolean',
        ];
    }

    public function resolvedObjectType(): BelongsTo
    {
        return $this->belongsTo(ObjectType::class, 'resolved_object_type_id');
    }

    public function resolvedRule(): BelongsTo
    {
        return $this->belongsTo(JurisdictionRule::class, 'resolved_rule_id');
    }
}
