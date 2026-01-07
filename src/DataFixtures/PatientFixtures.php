<?php

namespace App\DataFixtures;

use App\Entity\Patient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PatientFixtures extends Fixture
{
    public const PATIENT_REFERENCE = 'patient_';

    public function load(ObjectManager $manager): void
    {
        $patientsData = [
            ['nom' => 'CAMARA', 'prenom' => 'Halima Lena', 'login' => 'halima.camara@email.com', 'adresse' => 'Mermoz', 'telephone' => '786648301'],
            ['nom' => 'SALL', 'prenom' => 'Amina', 'login' => 'amina.sall@email.com', 'adresse' => 'Pikine', 'telephone' => '777777777'],
            ['nom' => 'DIOP', 'prenom' => 'Mohamed', 'login' => 'mohamed.diop@email.com', 'adresse' => 'Guédiawaye', 'telephone' => '786640014'],
            ['nom' => 'SY', 'prenom' => 'Khady', 'login' => 'khady.sy@email.com', 'adresse' => 'Mermoz', 'telephone' => '775548301'],
        ];

        foreach ($patientsData as $index => $data) {
            $patient = new Patient();
            $patient->setNom($data['nom']);
            $patient->setPrenom($data['prenom']);
            $patient->setLogin($data['login']);
            $patient->setMotDePasse('patient123');
            $patient->setAdresse($data['adresse']);
            $patient->setTelephone($data['telephone']);

            $manager->persist($patient);
            $this->addReference(self::PATIENT_REFERENCE . $index, $patient);
        }

        $manager->flush();
    }
}