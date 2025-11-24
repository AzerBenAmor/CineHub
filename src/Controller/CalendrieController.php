<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CalendrieController extends AbstractController
{
    #[Route('/calendrie', name: 'app_calendrie')]
    public function index(): Response
    {
        return $this->render('calendrie/index.html.twig', [
            'controller_name' => 'CalendrieController',
        ]);
    }
}
