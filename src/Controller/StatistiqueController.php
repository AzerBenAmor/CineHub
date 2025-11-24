<?php

namespace App\Controller;

use App\Entity\Produit;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;

class StatistiqueController extends AbstractController
{
    #[Route('/statistique', name: 'app_statistique_index')]
    public function statistiqueProduitPrix(EntityManagerInterface $manager): Response
    {
        $produits = $manager->getRepository(Produit::class)->findAll();
        $produitsPrixQuantite = [];
        foreach ($produits as $produit) {
            $produitsPrixQuantite[] = [
                'nom' => $produit->getNom(),
                'prix' => $produit->getPrix(),
                'quantite' => $produit->getQuantite(),
            ];
        }
        return $this->render('statistique/index.html.twig', [
            'produitsPrixQuantite' => $produitsPrixQuantite,
        ]);
    }
}
