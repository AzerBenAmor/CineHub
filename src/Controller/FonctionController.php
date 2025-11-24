<?php

namespace App\Controller;
use App\Entity\Produit;

use App\Entity\PlanAlim;
use App\Repository\ProduitRepository;
use App\Repository\ProductRepository;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Request; // Assurez-vous d'importer la classe Request depuis le composant HttpFoundation
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FonctionController extends AbstractController
{
    #[Route('/fonction', name: 'app_fonction')]
    public function index(): Response
    {
        return $this->render('fonction/index.html.twig', [
            'controller_name' => 'FonctionController',
        ]);
    }

// /**
//      * @Route("/listArb", name="listArb", methods={"GET"})
//      */
//     public function list(ProduitRepository $FootRepository): Response
//     {
//         // Configure Dompdf according to your needs
//         $pdfoptions = new Options();
//         $pdfoptions->set('defaultFont', 'Arial');
//         $pdfoptions->set('tempDir', '.\www\DaryGym\public\uploads\images');


//         // Instantiate Dompdf with our options
//         $dompdf = new Dompdf($pdfoptions);
//         // Retrieve the HTML generated in our twig file
//         $html = $this->renderView('repas/show.html.twig', [
//             'categorie' => $FootRepository->findAll(),
//         ]);
//         // Load HTML to Dompdf
//         $dompdf->loadHtml($html);

//         // (Optional) Setup the paper size and orientation 'portrait' or 'portrait'
//         $dompdf->setPaper('A4', 'portrait');

//         // Render the HTML as PDF
//         $dompdf->render();

//         // Output the generated PDF to Browser (inline view)
//         $dompdf->stream("mypdf.pdf", [
//             "Attachment" => false
//         ]);
//     }
  


    /**
 * @Route("/TrierspcASC", name="triespc",methods={"GET"})
 */
public function trierSpecialite(Request $request, ProduitRepository $produitRepository): Response
{
    // Utilisez directement la méthode trie() du repository
    $produits = $produitRepository->trie();

    return $this->render('produit/index.html.twig', [
        'produits' => $produits, // Utilisez la même variable 'produits' dans les deux actions
    ]);
}

/**
 * @Route("/TrierspcDESC", name="triespcDESC",methods={"GET"})
 */
public function trierSp(Request $request, ProduitRepository $produitRepository): Response
{
    // Utilisez directement la méthode trie() du repository
    $produits = $produitRepository->trieDes();

    return $this->render('produit/index.html.twig', [
        'produits' => $produits, // Utilisez la même variable 'produits' dans les deux actions
    ]);
}
// statistique des produits par ordre croissant du prix

    /**
     * @Route("/statistiques", name="statistiques",methods={"GET"})
     * 
     */
    public function statistiques(ProduitRepository $produitRepository): Response
    {
        $produits = $produitRepository->statistiques();
        return $this->render('produit/stat.html.twig', [
            'produits' => $produits,
        ]);
    }



#[Route('/pdf/{idp}', name: 'PDF_Seance', methods: ['GET'])]
public function pdf(Request $request, produitRepository $ProduitRepository)
{
    // Récupérer l'ID du produit depuis la requête
    $idProduit = $request->attributes->get('idp');

    // Trouver le produit correspondant à l'ID
    $produit = $ProduitRepository->find($idProduit);

    if (!$produit) {
        throw $this->createNotFoundException('Produit non trouvé avec ID: '.$idProduit);
    }

    // Configurez Dompdf selon vos besoins
    $pdfOptions = new Options();
    $pdfOptions->set('defaultFont', 'Arial');

    // Instancier Dompdf avec nos options
    $dompdf = new Dompdf($pdfOptions);

    // Récupérer le HTML généré dans notre fichier twig, en passant le produit unique
    $html = $this->renderView('produit/PDF.html.twig', [
        'produit' => $produit,
    ]);

    // Charger le HTML dans Dompdf
    $dompdf->loadHtml($html);
    // Définir la taille et l'orientation du papier
    $dompdf->setPaper('A4', 'portrait');

    // Rendre le HTML en PDF
    $dompdf->render();

    // Générer le contenu du fichier PDF
    $output = $dompdf->output();

    // Écrire le fichier dans le répertoire temporaire
    $pdfFilepath = tempnam(sys_get_temp_dir(), 'pdf');
    file_put_contents($pdfFilepath, $output);

    // Retourner le PDF en tant que réponse
    return new BinaryFileResponse($pdfFilepath);
    $imageData = file_get_contents($this->getParameter('kernel.project_dir') . '/public/uploads/images/' . $produit->getImage());
$html = $this->renderView('produit/PDF.html.twig', [
    'produit' => $produit,
    'imageData' => $imageData,
]);

}

// pdf2
#[Route('/pdf/{idp}', name: 'PDF_Seance', methods: ['GET'])]
public function pdf1(Request $request, produitRepository $ProduitRepository)
{
    // Récupérer l'ID du produit depuis la requête
    $idCommande = $request->attributes->get('idp');

    // Trouver le produit correspondant à l'ID
    $commande = $ProduitRepository->find($idCommande);

    if (!$commande) {
        throw $this->createNotFoundException('Produit non trouvé avec ID: '.$idCommande);
    }

    // Configurez Dompdf selon vos besoins
    $pdfOptions = new Options();
    $pdfOptions->set('defaultFont', 'Arial');

    // Instancier Dompdf avec nos options
    $dompdf = new Dompdf($pdfOptions);

    // Récupérer le HTML généré dans notre fichier twig, en passant le produit unique
    $html = $this->renderView('commande/PDF.html.twig', [
        'commande' => $commande,
    ]);

    // Charger le HTML dans Dompdf
    $dompdf->loadHtml($html);
    // Définir la taille et l'orientation du papier
    $dompdf->setPaper('A4', 'portrait');

    // Rendre le HTML en PDF
    $dompdf->render();

    // Générer le contenu du fichier PDF
    $output = $dompdf->output();

    // Écrire le fichier dans le répertoire temporaire
    $pdfFilepath = tempnam(sys_get_temp_dir(), 'pdf');
    file_put_contents($pdfFilepath, $output);

    // Retourner le PDF en tant que réponse
    return new BinaryFileResponse($pdfFilepath);
    $imageData = file_get_contents($this->getParameter('kernel.project_dir') . '/public/uploads/images/' . $commande->getImage());
$html = $this->renderView('produit/PDF.html.twig', [
    'commande' => $commande,
    'imageData' => $imageData,
]);

}

// methode de code QR pour chaque produit selon l'idp
#[Route('/codeqrcode/{idp}', name: 'codeqrcode', methods: ['GET'])]
public function codeqrcode(ProduitRepository $ProduitRepository, $idp)  
{
    $produit = $ProduitRepository->find($idp);
    return $this->render('produit/codeQr.html.twig', [
        'produit' => $produit,
    ]);

}
}