<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\DTO\FlatMateDTO;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FlatMateType extends AbstractType
{
    public function __construct(
        private readonly Security $security,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label'    => 'flatMates.firstName',
            ])
            ->add('lastName', TextType::class, [
                'label'    => 'flatMates.lastName',
            ])
            ->add('username', TextType::class, [
                'label'    => 'flatMates.username',
                'required' => true,
            ])
            ->add('password', PasswordType::class, [
                'required'    => false,
                'label'       => 'flatMates.password.hint',
            ]);
        if ($this->security->isGranted('ROLE_ADMIN_FLATMATE')) {
            $builder->add('roles', ChoiceType::class, [
                'label'    => 'flatMates.role',
                'choices'  => [
                    'flatMates.flatMate' => 'ROLE_FLATMATE',
                    'Admin'              => 'ROLE_ADMIN_FLATMATE',
                ],
                'expanded' => false,
                'multiple' => false,
                'required' => true,
            ]);
        }
        $builder->add('imageFile', FileType::class, [
            'label'    => 'flatMates.image',
            'required' => false,
        ])
            ->add('image', HiddenType::class, [
                'required' => false,
                'mapped'   => false,
            ])
            ->add('save', SubmitType::class, [
                'label' => 'button.save',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'      => FlatMateDTO::class,
            //   'csrf_protection' => false,
        ]);
    }
}
