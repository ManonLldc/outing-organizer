<?php

namespace App\Form;

use App\Entity\Campus;
use App\Entity\Etat;
use App\Entity\Lieu;
use App\Entity\Sortie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Date;

class RechercheSortiesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', \Symfony\Component\Form\Extension\Core\Type\TextType::class, [
                'label' => 'Le nom contient :',
            ])

            ->add('dateHeureDebut', null, [
                'widget' => 'single_text',
                'label'=>'Entre'
            ])
//            ->add('duree')
            ->add('dateLimiteInscription', null, [
                'widget' => 'single_text',
                'label'=>'et'
            ])
            ->add('nbInscriptionMax')
//            ->add('infosSortie')
//            ->add('participants', EntityType::class, [
//                'class' => Participant::class,
//                'choice_label' => 'id',
//                'multiple' => true,
//            ])
//            ->add('organisateur', EntityType::class, [
//                'class' => Participant::class,
//                'choice_label' => 'id',
//            ])
            ->add('campus', EntityType::class, [
                'class' => Campus::class,
                'choice_label' => 'nom',
            ])
            ->add('lieu', EntityType::class, [
                'class' => Lieu::class,
                'choice_label' => 'nom',
            ])

//            ->add('etat', EntityType::class, [
//                'class' => Etat::class,
//                'choice_label' => 'id',
//            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Sortie::class,
        ]);
    }
}
