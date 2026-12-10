<?php

namespace App\Form;

use App\Entity\Languages;
use App\Repository\LanguagesRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilterLanguageType extends AbstractType
{
    public function __construct(private readonly LanguagesRepository $languagesRepository)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $languages = $this->languagesRepository->fetchAvailable();
        foreach ($languages as $index => $language) {
            $builder->add('name_'.$index, CheckboxType::class, [
                'label' => $language->getName(),
                'required' => false,
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
//            'data_class' => Languages::class,
        ]);
    }
}
