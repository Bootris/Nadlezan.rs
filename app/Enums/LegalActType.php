<?php

namespace App\Enums;

enum LegalActType: string
{
    case Zakon = 'zakon';
    case Uredba = 'uredba';
    case Odluka = 'odluka';
    case Statut = 'statut';
    case Pravilnik = 'pravilnik';
    case OsnivackiAkt = 'osnivacki_akt';

    public function label(): string
    {
        return match ($this) {
            self::Zakon => 'Zakon',
            self::Uredba => 'Uredba',
            self::Odluka => 'Odluka',
            self::Statut => 'Statut',
            self::Pravilnik => 'Pravilnik',
            self::OsnivackiAkt => 'Osnivački akt',
        };
    }
}
