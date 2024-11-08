<?php

namespace App\Controller;

use App\Entity\Participant;
use App\Form\ParticipantType;
use App\Repository\ParticipantRepository;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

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
    public function voirDetailsParticipant(int $id, ParticipantRepository $participantRepo): RedirectResponse|Response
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

    /**
     * Route pour l'affichage et le traitement du formulaire de modification de profil
     * @param Request $requeteHTTP
     * @param EntityManagerInterface $em
     * @param UserPasswordHasherInterface $userPasswordHasher
     * @return Response|RedirectResponse
     */
    #[Route('/edition', name: 'modifier', methods: ['GET', 'POST'])]
    public function modifierProfil(Request $requeteHTTP, EntityManagerInterface $em, UserPasswordHasherInterface $userPasswordHasher, SluggerInterface $slugger,
                                   #[Autowire('%kernel.project_dir%/public/uploads/images')] string $imagesDirectory
    ): Response|RedirectResponse
    {
        // Si l'utilisateur·ice n'est pas connecté·e, on redirige vers la page de login
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        // On crée un objet contenant les infos de l'utilisateur·ice
        $utilisateur = $this->getUser();

        // On génère le formulaire pré-rempli avec les données de l'utilisateur·ice courant·e
        $formUtilisateur = $this->createForm(ParticipantType::class, $utilisateur);

        // On récupère les infos de la requête et on mappe dans '$utilisateur'
        $formUtilisateur->handleRequest($requeteHTTP);

        if ($formUtilisateur->isSubmitted() && $formUtilisateur->isValid()) {


            //traitement de l'image
            $imageFile = $formUtilisateur->get('image')->getData();
            //si une image a été récupérée
            if ($imageFile) {

                $originalFileName = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);

                // On retire les caractères spéciaux
                $safeFileName = $slugger->slug($originalFileName);

                // On ajoute un identifiant unique au nom du fichier
                $safeFileName .= '-' . uniqid() . '.' . $imageFile->guessExtension();


                try {
                    $imageFile->move($imagesDirectory, $safeFileName);
                    $utilisateur->setImage($safeFileName);

                } catch (FileException $e) {
                    $e->getMessage();
                }
            }

            // On récupère la valeur du champ 'MotDePasseClair'
            $motDePasseClair = $formUtilisateur->get('MotDePasseClair')->getData();

            // Si l'utilisateur·ice a saisi un nouveau mot de passe
            if ($motDePasseClair) {

                // On chiffre le mot de passe et on l'enregistre dans l'objet 'utilisateur'
                $utilisateur->setPassword($userPasswordHasher->hashPassword($utilisateur, $motDePasseClair));
                // TODO : Mettre en place des contraintes pour le mot de passe
            }

            // On essaye de faire les modifications en base de données
            try {

                // On indique à l'ORM qui devra sauvegarder les données de l'utilisateur·ice
                $em->persist($utilisateur);
                // On dit à l'ORM d'exécuter la transaction
                $em->flush();

                // On ajoute un message temporaire
                $this->addFlash('success', 'Votre profil a bien été modifié !');

                // Si tout va bien, on retourne à la liste des sorties
                return $this->redirectToRoute('app_sorties');

            } catch (ORMException $e) {
                dump($e->getMessage());
                $this->addFlash('error', 'Désolé, une erreur s\'est produite :/'());

            }
        }

            // Si le formulaire n'a pas été soumis, ou qu'il y a des erreurs, on retourne le formulaire à la vue
            return $this->render('participant/modifier.html.twig', [
                'formUtilisateur' => $formUtilisateur,
            ]);
        }

    }



