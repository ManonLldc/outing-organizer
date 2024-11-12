<?php

namespace App\Controller;


use App\Entity\Sortie;
use App\Form\AnnulationSortieType;
use App\Form\RechercheSortiesType;
use App\Form\SortieRechercher;
use App\Repository\SortieRepository;
use App\Form\SortieType;
use App\Repository\EtatRepository;
use App\Security\SortieDesinscriptionVoter;
use App\Security\SortieInscriptionVoter;
use App\Security\SortieModifVoter;
use App\Service\SortieService;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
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

    #[Route('/', name: 'app_sorties')]
    public function index(Request $request, SortieRepository $sortieRepository, UserInterface $user): Response
    {
        $this->sortieService->mettreAJourEtatSorties();

        $sortiesRechercher = new SortieRechercher();

        $rechercheSortieForm = $this->createForm(RechercheSortiesType::class, $sortiesRechercher);
        $rechercheSortieForm->handleRequest($request);
        $sortiesParCampusUtilisateur = $sortieRepository->rechercherParCampusUtilisateur($this->getUser());



        if ($rechercheSortieForm->isSubmitted()) {

            $sorties = $sortieRepository->rechercherSortieParFiltre($sortiesRechercher, $this->getUser());


            return $this->render('sortie/index.html.twig', [
                'rechercheForm' => $rechercheSortieForm,
                'sorties' => $sorties,

            ]);
        }


        return $this->render('sortie/index.html.twig', [
            'rechercheForm' => $rechercheSortieForm,
            'sortiesParCampusUtilisateur' => $sortiesParCampusUtilisateur,
        ]);
    }

    #[Route('/sortie/creer', name: 'app_sortie_creer', methods: ['GET', 'POST'])]
    public function creerSortie(Request $request, EntityManagerInterface $em, EtatRepository $etatRepository): Response
    {
        $sortie = new Sortie();

        // Ajout des valeurs par défaut
        $sortie->setOrganisateur($this->getUser());
        $sortie->setCampus($this->getUser()->getCampus());

        $etatParDefaut = $etatRepository->find(1);
        if ($etatParDefaut) {
            $sortie->setEtat($etatParDefaut);
        }
        $sortieForm = $this->createForm(SortieType::class, $sortie);
        $sortieForm->handleRequest($request);

        if ($sortieForm->isSubmitted() && $sortieForm->isValid()) {

            if ($sortieForm->get('boutonEnregistrer')->isClicked()) {
                $sortie->setEtat($etatRepository->findOneBy(['libelle' => 'En création']));

            } elseif ($sortieForm->get('boutonPublier')->isClicked()) {
                $sortie->setEtat($etatRepository->findOneBy(['libelle' => 'Ouvert']));

            }

            $em->persist($sortie);
            $em->flush();
            $this->addFlash('success', 'La sortie a été créée !');
            return $this->redirectToRoute('app_sorties');

        }

        return $this->render('sortie/creer.html.twig', [
            'sortieForm' => $sortieForm,
        ]);
    }

    #[Route('/sortie/{id}', name: 'app_sortie_detail', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function detailSortie(int $id, SortieRepository $sortieRepository): Response
    {
        $sortie = $sortieRepository->find($id);

        if (!$sortie) {
            throw $this->createNotFoundException('La sortie n\'existe pas');
        }

        return $this->render('sortie/details.html.twig', [
            'sortie' => $sortie,
        ]);


    }

    /**
     * Route qui permet de modifier / supprimer un brouillon en cours de création
     *
     * @param int $id
     * @param EntityManagerInterface $em
     * @param SortieRepository $sortieRepository
     * @param EtatRepository $etatRepository
     * @param Request $requeteHTTP
     * @return Response
     */
    #[Route('sortie/modifier/{id}', name: 'app_sortie_modifier', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function modifierSortie(int $id, EntityManagerInterface $em, SortieRepository $sortieRepository, EtatRepository $etatRepository, Request $requeteHTTP): Response
    {
        // Si l'id est positif, on recherche la sortie en BDD
        if ($id > 0) {
            $sortie = $sortieRepository->find($id);

            //si correspond aux contraintes du voter
            if (($this->isGranted(SortieModifVoter::MODIFIER, $sortie))) {

                // On génère le formulaire pré-rempli avec les données de la sortie et on y ajoute un bouton de suppression
                $formSortie = $this->createForm(SortieType::class, $sortie)
                    ->add('boutonSuppression', SubmitType::class, [
                        'label' => 'Supprimer le brouillon',
                        // On ajoute des attributs HTML
                        'attr' => [
                            'class' => 'btn-warning',
                            'onclick' => 'confirm("Voulez-vous supprimer ce brouillon ?")',
                        ],
                    ]);

                // On récupère les infos de la requête et on mappe dans '$sortie'
                $formSortie->handleRequest($requeteHTTP);

                // Si le formulaire est soumis et a passé la validation
                if ($formSortie->isSubmitted() && $formSortie->isValid()) {

                    // Si le bouton "Supprimer" a été cliqué, on supprime la sortie en BDD
                    if ($formSortie->get('boutonSuppression')->isClicked()) {

                        $em->remove($sortie);

                        $this->addFlash('warning', 'La sortie a été annulée !');

                    } else {

                        // Si le bouton "Enregistrer" a été cliqué, on ajoute l'état "En création" et on garde les modifications
                        if ($formSortie->get('boutonEnregistrer')->isClicked()) {
                            $sortie->setEtat($etatRepository->findOneBy(['libelle' => 'En création']));

                            $this->addFlash('success', 'La sortie a été mise à jour !');

                            // Si le bouton "Publier" a été cliqué, on ajoute l'état "Ouvert" et on garde les modifications
                        } elseif ($formSortie->get('boutonPublier')->isClicked()) {
                            $sortie->setEtat($etatRepository->findOneBy(['libelle' => 'Ouvert']));

                            $this->addFlash('success', 'La sortie a été publiée !');

                        }

                        $em->persist($sortie);
                    }

                    $em->flush();
                    return $this->redirectToRoute('app_sorties');
                }

                // Si le formulaire n'a pas été soumis, ou qu'il y a des erreurs, on retourne le formulaire à la vue
                return $this->render('sortie/modifier.html.twig', [
                    'formSortie' => $formSortie,
                ]);
            }
        }

        // Si la sortie n'a pas pu être trouvée ou si la modification n'est pas autorisée, on redirige vers la page de détails
        return $this->redirectToRoute('app_sorties');
    }

    #[Route('/sortie/{id}/inscription', name: 'app_sortie_inscription', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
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


    #[Route('/sortie/{id}/desinscription', name: 'app_sortie_desinscription', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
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
//  Controller pour la suppression des sorties en cours
    #[Route('/sortie/{id}/supprimer', name: 'app_sortie_supprimer', requirements: ['id' => '\d+'], methods: ['GET','POST'])]
    public function supprimerSortie(Sortie $sortie, EtatRepository $etat ,EntityManagerInterface $entityManager,Request $request): Response
    {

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
            'formAnnulationSortie'=>$formAnnulationSortie
        ]);

    }

}
