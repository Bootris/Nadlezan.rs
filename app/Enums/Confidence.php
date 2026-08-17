<?php

namespace App\Enums;

enum Confidence: string
{
    case VerifiedLegal = 'verified_legal';
    case VerifiedPractice = 'verified_practice';
    case Unverified = 'unverified';

    public function label(): string
    {
        return match ($this) {
            self::VerifiedLegal => 'Potvrđeno propisom',
            self::VerifiedPractice => 'Potvrđeno u praksi',
            self::Unverified => 'Neprovereno',
        };
    }
}
