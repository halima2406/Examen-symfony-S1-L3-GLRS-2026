<?php

namespace App\Enum;

enum TypePrestation: string
{
    case CONSULTATION = 'consultation';
    case PRESTATION = 'prestation';

    public function label(): string
    {
        return match($this) {
            self::CONSULTATION => 'Consultation',
            self::PRESTATION => 'Prestation',
        };
    }
}
