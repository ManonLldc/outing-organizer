<?php

namespace App\Service;

use App\Entity\Participant;
use App\Entity\Sortie;
use App\Repository\SortieRepository;
use Doctrine\ORM\EntityManagerInterface;


class SortieService
{


//    public function inscrireParticipant(Sortie $sortie,Participant $participant, EntityManagerInterface $em,SortieRepository $sortieRepository): bool
//    {
//        //participant déjà inscrit
//        if($sortie->getParticipants()->contains($participant)){
//            return false;
//        }
//
//        //sortie complete
//           if ($sortie->getParticipants()->count() >= $sortie->getNbInscriptionMax()) {
//            return false;
//          }
//
//        //inscription passée
//           if (new \DateTime() > $sortie->getDateLimiteInscription()) {
//             return false;
//         }
//
//        $sortie->addParticipant($participant);
//
//        $em->persist($sortie);
//        $em->flush();
//
//        return true;
//    }

}