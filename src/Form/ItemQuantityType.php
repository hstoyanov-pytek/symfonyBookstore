<?php

namespace App\Form;

use App\Entity\BasketItem;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ItemQuantityType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('quantity', NumberType::class, ['label' => ''])
            ->add('id', HiddenType::class, ['mapped' => false, 'data'=> $options['fieldId']])
            ->add('update', SubmitType::class, ['label' => 'Update Quantity'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'method' => 'POST',
            'data_class' => BasketItem::class,
            'fieldId' => null,
        ]);
    }
}
