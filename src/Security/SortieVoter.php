<?php

namespace App\Security;

use App\Entity\Participant;
use App\Entity\Sortie;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;


//dès que tu extends voter, on doit implémenter les méthodes supports et voteOnAttribute
class SortieVoter extends Voter
{

    //constante pour l'action INSCRIPTION
    public const INSCRIPTION = "INSCRIPTION";
    public const DESINSCRIPTION = "DESINSCRIPTION";
    public const MODIFIER = "MODIFIER";
    public const ANNULER = "ANNULER";
    public const HISTORISEE = "HISTORISEE";

    private $authorizationChecker;

    public function __construct(AuthorizationCheckerInterface $authorizationChecker)
    {
        $this->authorizationChecker = $authorizationChecker;
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        //ce voter ne s'applique que pour l'inscription, la désinscription, la modification, sur l'entité sortie.
        return in_array($attribute, [self::INSCRIPTION, self::DESINSCRIPTION, self::MODIFIER,self::ANNULER, self::HISTORISEE]) && $subject instanceof Sortie;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $participant = $token->getUser();

        //si l'utilisateur n'est pas authentifié
        if(!$participant instanceof Participant) {
            return false;
        }

        // Vérification du rôle ROLE_USER
        if (!$this->authorizationChecker->isGranted('ROLE_USER')) {
            return false;
        }
        
        $sortie = $subject;

        switch ($attribute) {
            case self::INSCRIPTION:
                // Validation pour l'inscription
                if ($sortie->getParticipants()->contains($participant)) {
                    return false; // Déjà inscrit
                }

                if ($sortie->getParticipants()->count() >= $sortie->getNbInscriptionMax()) {
                    return false; // Sortie complète
                }

                if (new \DateTime() > $sortie->getDateLimiteInscription()) {
                    return false; // Date limite dépassée
                }

                if ($sortie->getEtat()->getLibelle() === 'Annulée') {
                    return false;// Si l'état de la sortie est annulée
                }

                return true;

            case self::DESINSCRIPTION:
                // Validation pour la désinscription
                if (!$sortie->getParticipants()->contains($participant)) {
                    return false; // Non inscrit
                }

                if (new \DateTime() > $sortie->getDateLimiteInscription()) {
                    return false; // Date limite dépassée
                }

                if ($sortie->getEtat()->getLibelle() === 'Annulée') {
                    return false;// Si l'état de la sortie est annulée
                }

                return true;

            case self::MODIFIER:
                // Validation pour la modification de la sortie
                if ($sortie->getEtat()->getLibelle() !== 'En création') {
                    return false;// Vérifie l'état de la sortie "En création"
                }

                if ($sortie->getOrganisateur()->getId() !== $participant->getId()) {
                    return false;// Vérifie que l'utilisateur connecté est l'organisateur de la sortie
                }

                return true;

            case self::ANNULER:
                // Validation pour l'annulation de la sortie

                if ($sortie->getOrganisateur()->getId() !== $participant->getId()) {
                    return false;// Vérifie que l'utilisateur connecté est l'organisateur de la sortie
                }

                if (new \DateTime() > $sortie->getDateHeureDebut()) {
                    return false; // Date de debut d'activité commencée
                }
                return true;

            case self::HISTORISEE:
                if($sortie->getEtat()->getLibelle() === 'Historisée'){
                    return false;
                }
                return true;


        }

        return false;
    }
}