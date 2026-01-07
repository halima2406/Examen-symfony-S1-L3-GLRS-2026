<?php

namespace App\Enum;

enum Specialite: string
{
    case MEDECINE_GENERALE = 'medecine_generale';
    case CARDIOLOGIE = 'cardiologie';
    case DERMATOLOGIE = 'dermatologie';
    case PEDIATRIE = 'pediatrie';
    case GYNECOLOGIE = 'gynecologie';
    case OPHTALMOLOGIE = 'ophtalmologie';
    case ORL = 'orl';
    case NEUROLOGIE = 'neurologie';

    public function label(): string
    {
        return match($this) {
            self::MEDECINE_GENERALE => 'Médecine Générale',
            self::CARDIOLOGIE => 'Cardiologie',
            self::DERMATOLOGIE => 'Dermatologie',
            self::PEDIATRIE => 'Pédiatrie',
            self::GYNECOLOGIE => 'Gynécologie',
            self::OPHTALMOLOGIE => 'Ophtalmologie',
            self::ORL => 'ORL',
            self::NEUROLOGIE => 'Neurologie',
        };
    }
}
