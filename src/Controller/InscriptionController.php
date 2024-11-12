<?php

namespace App\Controller;


use App\Repository\SortieRepository;

use App\Security\SortieDesinscriptionVoter;
use App\Security\SortieInscriptionVoter;
use App\Service\SortieService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sortie', name: 'app_sortie_')]
class InscriptionController extends AbstractController
{

    //injection de dépendance
    private SortieService $sortieService;

    public function __construct(SortieService $sortieService)
    {
        $this->sortieService = $sortieService;
    }

    #[Route('/{id}/inscription', name: 'inscription', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function inscription(int $id, SortieRepository $sortieRepository, EntityManagerInterface $em): Response
    {
        $sortie = $sortieRepository->find($id);

        if (!$sortie) {
            throw $this->createNotFoundException('La sortie n\'existe pas');
        }

        // Si l'utilisateur est autorisé à s'inscrire à la sortie
        if ($this->isGranted(SortieInscriptionVoter::INSCRIPTION, $sortie)) {
            $participant = $this->getUser();
            $sortie->addParticipant($participant);

            $em->persist($sortie);
            $em->flush();

            $this->addFlash('success', 'Vous êtes bien inscrit à la sortie !');
        } else {
            // Si l'utilisateur n'a pas les droits, on affiche un message d'erreur
            $this->addFlash('error', 'Impossible de vous inscrire à cette sortie.');
        }

        //redirection
        return $this->redirectToRoute('app_sortie_detail', ['id' => $id]);
    }


    #[Route('/{id}/desinscription', name: 'desinscription', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function desinscription(int $id, SortieRepository $sortieRepository, EntityManagerInterface $em): Response
    {
        $sortie = $sortieRepository->find($id);

        if (!$sortie) {
            throw $this->createNotFoundException('La sortie n\'existe pas');
        }

        // Si l'utilisateur est autorisé à se désinscrire de la sortie
        if ($this->isGranted(SortieDesinscriptionVoter::DESINSCRIPTION, $sortie)) {
            $participant = $this->getUser();
            $sortie->removeParticipant($participant);

            $em->persist($sortie);
            $em->flush();

            $this->addFlash('success', 'Vous êtes bien désinscrit de la sortie !');
        } else {
            // Si l'utilisateur n'a pas les droits, on affiche un message d'erreur
            $this->addFlash('error', 'Impossible de vous désinscrire de cette sortie.');
        }

        //redirection
        return $this->redirectToRoute('app_sortie_detail', ['id' => $id]);
    }

}
