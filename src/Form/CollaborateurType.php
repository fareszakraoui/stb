<?php

namespace App\Form;

use App\Entity\Collaborateur;
use App\Entity\Pole;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CollaborateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('matricule', TextType::class, [
                'label' => 'Matricule',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: STB-001',
                    'required' => 'required',
                ],
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom (Lettres uniquement)',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: Ben Ali',
                    'pattern' => "[a-zA-ZÀ-ÿ\s\'-]+",
                    'title' => 'Le nom doit contenir uniquement des lettres',
                    'required' => 'required',
                ],
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom (Lettres uniquement)',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: Mohamed',
                    'pattern' => "[a-zA-ZÀ-ÿ\s\'-]+",
                    'title' => 'Le prénom doit contenir uniquement des lettres',
                    'required' => 'required',
                ],
            ])
            ->add('telephone', TextType::class, [
                'label' => 'Téléphone (8 chiffres)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: 20123456',
                    'maxlength' => '8',
                    'pattern' => '[0-9]{8}',
                    'title' => 'Le numéro de téléphone doit contenir exactement 8 chiffres',
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: prenom.nom@stb.com.tn',
                    'id' => 'collaborateur_email',
                ],
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Adresse',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Chercher une adresse...',
                    'id' => 'collaborateur_adresse',
                    'autocomplete' => 'off',
                ],
            ])
            ->add('poste', TextType::class, [
                'label' => 'Poste (Lettres uniquement)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: Ingénieur Logiciel',
                    'pattern' => "[a-zA-ZÀ-ÿ\s\'-]*",
                    'title' => 'Le poste doit contenir uniquement des lettres',
                ],
            ])
            ->add('dateRecrutement', DateType::class, [
                'label' => 'Date de recrutement',
                'widget' => 'single_text',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Actif' => 'Actif',
                    'Inactif' => 'Inactif',
                    'Archivé' => 'Archivé',
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('pole', EntityType::class, [
                'class' => Pole::class,
                'choice_label' => 'nom',
                'label' => 'Pôle / Département',
                'required' => false,
                'placeholder' => '-- Sélectionner un pôle --',
                'attr' => ['class' => 'form-select'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Collaborateur::class]);
    }
}
