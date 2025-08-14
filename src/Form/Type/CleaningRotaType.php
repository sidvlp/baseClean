<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\DTO\CleaningRotaDTO;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CleaningRotaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateValidFrom', DateTimeType::class, [
                'label'    => 'cleaningRota.startDate',
            ])
            ->add('dateValidUntil', DateTimeType::class, [
                'label'    => 'cleaningRota.endDate',
            ])
            ->add('tasks', CollectionType::class, [
                'entry_type'    => TaskAssignmentType::class,
                'allow_add'     => true,
                'allow_delete'  => true,
                'by_reference'  => false,
                'prototype'     => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => CleaningRotaDTO::class,
            'validation_groups' => function (FormInterface $form): array {
                /** @var CleaningRotaDTO $data */
                $data = $form->getData();

                return $data->cleaningRota === null ? ['Default', 'create'] : ['Default', 'edit'];
            },
        ]);
    }
}
