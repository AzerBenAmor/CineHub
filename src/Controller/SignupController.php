<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\AjouterType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SignupController extends AbstractController
{
    #[Route('/signup', name: 'app_signup')]
    public function index(Request $request): Response
    {
        $user = new User();
        $form = $this->createForm(AjouterType::class, $user);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Hashage du mot de passe avant de l'enregistrer dans la base de données
            $user->setMdp(password_hash($user->getMdp(), PASSWORD_DEFAULT));

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($user);
            $entityManager->flush();

            // Redirection vers une page de succès ou autre après l'inscription
            return $this->redirectToRoute('app_login');
        }

        return $this->render('signup/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
