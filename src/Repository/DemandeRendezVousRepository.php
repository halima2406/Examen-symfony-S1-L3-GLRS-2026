<?php

namespace App\Repository;

use App\Entity\DemandeRendezVous;
use App\Enum\StatutDemande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class DemandeRendezVousRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DemandeRendezVous::class);
    }

    
    public function findEnAttente(): array
    {
        return $this->findBy(['statut' => StatutDemande::EN_ATTENTE]);
    }

    
    public function findByPatient(int $patientId): array
    {
        return $this->findBy(['patient' => $patientId]);
    }
}
