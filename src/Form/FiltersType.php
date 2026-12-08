<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FiltersType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('authorFilterForm', FilterAuthorType::class, [])
            ->add('languageFilterForm', FilterLanguageType::class, [])
            ->add('genreFilterForm', FilterGenreType::class, [])
            ->add('publisherFilterForm', FilterPublisherType::class, [])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
