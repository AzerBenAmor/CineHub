<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Stripe;
use Stripe\Checkout\Session;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[Route('/stripe')]
class StripeController extends AbstractController
{
    #[Route('/', name: 'createCharge', methods: ['GET', 'POST'])]
    public function createCharge(Request $request): Response
    {
        // Récupérer l'identifiant du produit depuis la requête
        $idp = $request->request->get('idp');

        // Récupérer les détails du produit depuis la base de données
        // Ici, les détails sont des valeurs fictives. Vous devez les remplacer par les vrais détails de votre produit.
        $quantite = 10;
        $prix = 20;
// Calculer le prix total
$sousTotal = $quantite * $prix;
$tva = $sousTotal * 0.20; // Supposons une TVA de 20%
$total = $sousTotal + $tva;
        // Configuration de l'API Stripe
        \Stripe\Stripe::setApiKey($_ENV["STRIPE_SECRET"]);
        \Stripe\Stripe::setApiVersion('2024-04-10');

        // Création de la session Stripe
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'DZD',
                    'unit_amount' => $total * 100,
                     // Montant total en centimes (100 centimes = 1 DZD)
                    'product_data' => [
                        'name' => 'caffée',
                        'description' => 'Description du produit',
                        
                    ],
                               

                  
                ],
                'quantity' => $quantite, // Quantité de produits
            ]],
            'mode' => 'payment',
            'success_url' => $this->generateUrl('app_stripe_success', [], UrlGeneratorInterface::ABSOLUTE_URL),
            'cancel_url' => $this->generateUrl('app_stripe_cancel', [], UrlGeneratorInterface::ABSOLUTE_URL),
        ]);

        $this->addFlash(
            'success',
            'Payment Successful!'
        );
        // Redirection vers l'URL de la session Stripe
        return $this->redirect($session->url, Response::HTTP_SEE_OTHER);
    }

    /**
     * @Route("/success", name="app_stripe_success")
     */
    public function success(): Response
    {
        $this->addFlash('success', 'Paiement réussi!');
        return $this->redirect('http://127.0.0.1:8000/payement');
    }
    
    /**
     * @Route("/cancel", name="app_stripe_cancel")
     */
    public function cancel(): Response
    {
        $this->addFlash('error', 'Paiement annulé!');
        return $this->redirect('http://127.0.0.1:8000/panier');
    }
}
