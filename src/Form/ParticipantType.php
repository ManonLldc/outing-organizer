<?php

namespace App\Form;

use App\Entity\Campus;
use App\Entity\Participant;
use App\Entity\Sortie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;

class ParticipantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('mail', EmailType::class, [
                'label' => 'Mail',
            ])
//            ->add('password', PasswordType::class, [
//                'label' => 'Mot de passe',
//            ])
            ->add('MotDePasseClair', PasswordType::class, [
                'label' => 'Mot de passe',
                'required' => false,
                'mapped' => false,
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom',
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
            ])
            ->add('telephone', TextType::class, [
                'label' => 'Téléphone'
            ])
            ->add('pseudo', TextType::class, [
                'label' => 'Pseudo',
            ])
            ->add('boutonEnregistrer', SubmitType::class, [
                'label' => 'Enregistrer',
                // On ajoute des attributs HTML
                'attr' => [
                    'class' => 'btn-success',
                ],
            ])
            ->add('boutonReinitialiser', ResetType::class, [
                'label' => 'Reinitialiser',
            ])

            ->add('image', FileType::class, [
                'label' => 'Ma photo : ',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Image([
                        'maxSize' => '1024k',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger une image valide en PNG ou JPEG',
                    ])
                ]
            ]);

        /*
         * Code généré mais inutilisé
         */
//            ->add('roles')
//            ->add('actif')
//            ->add('sorties', EntityType::class, [
//                'class' => Sortie::class,
//                'choice_label' => 'id',
//                'multiple' => true,
//            ])
//            ->add('campus', EntityType::class, [
////                'class' => Campus::class,
////                'choice_label' => 'id',
//            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Participant::class,
            'sanitize_html' => true,
        ]);
    }
}
