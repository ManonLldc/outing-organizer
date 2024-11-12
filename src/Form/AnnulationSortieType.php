<?php

namespace App\Form;

use App\Entity\Campus;
use App\Entity\Etat;
use App\Entity\Lieu;
use App\Entity\Participant;
use App\Entity\Sortie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AnnulationSortieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'disabled' => true,
            ])
            ->add('dateHeureDebut', null, [
                'widget' => 'single_text',
                'disabled' => true,

            ])
//            ->add('duree', TextType::class, [
//                'disabled' => true,
//            ])
//            ->add('dateLimiteInscription', null, [
//                'widget' => 'single_text',
//
//            ])
//            ->add('nbInscriptionMax')
            ->add('infosSortie',TextareaType::class, [
                'label' => 'Motif',
            ])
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
                'choice_label' => 'id',
                'disabled' => true,
            ])
            ->add('lieu', EntityType::class, [
                'class' => Lieu::class,
                'choice_label' => 'id',
                'disabled' => true,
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
