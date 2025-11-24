<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Produit;
use Doctrine\ORM\Query\Expr\Select;
use PHPUnit\Framework\Error\Notice;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;

class ProduitType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('description')
            ->add('prix')
            
            ->add('quantite')
            // Ajout du champ pour l'image
            ->add('image', FileType::class, [
                'label'       => 'Choisir une image',
                'mapped'      => false,
                'help'        => 'Maximum 500 Ko par image',
                'required'    => false,
                'constraints' => [
                    new NotBlank([ // Ajoute la contrainte NotBlank
                        'message' => 'Veuillez ajouter une image',
                    ]),
                    // le champ ne doit pas être vide
                    
                    
                    new File([
                        'maxSize'        => '600K',
                        'maxSizeMessage' => 'L\'image est trop lourde ({{ size }} {{ suffix }}), la taille maximale autorisée est de 500 Ko',
                        'mimeTypes'      => [
                            'image/gif',
                            'image/jpeg',
                            'image/png',
                            'image/svg+xml',
                            
                        ],
                        'mimeTypesMessage' => "Merci de fournir une image valide (types acceptés : gif, jpeg, jpg, png, svg)",
                    ]),
                   
                ],
            ])
            ->add('certif')    
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' =>  function (Categorie $categorie) : string {
                    return $categorie->getDescription();
                },
                
           
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner une catégorie.']),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Produit::class,
        ]);
    }


}
