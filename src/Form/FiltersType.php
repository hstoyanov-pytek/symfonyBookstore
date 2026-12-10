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
//            ->add('authors', FilterAuthorType::class, ['data' => $options['data']['authors'], 'selectedFilters' => $options['data']['filters']])
            ->add('authors', FilterAuthorType::class, ['data' => $options['data']['authors']])
            ->add('languages', FilterLanguageType::class)
            ->add('genres', FilterGenreType::class)
            ->add('publishers', FilterPublisherType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'method' => 'GET',
        ]);
    }
}
