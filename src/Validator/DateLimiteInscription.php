<?php
// src/Validator/DateLimiteInscription.php
namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class DateLimiteInscription extends Constraint
{
    public string $message = 'La date limite d\'inscription doit être antérieure à la date de début.';

    public function getTargets()
    {
        return self::CLASS_CONSTRAINT; // Cela permet d'appliquer la contrainte à la classe
    }

    public function validatedBy(): string
    {
        return  DateLimiteInscriptionValidator::class; // Le validateur associé
    }
}

