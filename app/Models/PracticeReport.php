<?php

namespace App\Models;

use App\Enums\PracticeReportStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeReport extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => PracticeReportStatus::class,
            'steps' => 'array',
            'evidence_paths' => 'array',
        ];
    }

    public function objectType(): BelongsTo
    {
        return $this->belongsTo(ObjectType::class);
    }

    public function lookup(): BelongsTo
    {
        return $this->belongsTo(Lookup::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function street(): BelongsTo
    {
        return $this->belongsTo(Street::class);
    }

    /** The institution that in the end accepted / solved the report. */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', PracticeReportStatus::Approved->value);
    }
}
