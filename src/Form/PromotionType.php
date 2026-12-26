<?php

namespace App\Form;

use App\Entity\Promotion;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PromotionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, ['label' => 'Code (ex : ETE25)', 'attr' => ['style' => 'text-transform:uppercase']])
            ->add('discountPercent', IntegerType::class, ['label' => 'Réduction (%)', 'attr' => ['min' => 1, 'max' => 100]])
            ->add('startDate', DateTimeType::class, ['label' => 'Début', 'widget' => 'single_text', 'input' => 'datetime_immutable'])
            ->add('endDate', DateTimeType::class, ['label' => 'Fin', 'widget' => 'single_text', 'input' => 'datetime_immutable'])
            ->add('maxUses', IntegerType::class, ['label' => 'Utilisations max (vide = illimité)', 'required' => false])
            ->add('isActive', CheckboxType::class, ['label' => 'Active', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Promotion::class]);
    }
}
