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
            ->add('authors', FilterAuthorType::class, ['data' => $options['data']['filteredAuthors']])
            ->add('languages', FilterLanguageType::class, ['data' => $options['data']['filteredLanguages']])
            ->add('genres', FilterGenreType::class, ['data' => $options['data']['filteredGenres']])
            ->add('publishers', FilterPublisherType::class, ['data' => $options['data']['filteredPublishers']])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'method' => 'GET',
        ]);
    }
}
