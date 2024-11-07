<?php

namespace App\Security;

use App\Entity\Participant;
use App\Entity\Sortie;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class SortieModifVoter extends Voter
{

    //constante pour l'action INSCRIPTION
    public const MODIFIER = "MODIFIER";
    private $authorizationChecker;

    public function __construct(AuthorizationCheckerInterface $authorizationChecker)
    {
        $this->authorizationChecker = $authorizationChecker;
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        //ce voter ne s'applique que pour la modification et sur l'entité sortie.
        return $attribute === self::MODIFIER && $subject instanceof Sortie;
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

        // Vérifier l'état de la sortie "En création"
        if ($sortie->getEtat()->getLibelle() !== 'En création') {
            return false;
        }

        // Vérifie que l'utilisateur connecté est l'organisateur de la sortie
        if ($sortie->getOrganisateur()->getId() !== $participant->getId()) {
            return false;
        }

        // Si toutes les conditions sont ok, on retourne true
        return true;
    }

}