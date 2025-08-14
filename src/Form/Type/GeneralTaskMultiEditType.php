<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\DTO\GeneralTaskCollectionDTO;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GeneralTaskMultiEditType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('generalTasks', CollectionType::class, [
            'entry_type'    => GeneralTaskType::class,
            'allow_add'     => true,
            'allow_delete'  => true,
            'by_reference'  => false,
        ])
            ->add('hasGeneralTasks', HiddenType::class, [
                'mapped' => false,
                'data'   => '1',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'      => GeneralTaskCollectionDTO::class,
        ]);
    }
}
