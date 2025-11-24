<?php

namespace App\Controller;

use App\Entity\CommandePanier;
use App\Form\CommandePanierType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/commande/panier')]
class CommandePanierController extends AbstractController
{
    #[Route('/', name: 'app_commande_panier_index', methods: ['GET'])]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $commandePaniers = $entityManager
            ->getRepository(CommandePanier::class)
            ->findAll();

        return $this->render('commande_panier/index.html.twig', [
            'commande_paniers' => $commandePaniers,
        ]);
    }

    #[Route('/new', name: 'app_commande_panier_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Création d'une nouvelle instance de CommandePanier
        $commandePanier = new CommandePanier();
        
        // Création du formulaire avec CommandePanierType
        $form = $this->createForm(CommandePanierType::class, $commandePanier);
        
        // Gestion de la soumission du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion de la persistance de l'entité CommandePanier
            $entityManager->persist($commandePanier);
            $entityManager->flush();

            // Redirection après le succès de la création de CommandePanier
            return $this->redirectToRoute('app_commande_panier_index', [], Response::HTTP_SEE_OTHER);
        }

        // Affichage du formulaire
        return $this->renderForm('commande_panier/new.html.twig', [
            'commande_panier' => $commandePanier,
            'form' => $form,
        ]);
    }
    #[Route('/{id}', name: 'app_commande_panier_show', methods: ['GET'])]
    public function show(CommandePanier $commandePanier): Response
    {
        return $this->render('commande_panier/show.html.twig', [
            'commande_panier' => $commandePanier,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_commande_panier_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, CommandePanier $commandePanier, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CommandePanierType::class, $commandePanier);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_commande_panier_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('commande_panier/edit.html.twig', [
            'commande_panier' => $commandePanier,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_commande_panier_delete', methods: ['POST'])]
    public function delete(Request $request, CommandePanier $commandePanier, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$commandePanier->getId(), $request->request->get('_token'))) {
            $entityManager->remove($commandePanier);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_commande_panier_index', [], Response::HTTP_SEE_OTHER);
    }
}
