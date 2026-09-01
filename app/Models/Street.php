<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Street extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'aliases' => 'array',
            'active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Street $street) {
            $street->normalized_name = self::normalize($street->name);
        });
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function jurisdictionRules(): HasMany
    {
        return $this->hasMany(JurisdictionRule::class);
    }

    /**
     * Diacritics-free lowercase key with digits, punctuation and the generic
     * "ulica/ul." prefix removed, so "Ul. Vožda Karađorđa 15a" and
     * "vozda karadjordja" land on the same string.
     */
    public static function normalize(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = strtr($value, ['đ' => 'dj', 'š' => 's', 'č' => 'c', 'ć' => 'c', 'ž' => 'z']);
        $value = preg_replace('/[^a-z ]+/', ' ', $value);
        $value = preg_replace('/\b(ulica|ul|bb)\b/', ' ', $value);
        $value = preg_replace('/\bbul\b/', 'bulevar', $value);

        return trim(preg_replace('/\s+/', ' ', $value));
    }

    /** All normalized keys this street answers to (name + aliases). */
    public function matchKeys(): array
    {
        return collect([$this->name, ...($this->aliases ?? [])])
            ->map(fn ($v) => self::normalize($v))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
