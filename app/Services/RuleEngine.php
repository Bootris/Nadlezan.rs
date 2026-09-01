<?php

namespace App\Services;

use App\Enums\Confidence;
use App\Models\Conflict;
use App\Models\JurisdictionRule;
use App\Models\ObjectType;
use App\Models\PracticeReport;
use App\Models\Street;
use App\Models\Zone;
use Illuminate\Support\Collection;

class RuleEngine
{
    /**
     * All active candidate rules for an object type at a location,
     * most specific first: street match beats zone match beats city-wide,
     * then priority within the same specificity.
     *
     * @return Collection<int, JurisdictionRule>
     */
    public function candidates(ObjectType $type, ?Zone $zone, ?Street $street = null): Collection
    {
        return JurisdictionRule::query()
            ->with(['institution', 'legalActs'])
            ->where('object_type_id', $type->id)
            ->where('active', true)
            ->where(function ($q) use ($zone, $street) {
                $q->where(fn ($city) => $city->whereNull('zone_id')->whereNull('street_id'));
                if ($zone) {
                    $q->orWhere('zone_id', $zone->id);
                }
                if ($street) {
                    $q->orWhere('street_id', $street->id);
                }
            })
            ->get()
            ->sortBy([
                fn ($a, $b) => $this->specificity($b) <=> $this->specificity($a),
                fn ($a, $b) => $b->priority <=> $a->priority,
            ])
            ->values();
    }

    /**
     * Deterministic winner, or null when the candidate set is ambiguous.
     *
     * A rule wins outright when it is alone at the most specific level
     * (street match, then zone match, then highest priority within that level).
     */
    public function match(ObjectType $type, ?Zone $zone, ?Street $street = null): ?JurisdictionRule
    {
        $candidates = $this->candidates($type, $zone, $street);

        if ($candidates->isEmpty()) {
            return null;
        }

        if ($candidates->count() === 1) {
            return $candidates->first();
        }

        $pool = $this->mostSpecificPool($candidates);

        $topPriority = $pool->max('priority');
        $top = $pool->where('priority', $topPriority);

        return $top->count() === 1 ? $top->first() : null;
    }

    /**
     * Honest 0-100 estimate of how sure we are that this institution is the
     * right address. The formula is documented on the Methodology page — keep
     * the two in sync:
     *
     *   base by confidence (propis 90 / praksa 75 / neprovereno 50)
     *   − 12 per rival institution at the same specificity level (max −24)
     *   − 10 when the object type has an open "vruć krompir" conflict
     *   + 3 per approved practice report naming this institution (max +9)
     *   − 4 per approved practice report naming another institution (max −12)
     *   + 4 street-specific match / + 2 zone-specific match
     *   clamped to [20, 97] — never 100, this is public administration.
     */
    public function certainty(JurisdictionRule $rule, Collection $candidates): int
    {
        $score = match ($rule->confidence) {
            Confidence::VerifiedLegal => 90,
            Confidence::VerifiedPractice => 75,
            Confidence::Unverified => 50,
        };

        $rivals = $candidates
            ->filter(fn ($c) => $this->specificity($c) === $this->specificity($rule))
            ->pluck('institution_id')
            ->unique()
            ->reject(fn ($id) => $id === $rule->institution_id)
            ->count();
        $score -= min(24, $rivals * 12);

        $hasOpenConflict = Conflict::query()
            ->where('object_type_id', $rule->object_type_id)
            ->where('status', 'open')
            ->exists();
        if ($hasOpenConflict) {
            $score -= 10;
        }

        $verdicts = PracticeReport::query()
            ->approved()
            ->where('object_type_id', $rule->object_type_id)
            ->whereNotNull('institution_id')
            ->pluck('institution_id');
        $score += min(9, $verdicts->filter(fn ($id) => $id === $rule->institution_id)->count() * 3);
        $score -= min(12, $verdicts->reject(fn ($id) => $id === $rule->institution_id)->count() * 4);

        $score += match ($this->specificity($rule)) {
            2 => 4,
            1 => 2,
            default => 0,
        };

        return max(20, min(97, $score));
    }

    /**
     * The law view and the practice view of the same candidate set — the best
     * verified_legal rule and the best verified_practice rule. When both exist
     * and point to different institutions, the UI shows them side by side
     * ("praksa je pokazala X, ali propis kaže Y — proveri oba broja").
     *
     * @return array{legal: ?JurisdictionRule, practice: ?JurisdictionRule}
     */
    public function views(Collection $candidates): array
    {
        return [
            'legal' => $candidates->first(fn ($c) => $c->confidence === Confidence::VerifiedLegal),
            'practice' => $candidates->first(fn ($c) => $c->confidence === Confidence::VerifiedPractice),
        ];
    }

    /** street = 2, zone = 1, city-wide = 0 */
    private function specificity(JurisdictionRule $rule): int
    {
        return $rule->street_id !== null ? 2 : ($rule->zone_id !== null ? 1 : 0);
    }

    /** @return Collection<int, JurisdictionRule> */
    private function mostSpecificPool(Collection $candidates): Collection
    {
        $max = $candidates->map(fn ($c) => $this->specificity($c))->max();

        return $candidates->filter(fn ($c) => $this->specificity($c) === $max);
    }
}
