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
        $filteredLanguages = $options['data'];

        foreach ($languages as $index => $language) {
            $builder->add($language->getId(), CheckboxType::class, [
                'label' => $language->getName(),
                'required' => false,
                'value' => $language->getName(),
                'data' => !empty(array_find($filteredLanguages, function (Languages $value) use ($language) {
                    return $value->getId() === $language->getId();
                })),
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
