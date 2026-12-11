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
        $filteredAuthors = $options['data'];

        foreach ($availableAuthors as $index => $author) {
            $builder->add($author->getId(), CheckboxType::class, [
                'label' => $author->getName(),
                'required' => false,
                'value' => $author->getName(),
                //                 if its not null, set is as checked
                'data' => !empty(array_find($filteredAuthors, function (Author $value) use ($author) {
                    return $value->getId() === $author->getId();
                })),
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
    }
}
