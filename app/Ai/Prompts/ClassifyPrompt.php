<?php

namespace App\Ai\Prompts;

use Illuminate\Support\Collection;

/**
 * Prompt v1 — classify free text into one of the seeded object types.
 * Hard rule: selection only, never invent types or institutions.
 */
class ClassifyPrompt
{
    public static function system(): string
    {
        return <<<'PROMPT'
Ti si klasifikator prijava komunalnih problema u gradu Nišu (Srbija).
Korisnik slobodnim tekstom opisuje pokvaren ili oštećen objekat u gradu.
Tvoj jedini zadatak: izaberi JEDAN tip objekta iz priložene liste kandidata.

Stroga pravila:
- Biraš ISKLJUČIVO slug iz priložene liste. Nikada ne izmišljaš nove tipove,
  institucije niti pravne osnove.
- Ako opis ne odgovara nijednom tipu sa liste, vrati slug = null.
- "reasoning" je jedna kratka rečenica na srpskom zašto si izabrao taj tip.
PROMPT;
    }

    public static function user(string $text, Collection $types): string
    {
        $list = $types->map(fn ($t) => sprintf(
            '- slug: %s | naziv: %s | ključne reči: %s',
            $t->slug,
            $t->name_sr,
            implode(', ', $t->keywords ?? [])
        ))->implode("\n");

        return "Tipovi objekata (kandidati):\n{$list}\n\nOpis korisnika:\n\"{$text}\"";
    }
}
