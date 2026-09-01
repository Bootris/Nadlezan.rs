<?php

namespace App\Services;

use App\Models\Street;
use App\Models\Zone;

class LocationService
{
    /**
     * Match a free-form address against the street register. Longest matched
     * key wins ("bulevar nemanjica" beats "nemanjica" if both are registered).
     */
    public function streetFor(?string $address): ?Street
    {
        if (blank($address)) {
            return null;
        }

        $needle = ' '.Street::normalize($address).' ';
        $best = null;
        $bestLength = 0;

        foreach (Street::query()->where('active', true)->get() as $street) {
            foreach ($street->matchKeys() as $key) {
                if (mb_strlen($key) > $bestLength && str_contains($needle, ' '.$key.' ')) {
                    $best = $street;
                    $bestLength = mb_strlen($key);
                }
            }
        }

        return $best;
    }

    /**
     * Resolve lat/lng to a zone by point-in-polygon over zones.geojson.
     * Zones without geometry are skipped; null = no zone (whole-city rules apply).
     */
    public function zoneFor(?float $lat, ?float $lng): ?Zone
    {
        if ($lat === null || $lng === null) {
            return null;
        }

        foreach (Zone::query()->whereNotNull('geojson')->get() as $zone) {
            if ($this->containsPoint($zone->geojson, $lat, $lng)) {
                return $zone;
            }
        }

        return null;
    }

    private function containsPoint(array $geojson, float $lat, float $lng): bool
    {
        $geometry = $geojson['geometry'] ?? $geojson; // accept Feature or bare geometry
        $type = $geometry['type'] ?? null;
        $coords = $geometry['coordinates'] ?? null;

        if (! $type || ! is_array($coords)) {
            return false;
        }

        return match ($type) {
            'Polygon' => $this->pointInPolygon($coords, $lat, $lng),
            'MultiPolygon' => collect($coords)->contains(
                fn ($polygon) => $this->pointInPolygon($polygon, $lat, $lng)
            ),
            default => false,
        };
    }

    /**
     * Ray casting against the outer ring; holes subtract.
     * GeoJSON positions are [lng, lat].
     */
    private function pointInPolygon(array $rings, float $lat, float $lng): bool
    {
        if (empty($rings[0])) {
            return false;
        }

        if (! $this->pointInRing($rings[0], $lat, $lng)) {
            return false;
        }

        foreach (array_slice($rings, 1) as $hole) {
            if ($this->pointInRing($hole, $lat, $lng)) {
                return false;
            }
        }

        return true;
    }

    private function pointInRing(array $ring, float $lat, float $lng): bool
    {
        $inside = false;
        $count = count($ring);

        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            [$xi, $yi] = [$ring[$i][0], $ring[$i][1]];
            [$xj, $yj] = [$ring[$j][0], $ring[$j][1]];

            $intersects = (($yi > $lat) !== ($yj > $lat))
                && ($lng < ($xj - $xi) * ($lat - $yi) / ($yj - $yi) + $xi);

            if ($intersects) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }
}
