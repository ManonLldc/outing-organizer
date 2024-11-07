<?php

namespace App\Form;

use App\Entity\Campus;
use App\Entity\Lieu;
use App\Entity\Sortie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SortieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la sortie : ',
                'required' => false,
            ])
            ->add('dateHeureDebut', DateType::class, [
                'label' => 'Date et heure de la sortie : ',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('dateLimiteInscription', DateType::class, [
                'label' => 'Date limite d\'inscription : ',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('nbInscriptionMax', TextType::class, [
                'label' => 'Nombre de places : ',
                'required' => false,
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Durée (en minutes) : ',
                'required' => false,
            ])
            ->add('infosSortie', TextareaType::class, [
                'label' => 'Description et infos : ',
                'required' => false,
            ])
            ->add('campus', EntityType::class, [
                'class' => Campus::class,
                'choice_label' => 'nom',
                'label' => 'Campus : ',
            ])
            ->add('lieu', EntityType::class, [
                'class' => Lieu::class,
                'choice_label' => 'nom',
                'label' => 'Lieu : ',
                'empty_data' => new Lieu(),
            ])
            ->add('boutonEnregistrer', SubmitType::class, [
                'label' => 'Enregistrer le brouillon',
                'validation_groups' => 'enregistrement',
            ])
            ->add('boutonPublier', SubmitType::class, [
                'label' => 'Publier la sortie',
                // On ajoute des attributs HTML
                'attr' => [
                    'class' => 'btn-success',
                    'onclick' => 'confirm("Voulez-vous publier cette sortie ?")',
                ],
                'validation_groups' => 'publication',
            ])
            ->add('boutonReinitialiser', ResetType::class, [
                'label' => 'Reinitialiser',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Sortie::class,
            'sanitize_html' => true,
        ]);
    }
}
