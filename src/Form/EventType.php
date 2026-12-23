<?php

namespace App\Form;

use App\Entity\Event;
use App\Entity\Category;
use App\Entity\Coach;
use App\Entity\Location;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\All;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Titre'])
            ->add('description', TextareaType::class, ['label' => 'Description', 'attr' => ['rows' => 5]])
            ->add('startDate', DateTimeType::class, [
                'label' => 'Début', 'widget' => 'single_text', 'input' => 'datetime_immutable',
            ])
            ->add('endDate', DateTimeType::class, [
                'label' => 'Fin', 'widget' => 'single_text', 'input' => 'datetime_immutable',
            ])
            ->add('price', MoneyType::class, ['label' => 'Prix', 'currency' => 'TND'])
            ->add('nbPlaces', IntegerType::class, ['label' => 'Nombre de places'])
           ->add('capacity', IntegerType::class, ['label' => 'Capacité totale'])
           ->add('category', EntityType::class, [
    'class' => Category::class,
    'choice_label' => 'name',
    'label' => 'Catégorie',
    'placeholder' => 'Choisir une catégorie',
    'required' => false,
])

->add('location', EntityType::class, [
    'class' => Location::class,
    'choice_label' => 'name',
    'label' => 'Lieu',
    'placeholder' => 'Choisir un lieu',
    'required' => false,
])
->add('coach', EntityType::class, [
    'class' => Coach::class,
    'choice_label' => 'fullName',
    'label' => 'Coach',
    'placeholder' => 'Aucun coach',
    'required' => false,
])
->add('imageFiles', FileType::class, [
    'label' => 'Images (JPG, PNG, WEBP, 2 Mo max chacune)',
    'mapped' => false,
    'required' => false,
    'multiple' => true,
    'constraints' => [
        new All([new File(
            maxSize: '2M',
            mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
            mimeTypesMessage: 'Format invalide (JPG, PNG ou WEBP).',
        )]),
    ],
]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Event::class]);
    }
}