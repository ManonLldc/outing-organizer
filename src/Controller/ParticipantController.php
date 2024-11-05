<?php

namespace App\Controller;

use App\Entity\Participant;
use App\Repository\ParticipantRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/participant', name: 'participant_')]
class ParticipantController extends AbstractController
{
    /**
     * Route pour afficher les détails d'un·e participant·e
     * @param $id
     * @param ParticipantRepository $participantRepo
     * @return RedirectResponse|Response
     */
    #[Route('/{id}', name: 'détails', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function voirDetailsParticipant($id, ParticipantRepository $participantRepo): RedirectResponse|Response
    {
        // Si l'id > 0, on recherche la personne en BDD
        if ($id > 0) {
            $participant = $participantRepo->find($id);

            // Si la personne a été trouvée, on affiche la page de détails
            if ($participant) {

                return $this->render('participant/details.html.twig', [
                    'participant' => $participant,
                ]);

            // Si la personne n'a pas été trouvée, on ajoute un message d'erreur
            } else {
                $this->addFlash('error', 'Cette personne n\'a pas été trouvée, désolé');
            }
        }

        // TODO : Définir la redirection !
        // S'il y a eu une erreur on redirige
        return $this->redirectToRoute('app_sorties');
    }
}
