<?php

namespace App\Form;

use App\Entity\Contact;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactType extends AbstractType
{
    // Constante réutilisable dans le controller et les templates Twig
    public const CATEGORIES = [
        'Ami'      => 'Ami',
        'Collègue' => 'Collègue',
        'Famille'  => 'Famille',
        'Autre'    => 'Autre',
    ];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $inputClass = 'w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-gray-500';

        $builder
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'attr'  => ['placeholder' => 'Jean', 'class' => $inputClass],
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'attr'  => ['placeholder' => 'Dupont', 'class' => $inputClass],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr'  => ['placeholder' => 'jean@example.com', 'class' => $inputClass],
            ])
            ->add('telephone', TelType::class, [
                'label'    => 'Téléphone',
                'required' => false,
                'attr'     => ['placeholder' => '06 00 00 00 00', 'class' => $inputClass],
            ])
            // ChoiceType génère un <select> avec les options définies dans CATEGORIES
            ->add('categorie', ChoiceType::class, [
                'label'   => 'Catégorie',
                'choices' => self::CATEGORIES,
                'attr'    => ['class' => $inputClass],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Contact::class]);
    }
}