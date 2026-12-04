<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Constraints\NotCompromisedPassword;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, ['label' => 'Prénom'])
            ->add('lastName', TextType::class, ['label' => 'Nom'])
            ->add('email')
            ->add('phone', TextType::class, ['label' => 'Téléphone', 'required' => false])
            ->add('agreeTerms', CheckboxType::class, [
                                'mapped' => false,
                'constraints' => [
                    new IsTrue(
                        message: 'You should agree to our terms.',
                    ),
                ],
            ])
            ->add('plainPassword', PasswordType::class, [
                                // instead of being set onto the object directly,
                // this is read and encoded in the controller
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => [
                    new NotBlank(
                        message: 'Veuillez entrer un mot de passe',
                    ),
                    new Length(
            min: 8,
            minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères',
            max: 4096,
        ),
                new Regex(
            pattern: '/[A-Z]/',
            message: 'Le mot de passe doit contenir au moins une majuscule.',
        ),
        new Regex(
            pattern: '/[a-z]/',
            message: 'Le mot de passe doit contenir au moins une minuscule.',
        ),
        new Regex(
            pattern: '/[0-9]/',
            message: 'Le mot de passe doit contenir au moins un chiffre.',
        ),
        new Regex(
            pattern: '/[\W_]/',
            message: 'Le mot de passe doit contenir au moins un caractère spécial.',
        ),
        new NotCompromisedPassword(message: 'Ce mot de passe est trop courant ou a fuité.'
        ),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
