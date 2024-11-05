<?php

namespace App\Controller;

use App\Entity\Participant;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/participant', name: 'participant_')]
class ParticipantController extends AbstractController
{
    #[Route('/{id}', name: 'détails', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function voirDetailsParticipant($id, Participant $participant): Response
    {
        if (!$participant->getPseudo()) {
            throw $this->createNotFoundException('Cette personne n\'a pas été trouvée, désolé !');

            // TODO : Définir la redirection !
            $this->redirectToRoute('app_login');
        }

        return $this->render('participant/details.html.twig', [
            'participant' => $participant,
        ]);
    }
}
