<?php

namespace App\Security;

use App\Entity\Participant;
use App\Entity\Sortie;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;


//dès que tu extends voter, on doit implémenter les méthodes supports et voteOnAttribute
class SortieInscriptionVoter extends Voter
{

    //constante pour l'action INSCRIPTION
    public const INSCRIPTION = "INSCRIPTION";
    private $authorizationChecker;

    public function __construct(AuthorizationCheckerInterface $authorizationChecker)
    {
        $this->authorizationChecker = $authorizationChecker;
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        //ce voter ne s'applique que pour l'inscription et sur l'entité sortie.
        return $attribute === self::INSCRIPTION && $subject instanceof Sortie;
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

        //les contraintes de validations
        //participant déjà inscrit
        if($sortie->getParticipants()->contains($participant)){
            return false;
        }

        //sortie complete
        if ($sortie->getParticipants()->count() >= $sortie->getNbInscriptionMax()) {
            return false;
        }

        //inscription passée
        if (new \DateTime() > $sortie->getDateLimiteInscription()) {
            return false;
        }

        return true;
    }
}