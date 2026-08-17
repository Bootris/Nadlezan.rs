<?php

namespace App\Models;

use App\Enums\Confidence;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}
