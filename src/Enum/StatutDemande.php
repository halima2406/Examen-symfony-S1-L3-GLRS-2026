<?php

namespace App\Enum;

enum StatutDemande: string
{
    case EN_ATTENTE = 'en_attente';
    case VALIDEE = 'validee';
    case REFUSEE = 'refusee';

    public function label(): string
    {
        return match($this) {
            self::EN_ATTENTE => 'En attente',
            self::VALIDEE => 'Validée',
            self::REFUSEE => 'Refusée',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::EN_ATTENTE => 'warning',
            self::VALIDEE => 'success',
            self::REFUSEE => 'danger',
        };
    }
}
