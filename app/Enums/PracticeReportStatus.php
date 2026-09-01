<?php

namespace App\Enums;

enum PracticeReportStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Čeka proveru',
            self::Approved => 'Odobreno',
            self::Rejected => 'Odbijeno',
        };
    }
}
