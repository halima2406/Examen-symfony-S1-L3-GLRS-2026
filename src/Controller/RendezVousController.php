<?php

namespace App\Controller;

use App\Entity\DemandeRendezVous;
use App\Entity\Patient;
use App\Enum\Specialite;
use App\Enum\TypePrestation;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RendezVousController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig');
    }

    #[Route('/enregistrer-rdv', name: 'app_enregistrer_rdv')]
    public function enregistrerRdv(
        Request $request, 
        EntityManagerInterface $em,
        PatientRepository $patientRepository
    ): Response {
       
        $patient = $patientRepository->findOneBy(['prenom' => 'Halima Leina']);
        
        if (!$patient) {
           
            $patient = $patientRepository->findAll()[0] ?? null;
        }

        $typesPrestations = TypePrestation::cases();
        $specialites = Specialite::cases();

        
        if ($request->isMethod('POST')) {
            $demande = new DemandeRendezVous();
            
            
            $typePrestation = TypePrestation::from($request->request->get('type_prestation'));
            $specialite = Specialite::from($request->request->get('specialite'));
            $dateStr = $request->request->get('date_rdv');
            
            $demande->setTypePrestation($typePrestation);
            $demande->setSpecialite($specialite);
            $demande->setDateRendezVous(new \DateTime($dateStr));
            $demande->setPatient($patient);
            
            $em->persist($demande);
            $em->flush();

            $this->addFlash('success', 'Votre demande de rendez-vous a été enregistrée avec succès !');
            return $this->redirectToRoute('app_enregistrer_rdv');
        }

        return $this->render('rendez_vous/enregistrer.html.twig', [
            'patient' => $patient,
            'types_prestations' => $typesPrestations,
            'specialites' => $specialites,
        ]);
    }
}
