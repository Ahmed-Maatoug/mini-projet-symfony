<?php

namespace App\Form;

use App\Entity\ProjetDev;
use App\Entity\Tasks;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TasksType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomTask', TextType::class, [
                'label' => 'Task Name',
            ])
            ->add('honoraire', NumberType::class, [
                'label' => 'Fee (DT)',
                'scale' => 2,
            ])
            ->add('nbreJours', TextType::class, [
                'label' => 'Number of Days',
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Status',
                'choices' => [
                    'À faire' => 'À faire',
                    'En cours' => 'En cours',
                    'Terminé' => 'Terminé',
                ],
            ])
            ->add('projetDev', EntityType::class, [
                'class' => ProjetDev::class,
                'choice_label' => 'nomProjet',
                'label' => 'Associated Project',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Save',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Tasks::class,
        ]);
    }
}
