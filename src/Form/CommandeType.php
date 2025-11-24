<?php

namespace App\Form;

use App\Entity\Commande;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
class CommandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
      
            // Dans votre méthode de construction de formulaire :
->add('type', ChoiceType::class, [
    'choices' => [
        "" => null, 
        'En espèces' => 'Espéce',
        'En ligne' => 'En ligne',
    ],
    'label' => 'Type de paiement',
    'expanded' => false, // Affiche le menu déroulant
    'multiple' => false, // Sélection unique
])
            ->add('prix')
            ->add('etat',ChoiceType::class, [
                'choices' => [
                    // message d'erreur si la valeur est vide
                    
                    "" => null, // si le champ est vide 
                    

                    'En cours' => 'En cours',
                    'Livre' => 'Livre',
                    

                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Commande::class,
        ]);
    }
}
