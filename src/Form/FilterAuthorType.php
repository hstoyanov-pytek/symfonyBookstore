<?php

namespace App\Form;

use App\Entity\Author;
use App\Repository\AuthorRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilterAuthorType extends AbstractType
{
    public function __construct(
        private readonly AuthorRepository $authorRepository,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $availableAuthors = $this->authorRepository->fetchAvailable();

        foreach ($availableAuthors as $index => $author) {
            $builder->add('name_'.$index, CheckboxType::class, [
                'label' => $author->getName(),
                'required' => false,
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Author::class,
        ]);
    }
}
