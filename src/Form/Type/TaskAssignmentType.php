<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\DTO\TaskDTO;
use App\Entity\FlatMate;
use App\Entity\GeneralTask;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaskAssignmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('generalTask', EntityType::class, [
                'class'        => GeneralTask::class,
                'choice_label' => 'description',
                'disabled'     => true,
                'label'        => 'cleaningRota.task',
            ])
            ->add('flatMate', EntityType::class, [
                'class'        => FlatMate::class,
                'choice_label' => 'firstName',
                'required'     => false,
                'label'        => 'cleaningRota.flatMate',
                'placeholder'  => 'cleaningRota.notAssigned',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TaskDTO::class,
        ]);
    }
}
