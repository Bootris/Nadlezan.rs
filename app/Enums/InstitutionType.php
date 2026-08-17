<?php

namespace App\Enums;

enum InstitutionType: string
{
    case Jkp = 'jkp';
    case GradskaUprava = 'gradska_uprava';
    case GradskaOpstina = 'gradska_opstina';
    case Republicka = 'republicka';
    case Privatna = 'privatna';

    public function label(): string
    {
        return match ($this) {
            self::Jkp => 'JKP / JP',
            self::GradskaUprava => 'Gradska uprava',
            self::GradskaOpstina => 'Gradska opština',
            self::Republicka => 'Republička institucija',
            self::Privatna => 'Privatna firma',
        };
    }
}
