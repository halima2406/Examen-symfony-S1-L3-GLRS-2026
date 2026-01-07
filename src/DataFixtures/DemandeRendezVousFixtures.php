<?php

namespace App\DataFixtures;

use App\Entity\DemandeRendezVous;
use App\Entity\Patient;
use App\Enum\Specialite;
use App\Enum\StatutDemande;
use App\Enum\TypePrestation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class DemandeRendezVousFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $specialites = Specialite::cases();
        $typePrestations = TypePrestation::cases();

        
        for ($i = 0; $i < 4; $i++) {
            $demande = new DemandeRendezVous();
            
            /** @var Patient $patient */
            $patient = $this->getReference(PatientFixtures::PATIENT_REFERENCE . $i, Patient::class);
            
            $demande->setPatient($patient);
            
            $daysToAdd = rand(1, 30);
            $date = new \DateTime("+{$daysToAdd} days");
            $demande->setDateRendezVous($date);
            
            $demande->setTypePrestation($typePrestations[array_rand($typePrestations)]);
            $demande->setSpecialite($specialites[array_rand($specialites)]);
            $demande->setStatut(StatutDemande::EN_ATTENTE);

            $manager->persist($demande);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PatientFixtures::class,
        ];
    }
}