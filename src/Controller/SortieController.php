<?php

namespace App\Controller;


use App\Entity\Sortie;
use App\Form\RechercheSortiesType;
use App\Form\SortieRechercher;
use App\Repository\SortieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SortieController extends AbstractController
{
    #[Route('/sorties', name: 'app_sorties')]
    public function index(Request $request, SortieRepository $sortieRepository): Response
    {
        $sortiesRechercher = new SortieRechercher();

        $rechercheSortieForm = $this->createForm(RechercheSortiesType::class, $sortiesRechercher);
        $rechercheSortieForm->handleRequest($request);


            dump($rechercheSortieForm->isSubmitted());
        if($rechercheSortieForm->isSubmitted()){

            $sorties = $sortieRepository->rechercherSortieParFiltre($sortiesRechercher);


            return $this->render('sortie/index.html.twig',[
                'rechercheForm' => $rechercheSortieForm,
                'sorties' => $sorties,

            ]);
        }


        return $this->render('sortie/index.html.twig',[
            'rechercheForm' => $rechercheSortieForm,
        ]);
    }
}
