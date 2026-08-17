<?php

namespace App\Services;

use App\Models\JurisdictionRule;
use App\Models\ObjectType;
use App\Models\Zone;
use Illuminate\Support\Collection;

class RuleEngine
{
    /**
     * All active candidate rules for an object type at a location,
     * most specific first (zone match beats city-wide, then priority).
     *
     * @return Collection<int, JurisdictionRule>
     */
    public function candidates(ObjectType $type, ?Zone $zone): Collection
    {
        return JurisdictionRule::query()
            ->with('institution')
            ->where('object_type_id', $type->id)
            ->where('active', true)
            ->where(function ($q) use ($zone) {
                $q->whereNull('zone_id');
                if ($zone) {
                    $q->orWhere('zone_id', $zone->id);
                }
            })
            ->get()
            ->sortBy([
                fn ($a, $b) => ($b->zone_id !== null) <=> ($a->zone_id !== null),
                fn ($a, $b) => $b->priority <=> $a->priority,
            ])
            ->values();
    }

    /**
     * Deterministic winner, or null when the candidate set is ambiguous.
     *
     * A rule wins outright when it is alone at the most specific level
     * (zone match, then highest priority within that level).
     */
    public function match(ObjectType $type, ?Zone $zone): ?JurisdictionRule
    {
        $candidates = $this->candidates($type, $zone);

        if ($candidates->isEmpty()) {
            return null;
        }

        if ($candidates->count() === 1) {
            return $candidates->first();
        }

        $zoneSpecific = $candidates->whereNotNull('zone_id');
        $pool = $zoneSpecific->isNotEmpty() ? $zoneSpecific : $candidates;

        $topPriority = $pool->max('priority');
        $top = $pool->where('priority', $topPriority);

        return $top->count() === 1 ? $top->first() : null;
    }
}
