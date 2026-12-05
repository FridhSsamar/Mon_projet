<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MagazzinoController extends AbstractController
{
    #[Route('/magazzino', name: 'app_magazzino')]
    public function index(): Response
    {
        return $this->render('magazzino/index.html.twig', [
            'controller_name' => 'MagazzinoController',
        ]);
    }
}
