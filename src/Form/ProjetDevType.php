<?php

namespace App\Form;

use App\Entity\ProjetDev;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class ProjetDevType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomProjet', TextType::class, [
                'label' => 'Project Name',
            ])
            ->add('created_At', DateType::class, [
                'label' => 'Created At',
                'widget' => 'single_text',
                'attr' => [
                    'min' => '2002-01-01',
                    'max' => (new \DateTime())->format('Y-m-d'),
                ],
            ])
            ->add('outil', ChoiceType::class, [
                'label' => 'Programming Language / Tool',
                'choices' => [
                    'PHP' => 'PHP',
                    'Symfony' => 'Symfony',
                    'JavaScript' => 'JavaScript',
                    'React' => 'React',
                    'Python' => 'Python',
                    'Java' => 'Java',
                    'C#' => 'C#',
                    'HTML / CSS' => 'HTML / CSS',
                ],
                'placeholder' => 'Select a language / tool',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Duration (days)',
            ])
            ->add('image', FileType::class, [
                'label' => 'Project Image (Upload)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '5M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                            'image/webp',
                        ],
                        'mimeTypesMessage' => 'Please upload a valid image (JPG, PNG, GIF, WEBP)',
                    ])
                ],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Save',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProjetDev::class,
        ]);
    }
}
