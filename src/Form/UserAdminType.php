<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class UserAdminType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $user = $options['data'];

        $passwordConstraints = [
            new Length(min: 8, minMessage: 'Minimum 8 caractères.', max: 4096),
            new Regex(pattern: '/[A-Z]/', message: 'Au moins une majuscule.'),
            new Regex(pattern: '/[a-z]/', message: 'Au moins une minuscule.'),
            new Regex(pattern: '/[0-9]/', message: 'Au moins un chiffre.'),
            new Regex(pattern: '/[\W_]/', message: 'Au moins un caractère spécial.'),
        ];
        if ($options['is_new']) {
            array_unshift($passwordConstraints, new NotBlank(message: 'Le mot de passe est obligatoire.'));
        }

        $builder
            ->add('firstName', TextType::class, ['label' => 'Prénom'])
            ->add('lastName', TextType::class, ['label' => 'Nom'])
            ->add('email', EmailType::class, ['label' => 'Email'])
            ->add('phone', TextType::class, ['label' => 'Téléphone', 'required' => false])
            ->add('role', ChoiceType::class, [
                'label' => 'Rôle',
                'mapped' => false,
                'choices' => ['Client' => 'ROLE_USER', 'Administrateur' => 'ROLE_ADMIN'],
                'data' => in_array('ROLE_ADMIN', $user->getRoles(), true) ? 'ROLE_ADMIN' : 'ROLE_USER',
            ])
            ->add('isBlocked', CheckboxType::class, ['label' => 'Compte bloqué', 'required' => false])
            ->add('plainPassword', PasswordType::class, [
                'label' => $options['is_new'] ? 'Mot de passe' : 'Nouveau mot de passe',
                'mapped' => false,
                'required' => $options['is_new'],
                'help' => $options['is_new'] ? null : 'Laisser vide pour ne pas changer.',
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => $passwordConstraints,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'is_new' => false,
        ]);
    }
}
