<?php

namespace App\Form;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use App\Entity\CommandePanier;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use App\Entity\Commande;
use App\Entity\Produit;
class CommandePanierType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
  // Sélection de la commande
  ->add('idCommande', EntityType::class, [
    'class' => Commande::class,
    'choice_label' => 'prix', // Remplacer 'prix' par la propriété que vous souhaitez afficher
    'choice_value' => 'id', // Utiliser l'identifiant de la commande comme valeur de l'option
])
// Sélection du produit
->add('idProduit', EntityType::class, [
    'class' => Produit::class,
    'choice_label' => 'nom', // Remplacer 'nom' par la propriété que vous souhaitez afficher
]);
}

public function configureOptions(OptionsResolver $resolver): void
{
$resolver->setDefaults([
'data_class' => CommandePanier::class,
]);
}
}
