<?php

namespace App\Ai;

use App\Ai\Prompts\ClassifyPrompt;
use App\Ai\Prompts\DisambiguatePrompt;
use App\Models\ObjectType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\StringSchema;
use Prism\Prism\ValueObjects\Media\Image;

/**
 * Claude is used for SELECTION ONLY — it classifies free text into a seeded
 * object type, or picks one rule among seeded candidates. It never invents
 * institutions or legal bases.
 */
class ClaudeResolver
{
    public function available(): bool
    {
        return filled(config('prism.providers.anthropic.api_key'));
    }

    /**
     * Free text -> object type from the provided list.
     *
     * @return array{object_type: ?ObjectType, reasoning: ?string}|null null = AI unavailable/failed
     */
    public function classify(string $text): ?array
    {
        if (! $this->available()) {
            return null;
        }

        $types = ObjectType::query()->where('active', true)->get();
        $cacheKey = 'ai:classify:'.md5(mb_strtolower(trim($text)));

        try {
            $result = Cache::remember($cacheKey, config('nadlezan.ai_cache_ttl'), function () use ($text, $types) {
            $schema = new ObjectSchema('classification', 'Izbor tipa objekta', [
                new StringSchema('slug', 'Slug izabranog tipa iz liste, ili "null" ako nijedan ne odgovara'),
                new StringSchema('reasoning', 'Jedna rečenica objašnjenja na srpskom'),
            ], ['slug', 'reasoning']);

            $response = Prism::structured()
                ->using(Provider::Anthropic, config('nadlezan.ai_model'))
                ->withSchema($schema)
                ->withSystemPrompt(ClassifyPrompt::system())
                ->withPrompt(ClassifyPrompt::user($text, $types))
                ->asStructured();

                return $response->structured;
            });
        } catch (\Throwable $e) {
            Log::warning('ClaudeResolver::classify failed', ['error' => $e->getMessage()]);

            return null;
        }

        if (! is_array($result) || ! isset($result['slug'])) {
            return null;
        }

        $slug = $result['slug'];
        $type = in_array($slug, [null, '', 'null'], true)
            ? null
            : $types->firstWhere('slug', $slug); // selection only: unknown slug -> null

        return [
            'object_type' => $type,
            'reasoning' => $result['reasoning'] ?? null,
        ];
    }

    /**
     * Photo (optionally with extra text) -> object type from the provided list.
     * Same contract as classify(): selection only, null = AI unavailable/failed.
     *
     * @return array{object_type: ?ObjectType, reasoning: ?string}|null
     */
    public function classifyPhoto(string $absolutePath, ?string $extraText = null): ?array
    {
        if (! $this->available()) {
            return null;
        }

        $types = ObjectType::query()->where('active', true)->get();

        $text = 'Priložena je fotografija objekta.';
        if (filled($extraText)) {
            $text .= ' '.trim($extraText);
        }

        try {
            $cacheKey = 'ai:classify-photo:'.sha1_file($absolutePath);

            $result = Cache::remember($cacheKey, config('nadlezan.ai_cache_ttl'), function () use ($absolutePath, $text, $types) {
                $schema = new ObjectSchema('classification', 'Izbor tipa objekta', [
                    new StringSchema('slug', 'Slug izabranog tipa iz liste, ili "null" ako nijedan ne odgovara'),
                    new StringSchema('reasoning', 'Jedna rečenica objašnjenja na srpskom'),
                ], ['slug', 'reasoning']);

                $response = Prism::structured()
                    ->using(Provider::Anthropic, config('nadlezan.ai_model'))
                    ->withSchema($schema)
                    ->withSystemPrompt(ClassifyPrompt::system())
                    ->withPrompt(ClassifyPrompt::user($text, $types), [Image::fromLocalPath($absolutePath)])
                    ->asStructured();

                return $response->structured;
            });
        } catch (\Throwable $e) {
            Log::warning('ClaudeResolver::classifyPhoto failed', ['error' => $e->getMessage()]);

            return null;
        }

        if (! is_array($result) || ! isset($result['slug'])) {
            return null;
        }

        $slug = $result['slug'];
        $type = in_array($slug, [null, '', 'null'], true)
            ? null
            : $types->firstWhere('slug', $slug); // selection only: unknown slug -> null

        return [
            'object_type' => $type,
            'reasoning' => $result['reasoning'] ?? null,
        ];
    }

    /**
     * Pick one rule among candidates (0 candidates is handled by the caller).
     *
     * @param  Collection<int, \App\Models\JurisdictionRule>  $candidates
     * @return array{rule: ?\App\Models\JurisdictionRule, reasoning: ?string}|null
     */
    public function disambiguate(Collection $candidates, array $context = []): ?array
    {
        if (! $this->available() || $candidates->isEmpty()) {
            return null;
        }

        try {
            $schema = new ObjectSchema('disambiguation', 'Izbor pravila nadležnosti', [
                new StringSchema('rule_id', 'ID izabranog pravila iz liste'),
                new StringSchema('reasoning', '1-2 rečenice objašnjenja na srpskom'),
            ], ['rule_id', 'reasoning']);

            $response = Prism::structured()
                ->using(Provider::Anthropic, config('nadlezan.ai_model'))
                ->withSchema($schema)
                ->withSystemPrompt(DisambiguatePrompt::system())
                ->withPrompt(DisambiguatePrompt::user($candidates, $context))
                ->asStructured();

            $data = $response->structured;
        } catch (\Throwable $e) {
            Log::warning('ClaudeResolver::disambiguate failed', ['error' => $e->getMessage()]);

            return null;
        }

        $rule = $candidates->firstWhere('id', (int) ($data['rule_id'] ?? 0)); // selection only

        return $rule ? ['rule' => $rule, 'reasoning' => $data['reasoning'] ?? null] : null;
    }
}
