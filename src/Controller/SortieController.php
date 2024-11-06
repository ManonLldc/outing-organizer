<?php

namespace App\Controller;


use App\Entity\Sortie;
use App\Form\RechercheSortiesType;
use App\Form\SortieRechercher;
use App\Repository\SortieRepository;
use App\Form\SortieType;
use App\Repository\EtatRepository;
use App\Service\SortieService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SortieController extends AbstractController
{

    //injection de dépendance
    private SortieService $sortieService;

    public function __construct(SortieService $sortieService)
    {
        $this->sortieService = $sortieService;
    }

    #[Route('/sorties', name: 'app_sorties')]
    public function index(Request $request, SortieRepository $sortieRepository): Response
    {
        $sortiesRechercher = new SortieRechercher();

        $rechercheSortieForm = $this->createForm(RechercheSortiesType::class, $sortiesRechercher);
        $rechercheSortieForm->handleRequest($request);


        dump($rechercheSortieForm->isSubmitted());
        if($rechercheSortieForm->isSubmitted()){

//              Les filtres ne sont pas encore codés
//            $sorties = $sortieRepository->rechercherSortieParFiltre($sortiesRechercher);
                $sorties = $sortieRepository->findAll();

            return $this->render('sortie/index.html.twig',[
                'rechercheForm' => $rechercheSortieForm,
                'sorties' => $sorties,

            ]);
        }


        return $this->render('sortie/index.html.twig',[
            'rechercheForm' => $rechercheSortieForm,
        ]);
    }

    #[Route('/sortie/creer', name: 'app_sortie_creer', methods: ['GET', 'POST'])]
    public function creerSortie(Request $request, EntityManagerInterface $em, EtatRepository $etatRepository): Response
    {
        $sortie = new Sortie();
        $sortie->setOrganisateur($this->getUser());

        $etatParDefaut = $etatRepository->find(1);
        if ($etatParDefaut) {
            $sortie->setEtat($etatParDefaut);
        }
        $sortieForm = $this->createForm(SortieType::class, $sortie);
        $sortieForm->handleRequest($request);

        if ($sortieForm->isSubmitted() && $sortieForm->isValid()) {
            $em->persist($sortie);
            $em->flush();
            $this->addFlash('success','sortie créée !');
            return $this->redirectToRoute('app_sortie');

        }

        return $this->render('sortie/creer.html.twig', [
            'sortieForm' => $sortieForm,
        ]);
    }

        #[Route('/sortie/{id}', name: 'app_sortie_detail',requirements:['id'=>'\d+'], methods: ['GET'])]
    public function detailSortie(int $id, SortieRepository $sortieRepository): Response
        {
            $sortie=$sortieRepository->find($id);

            if(!$sortie){
                throw $this->createNotFoundException('La sortie n\'existe pas');
            }

            return $this->render('sortie/details.html.twig', [
                'sortie' => $sortie,
            ]);


        }

    #[Route('/sortie/{id}/inscription', name: 'app_sortie_inscription',requirements:['id'=>'\d+'], methods: ['GET','POST'])]
    public function inscription(int $id, SortieRepository $sortieRepository,EntityManagerInterface $em): Response
    {
        $sortie=$sortieRepository->find($id);

        if(!$sortie){
            throw $this->createNotFoundException('La sortie n\'existe pas');
        }

        //récuperation de l'utilisateur
        $participantInscrit=$this->getUser();

        //appel du service
        $inscriptionReussie = $this->sortieService->inscrireParticipant($sortie,$participantInscrit,$em,$sortieRepository);

        if (!$inscriptionReussie) {
            $this->addFlash('error', 'Impossible de vous inscrire à cette sortie.');
            return $this->redirectToRoute('app_sortie_detail', ['id' => $id]);
        }

        $this->addFlash('success', 'Vous êtes bien inscrit à la sortie !');
        return $this->redirectToRoute('app_sortie_detail', ['id' => $id]);
    }


}
