<?php

namespace App\Enums;

enum ObjectCategory: string
{
    case Mobilijar = 'mobilijar';
    case Infrastruktura = 'infrastruktura';
    case Zelenilo = 'zelenilo';
    case Saobracaj = 'saobracaj';
    case Otpad = 'otpad';
    case Rasveta = 'rasveta';
    case Voda = 'voda';

    public function label(): string
    {
        return match ($this) {
            self::Mobilijar => 'Mobilijar',
            self::Infrastruktura => 'Infrastruktura',
            self::Zelenilo => 'Zelenilo',
            self::Saobracaj => 'Saobraćaj',
            self::Otpad => 'Otpad',
            self::Rasveta => 'Rasveta',
            self::Voda => 'Voda',
        };
    }
}
