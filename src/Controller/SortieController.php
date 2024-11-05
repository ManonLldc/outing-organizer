<?php

namespace App\Controller;


use App\Entity\Sortie;
use App\Form\RechercheSortiesType;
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
        $sortie = new Sortie();
        $rechercheForm = $this->createForm(RechercheSortiesType::class, $sortie);
        $rechercheForm->handleRequest($request);

        if($rechercheForm->isSubmitted() && $rechercheForm->isValid()){
            $sortie = $sortieRepository->findAll();

            $this->redirect('sortie/index.html.twig');
        }


        return $this->render('sortie/index.html.twig',[
            'rechercheForm' => $rechercheForm->createView(),
        ]);
    }
}
