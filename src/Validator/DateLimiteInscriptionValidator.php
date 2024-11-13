<?php
// src/Validator/DateLimiteInscriptionValidator.php
namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use App\Entity\Sortie;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class DateLimiteInscriptionValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        dump('validateur appelé');
        // Vérifiez que la contrainte est bien de type DateLimiteInscription
        if (!$constraint instanceof DateLimiteInscription) {
            throw new UnexpectedTypeException($constraint, DateLimiteInscription::class);
        }

        // Vérifiez que l'objet est bien une instance de Sortie
        if (!$value instanceof Sortie) {
            return;
        }

        // Vérifiez que les deux dates sont définies
        $dateLimite = $value->getDateLimiteInscription();
        $dateDebut = $value->getDateHeureDebut();

        if ($dateLimite && $dateDebut) {
            // Si la date limite d'inscription est postérieure ou égale à la date de début
            if ($dateLimite >= $dateDebut) {
                // Ajoutez une violation de validation
                $this->context->buildViolation($constraint->message)
                    ->atPath('dateLimiteInscription')
                    ->addViolation();
            }
        }
    }
}




