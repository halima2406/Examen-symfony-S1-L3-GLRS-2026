<?php

namespace App\Controller;

use App\Entity\DemandeRendezVous;
use App\Enum\StatutDemande;
use App\Repository\DemandeRendezVousRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/secretaire')]
class SecretaireController extends AbstractController
{
    #[Route('/validation', name: 'app_validation_rdv')]
    public function validationRdv(DemandeRendezVousRepository $repository): Response
    {
        $demandes = $repository->findAll();

        return $this->render('secretaire/validation.html.twig', [
            'demandes' => $demandes,
        ]);
    }

    #[Route('/valider/{id}', name: 'app_valider_rdv')]
    public function valider(DemandeRendezVous $demande, EntityManagerInterface $em): Response
    {
        $demande->setStatut(StatutDemande::VALIDEE);
        $em->flush();

        $this->addFlash('success', 'Le rendez-vous a été validé !');
        return $this->redirectToRoute('app_validation_rdv');
    }

    #[Route('/en-attente/{id}', name: 'app_en_attente_rdv')]
    public function enAttente(DemandeRendezVous $demande, EntityManagerInterface $em): Response
    {
        $demande->setStatut(StatutDemande::EN_ATTENTE);
        $em->flush();

        $this->addFlash('info', 'Le rendez-vous est remis en attente.');
        return $this->redirectToRoute('app_validation_rdv');
    }

    #[Route('/refuser/{id}', name: 'app_refuser_rdv')]
    public function refuser(DemandeRendezVous $demande, EntityManagerInterface $em): Response
    {
        $demande->setStatut(StatutDemande::REFUSEE);
        $em->flush();

        $this->addFlash('warning', 'Le rendez-vous a été refusé.');
        return $this->redirectToRoute('app_validation_rdv');
    }
}
