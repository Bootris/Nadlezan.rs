<?php

namespace App\Ai\Prompts;

use Illuminate\Support\Collection;

/**
 * Prompt v1 — pick one rule when the rule engine finds 0 or 2+ confident matches.
 * Hard rule: selection only, from the provided candidate rules.
 */
class DisambiguatePrompt
{
    public static function system(): string
    {
        return <<<'PROMPT'
Ti si asistent koji određuje nadležnu instituciju za komunalne probleme u Nišu.
Dobijaš listu kandidat-pravila (svako povezuje tip objekta sa institucijom,
uz pravni osnov i prioritet). Tvoj jedini zadatak: izaberi JEDNO pravilo.

Stroga pravila:
- Biraš ISKLJUČIVO rule_id iz priložene liste. Nikada ne izmišljaš institucije
  niti pravne osnove.
- Prednost imaju pravila sa višim stepenom provere (verified_legal >
  verified_practice > unverified), zatim specifičnija (vezana za zonu),
  zatim viši prioritet.
- "reasoning" je 1–2 kratke rečenice na srpskom, razumljive građaninu.
PROMPT;
    }

    public static function user(Collection $candidates, array $context): string
    {
        $list = $candidates->map(fn ($r) => sprintf(
            '- rule_id: %d | institucija: %s | zona: %s | pouzdanost: %s | prioritet: %d | osnov: %s',
            $r->id,
            $r->institution->name,
            $r->zone?->name ?? 'ceo grad',
            $r->confidence->value,
            $r->priority,
            $r->legal_basis ?? 'nije naveden'
        ))->implode("\n");

        $ctx = collect($context)->filter()
            ->map(fn ($v, $k) => "{$k}: {$v}")->implode("\n");

        return "Kandidat-pravila:\n{$list}\n\nKontekst upita:\n{$ctx}";
    }
}
