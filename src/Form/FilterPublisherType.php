<?php

namespace App\Form;

use App\Entity\Publisher;
use App\Repository\PublisherRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilterPublisherType extends AbstractType
{
    public function __construct(private readonly PublisherRepository $publisherRepository)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $publishers = $this->publisherRepository->fetchAvailable();
        foreach ($publishers as $index => $publisher) {
            $builder->add('name_'.$index, CheckboxType::class, [
                'label' => $publisher->getName(),
                'required' => false,
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
//            'data_class' => Publisher::class,
        ]);
    }
}
