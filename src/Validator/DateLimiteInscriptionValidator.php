<?php
// src/Validator/DateLimiteInscriptionValidator.php
namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use App\Entity\Sortie;

class DateLimiteInscriptionValidator extends ConstraintValidator
{
    public function validate($sortie, Constraint $constraint)
    {
        /* @var $constraint DateLimiteInscription */

        if (!$sortie instanceof Sortie) {
            return;
        }

        if ($sortie->getDateLimiteInscription() && $sortie->getDateHeureDebut()) {
            if ($sortie->getDateLimiteInscription() > $sortie->getDateHeureDebut()) {
                $this->context->buildViolation($constraint->message)
                    ->atPath('dateLimiteInscription')
                    ->addViolation();
            }
        }
    }
}

