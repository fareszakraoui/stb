<?php

namespace App\Form;

use App\Entity\Collaborateur;
use App\Entity\Conge;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CongeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $today = (new \DateTime('today'))->format('Y-m-d');

        $builder
            ->add('collaborateur', EntityType::class, [
                'class' => Collaborateur::class,
                'choice_label' => 'nomComplet',
                'label' => 'Collaborateur',
                'attr' => ['class' => 'form-select'],
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Type de congé',
                'choices' => [
                    'Congé annuel' => 'Congé annuel',
                    'Congé maladie' => 'Congé maladie',
                    'Congé maternité' => 'Congé maternité',
                    'Congé sans solde' => 'Congé sans solde',
                    'Congé exceptionnel' => 'Congé exceptionnel',
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('dateDebut', DateType::class, [
                'label' => 'Date de début (≥ aujourd\'hui)',
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control',
                    'id' => 'conge_dateDebut',
                    'min' => $today,
                ],
            ])
            ->add('dateFin', DateType::class, [
                'label' => 'Date de fin (> date début)',
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control',
                    'id' => 'conge_dateFin',
                    'min' => $today,
                ],
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'En attente' => 'En attente',
                    'Approuvé' => 'Approuvé',
                    'Refusé' => 'Refusé',
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('motif', TextareaType::class, [
                'label' => 'Motif',
                'required' => false,
                'attr' => ['class' => 'form-control', 'rows' => 3],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Conge::class]);
    }
}
