<?php

namespace App\Controller;

use App\Entity\Sortie;
use App\Form\SortieType;
use App\Repository\EtatRepository;
use App\Repository\SortieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SortieController extends AbstractController
{
    #[Route('/sortie', name: 'app_sortie')]
    public function index(): Response
    {
        return $this->render('sortie/index.html.twig', [
            'controller_name' => 'SortieController',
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

}
