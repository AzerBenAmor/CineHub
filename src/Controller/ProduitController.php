<?php

namespace App\Controller;

use App\Entity\Panier;
use Symfony\Component\DependencyInjection\Compiler\AutowirePass;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Entity\Produit;
use App\Form\ProduitType;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

#[Route('/produit')]
class ProduitController extends AbstractController
{
    #[Route('/', name: 'app_produit_index', methods: ['GET'])]
    public function index(EntityManagerInterface $entityManager, PaginatorInterface $paginator, Request $request): Response
    {

        $produits = $entityManager
            ->getRepository(Produit::class)
            ->findAll();
        $pagination = $paginator->paginate(
            $produits, // RequeQuery, // La query à paginer
            $request->query->getInt('page', 1), // Récupérer le numéro de page à partir de la requête, 1 par défaut
            3 // Nombre d'éléments par page
        );

        return $this->render('produit/index.html.twig', [
            'produits' => $produits,
            'pagination' => $pagination,
        ]);
    }

    // affiche le categorie selectionne

    // card produit
    #[Route('/card', name: 'app_produit_card', methods: ['GET'])]
    public function card(EntityManagerInterface $entityManager, PaginatorInterface $paginator, Request $request): Response
    {
        // Récupérer tous les repas depuis le repository
        $produitRepository = $entityManager->getRepository(Produit::class);
        $produitQuery = $produitRepository->findAll();

        // Paginer les résultats
        $pagination = $paginator->paginate(
            $produitQuery, // La query à paginer
            $request->query->getInt('page', 1), // Récupérer le numéro de page à partir de la requête, 1 par défaut
            3 // Nombre d'éléments par page
        );

        // Récupérer les produits de la pagination
        $produits = $pagination->getItems();

        return $this->render('produit/card.html.twig', [
            'pagination' => $pagination,
            'produits' => $produits, // Transmettre les produits au template
        ]);
    }

    // #[Route('/new', name: 'app_produit_new', methods: ['GET', 'POST'])]
    // public function new(Request $request, EntityManagerInterface $entityManager,ProduitRepository $produitRepository): Response
    // {
    //     // Récupérez les catégories disponibles depuis la base de données
    //     // Fetch products from the database
    //     $produits = $produitRepository->findAll();
    //     $produit = new Produit();
    //     $form = $this->createForm(ProduitType::class, $produit);
    //     $form->handleRequest($request);

    //     if ($form->isSubmitted() && $form->isValid()) {
    //         $produit=$form->getData();
    //         if ($form->get('image')->getData() !== null) {
    //             $imageFile = $form->get('image')->getData();
    //             $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
    //             $safeFilename = $originalFilename;
    //             $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();
    //             $imageFile->move(
    //                 $this->getParameter('image_directory'),
    //                 $newFilename
    //             );
    //             $produit->setImage($newFilename);
    //         }
    //         $entityManager->persist($produit);
    //         $entityManager->flush();

    //         return $this->redirectToRoute('app_produit_index', [], Response::HTTP_SEE_OTHER);
    //     }

    //     return $this->renderForm('produit/new.html.twig', [
    //         'produit' => $produit,
    //         'form' => $form,
    //     ]);
    // }
    #[Route('/new', name: 'app_produit_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, ProduitRepository $produitRepository): Response
    {
        // Fetch products from the database
        $produits = $produitRepository->findAll();

        $produit = new Produit();
        $form = $this->createForm(ProduitType::class, $produit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Si une image a été téléchargée
            $imageFile = $form->get('image')->getData();
            $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $originalFilename;
            $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();
            $imageFile->move(
                $this->getParameter('image_directory'),
                $newFilename
            );
            $produit->setImage($newFilename);

            // Enregistrer le produit en base de données
            $entityManager->persist($produit);
            $entityManager->flush();
            $this->addFlash(
                'add',
                'Add successfully!'
            );
            // Rediriger vers une page de confirmation ou une autre action
            return $this->redirectToRoute('app_produit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('produit/new.html.twig', [
            'produit' => $produit,
            'form' => $form->createView(),
        ]);
    }
    #[Route('/{idp}', name: 'app_produit_show', methods: ['GET'])]
    public function show(Produit $produit): Response
    {
        return $this->render('produit/show.html.twig', [
            'produit' => $produit,
        ]);
    }

    #[Route('card/{idp}', name: 'app_produit_cardbyid', methods: ['GET'])]
    public function cardbyid(Produit $produit): Response
    {

        return $this->render('produit/cardbyid.html.twig', [
            'produit' => $produit,
        ]);
    }


    // ajouter une produit au panier
    #[Route('/produitadd/{idp}', name: 'card_add', methods: ['GET', 'POST'])]
    public function addProduct(Produit $produit, SessionInterface $session, EntityManagerInterface $entityManager): Response
    {

        // Récupérer le panier depuis la session
        $panier = $session->get('panier', []);
        $idp = $produit->getIdp();
        if (!empty($panier[$idp])) {
            $panier[$idp]++;
        } else {
            $panier[$idp] = 27;
        }
        $panierItem = new Panier();
        $panierItem->setProduit($produit);
        $panierItem->setQuantite($panier[$idp]); // Par défaut, la quantité est 1

        // Enregistrer l'élément du panier dans la base de données
        $entityManager->persist($panierItem);
        $entityManager->flush();
        // on souvegarde dans la session
        $session->set('panier', $panier);

        // Mettre à jour le panier dans la session


        // Rediriger vers la page du panier ou une autre page selon vos besoins
        return $this->redirectToRoute('app_panier_index');
    }
    // rederige vers le page payement

    #[Route('/payer', name: 'app_produit_payer', methods: ['GET'])]
    public function payer(Produit $produit): Response
    {
        return $this->render('produit/payement.html.twig', [
            'produit' => $produit,
        ]);
    }

    #[Route('/{idp}/edit', name: 'app_produit_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Produit $produit, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProduitType::class, $produit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $produit = $form->getData();
            if ($form->get('image')->getData() !== null) {
                $imageFile = $form->get('image')->getData();
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $originalFilename;
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();
                $imageFile->move(
                    $this->getParameter('image_directory'),
                    $newFilename
                );
                $produit->setImage($newFilename);
            }
            $entityManager->flush();

            return $this->redirectToRoute('app_produit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('produit/edit.html.twig', [
            'produit' => $produit,
            'form' => $form,
        ]);
    }

    #[Route('/{idp}', name: 'app_produit_supprimer', methods: ['POST'])]
    public function supprimer(Request $request, Produit $produit, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('supprimer' . $produit->getIdp(), $request->request->get('_token'))) {
            $entityManager->remove($produit);
            $entityManager->flush();
            $this->addFlash(
                'del',
                'delet successfully!'
            );
        
        }

        return $this->redirectToRoute('app_produit_index', [], Response::HTTP_SEE_OTHER);
    }



    // methode recherche d'un produit par son nom lorsque l'utilisateur clique sur le bouton rechercher
    #[Route('/backrechercheAjax', name: 'backrechercheAjax')]
    public function searchAjax(Request $request, ProduitRepository $categories): Response
    {
        // Retrieve the search query parameter from the request
        $query = $request->query->get('q');

        // If the query is empty, return all results
        if (empty($query)) {
            $categorie = $categories->findAll();
        } else {
            // Otherwise, search for meals by name
            $categorie = $categories->findProduitByNom($query);
        }

        // Render the template with the results
        $html = $this->renderView("categorie/index.html.twig", [
            "categories" => $categorie,
        ]);

        // Return the HTML response
        return new Response($html);
    }
}
