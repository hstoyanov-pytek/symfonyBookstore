<?php

namespace App\Form;

use App\Entity\Genres;
use App\Repository\GenresRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilterGenreType extends AbstractType
{
    public function __construct(
        private readonly GenresRepository $repository)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $availableGenres = $this->repository->fetchAvailable();
        $filteredGenres = $options['data'];

        foreach ($availableGenres as $index => $genre) {
            $builder->add($genre->getId(), CheckboxType::class, [
                'label' => $genre->getName(),
                'required' => false,
                'value' => $genre->getName(),
                'data' => !empty(array_find($filteredGenres, function (Genres $value) use ($genre) {
                    return $value->getId() === $genre->getId();
                })),
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
