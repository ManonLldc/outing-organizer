<?php

namespace App\Controller;


use App\Entity\Sortie;
use App\Form\AnnulationSortieType;
use App\Form\RechercheSortiesType;
use App\Form\SortieRechercher;
use App\Repository\SortieRepository;
use App\Form\SortieType;
use App\Repository\EtatRepository;
use App\Security\SortieVoter;
use App\Service\SortieService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\User\UserInterface;

class SortieController extends AbstractController
{

    //injection de dépendance
    private SortieService $sortieService;

    public function __construct(SortieService $sortieService)
    {
        $this->sortieService = $sortieService;
    }

    /**
     * Affiche la liste des sorties en fonction des filtres sélectionnés.
     * Cette route accepte les méthodes GET et POST.
     *
     * @Route("/", name="app_sorties", methods={"GET","POST"})
     *
     * @param Request $request La requête HTTP contenant les filtres de recherche.
     * @param SortieRepository $sortieRepository Le repository permettant de récupérer les sorties.
     * @param UserInterface $user L'utilisateur actuellement connecté.
     *
     * @return Response La réponse contenant la vue des sorties filtrées.
     */
    #[Route('/', name: 'app_sorties', methods: ['GET','POST'])]
    public function index(Request $request, SortieRepository $sortieRepository, UserInterface $user): Response
    {
        $this->sortieService->mettreAJourEtatSorties();

        $sortiesRechercher = new SortieRechercher();
        $sortiesRechercher->setCampus($user->getCampus());


        $rechercheSortieForm = $this->createForm(RechercheSortiesType::class, $sortiesRechercher);
        $rechercheSortieForm->handleRequest($request);

        $sorties = $sortieRepository->rechercherSortieParFiltre($sortiesRechercher, $this->getUser());

            return $this->render('sortie/index.html.twig', [
                'rechercheForm' => $rechercheSortieForm,
                'sorties' => $sorties,

            ]);
    }

    /**
     * Route pour création ou modification d'une sortie
     * @param int|null $id
     * @param Request $request
     * @param EntityManagerInterface $em
     * @param SortieRepository $sortieRepository
     * @param EtatRepository $etatRepository
     * @return Response|RedirectResponse
     */
    #[Route('/sortie/{id<\d+>?}', name: 'app_sortie_modifier', methods: ['GET', 'POST'])]
    public function creerModifierSortie(?int $id, Request $request, EntityManagerInterface $em, SortieRepository $sortieRepository, EtatRepository $etatRepository): Response|RedirectResponse
    {
        // Si on ne passe pas d'id, on crée une nouvelle sortie
        if (!$id) {

            $sortie = new Sortie();

            // Ajout des valeurs par défaut
            $sortie->setOrganisateur($this->getUser());
            $sortie->setCampus($this->getUser()->getCampus());
            $sortie->addParticipant($this->getUser());

            // Création du formulaire vide
            $sortieForm = $this->createForm(SortieType::class, $sortie)
                // Astuce crado pour que le bouton ne soit pas affiché (problèmes d'affichage si géré dans Twig)
                ->add('boutonSuppression', SubmitType::class, [
                    'label' => 'Supprimer le brouillon',
                    // On ajoute des attributs HTML
                    'attr' => [
                        'hidden' => true,
                        'class' => 'btn-warning',
                        'onclick' => 'return confirm("Voulez-vous supprimer ce brouillon ?")',
                    ],
                ]);

        // Sinon, on cherche à modifier la sortie
        } else {

            $sortie = $sortieRepository->find($id);

            // Si ça ne correspond pas aux contraintes du Voter, on redirige vers la page d'accueil
            if ((!$this->isGranted(SortieVoter::MODIFIER, $sortie))) {

                return $this->redirectToRoute('app_sorties');
            }

            // Si les contraintes sont respectées, on rend le formulaire pré-rempli avec le bouton de suppression
            $sortieForm = $this->createForm(SortieType::class, $sortie)
                ->add('boutonSuppression', SubmitType::class, [
                    'label' => 'Supprimer le brouillon',
                    'attr' => [
                        'class' => 'btn-warning',
                        'onclick' => 'return confirm("Voulez-vous supprimer ce brouillon ?")',
                    ],
                ]);
        }

        $sortieForm->handleRequest($request);

        // Si le formulaire est soumis et a passé la validation
        if ($sortieForm->isSubmitted() && $sortieForm->isValid()) {

            // Si le bouton "Supprimer" a été cliqué, on supprime la sortie en BDD
            if ($sortieForm->get('boutonSuppression')->isClicked()) {

                $em->remove($sortie);

                $this->addFlash('warning', 'Le brouillon a été supprimé !');

            } else {

                // Si le bouton "Enregistrer" a été cliqué, on ajoute l'état "En création" et on garde les modifications
                if ($sortieForm->get('boutonEnregistrer')->isClicked()) {
                    $sortie->setEtat($etatRepository->findOneBy(['libelle' => 'En création']));

                    $this->addFlash('success', 'Le brouillon a été enregistré !');

                    // Si le bouton "Publier" a été cliqué, on ajoute l'état "Ouvert" et on garde les modifications
                } elseif ($sortieForm->get('boutonPublier')->isClicked()) {
                    $sortie->setEtat($etatRepository->findOneBy(['libelle' => 'Ouvert']));

                    $this->addFlash('success', 'La sortie a été publiée !');

                }

                $em->persist($sortie);
            }

            $em->flush();
            return $this->redirectToRoute('app_sorties');
        }

        return $this->render('sortie/creer-modifier.html.twig', [
            'sortieForm' => $sortieForm,
        ]);
    }

    #[Route('/sortie/{id}/details', name: 'app_sortie_detail', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function detailSortie(int $id, SortieRepository $sortieRepository): Response
    {
        $sortie = $sortieRepository->find($id);
        if (!($this->isGranted(SortieVoter::HISTORISEE, $sortie))) {

            return $this->redirectToRoute('app_sorties');
        }

        if (!$sortie) {
            throw $this->createNotFoundException('La sortie n\'existe pas');
        }

        return $this->render('sortie/details.html.twig', [
            'sortie' => $sortie,
        ]);


    }

//  Controller pour la suppression des sorties en cours
    #[Route('/sortie/{id}/supprimer', name: 'app_sortie_supprimer', requirements: ['id' => '\d+'], methods: ['GET','POST'])]
    public function supprimerSortie(Sortie $sortie, EtatRepository $etat ,EntityManagerInterface $entityManager,Request $request): Response
    {

        if (($this->isGranted(SortieVoter::ANNULER, $sortie))) {
            $formAnnulationSortie = $this->createForm(AnnulationSortieType::class, $sortie);
            $formAnnulationSortie->handleRequest($request);

            if ($formAnnulationSortie->isSubmitted()) {

                $sortie->setEtat($etat->findOneBy(['libelle' => 'Annulée']));

                $sortie->setInfosSortie($sortie->getInfosSortie());
                $entityManager->persist($sortie);
                $entityManager->flush();
                $this->addFlash("success", "La sortie a été annulée");

                return $this->redirectToRoute('app_sorties');
            }


            return $this->render('sortie/annulation.html.twig', [
                'formAnnulationSortie' => $formAnnulationSortie
            ]);

        }

        return $this->redirectToRoute('app_sorties');
    }
    #[Route('/mesProchainesSorties', name: 'mes-sorties', methods: ['GET','POST'])]
    public function mesProchainesSorties(SortieRepository $sortieRepository, UserInterface $user): Response
    {
        $sorties = $sortieRepository->rechercherParUtilisateur($user);

        return $this->render('sortie/mes-sorties.html.twig', [
            'sorties'=>$sorties
        ]);
    }

}
