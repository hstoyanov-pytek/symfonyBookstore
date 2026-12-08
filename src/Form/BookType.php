<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Languages;
use App\Entity\Publisher;
use App\Enum\Genres;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class BookType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'priority' => 20,
            ])
            ->add('datePublished', null, [
                'widget' => 'single_text',
                'priority' => 7,
            ])
            ->add('genre', EnumType::class, [
                'class' => Genres::class,
                'choice_label' => 'value',
                'priority' => 9,
            ])
            ->add('languages', EntityType::class, [
                'class' => Languages::class,
                'choice_label' => 'name',
                'multiple' => true,
                'priority' => 8,
            ])
            ->add('coverPath', FileType::class, [
                'label' => 'Cover path (image)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Assert\File(
                        maxSize: '1024k',
                        extensions: ['jpg', 'jpeg', 'png', 'webp'],
                        extensionsMessage: 'Please upload a valid image'
                    ),
                ],
                'priority' => 0,
            ])
            ->add('author', EntityType::class, [
                'class' => Author::class,
                'choice_label' => 'name',
                'priority' => 10,
            ])
            ->add('publisher', EntityType::class, [
                'class' => Publisher::class,
                'choice_label' => 'name',
                'priority' => 6,
            ])
            ->add('available', null, [
                'priority' => -1,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
        ]);
    }
}
