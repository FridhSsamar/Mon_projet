<?php

namespace App\Controller;

use App\Repository\ProdottoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MagazzinoController extends AbstractController
{
    #[Route('/magazzino', name: 'app_magazzino')]
    public function index(ProdottoRepository $prodottoRepository): Response
    {
        $prodotti = $prodottoRepository->findAll();

        $disponibili = count(array_filter($prodotti, fn($p) => ($p->getQuantita() ?? 0) >= 10));
        $scortaBassa = count(array_filter($prodotti, fn($p) => ($p->getQuantita() ?? 0) > 0 && ($p->getQuantita() ?? 0) < 10));
        $esauriti = count(array_filter($prodotti, fn($p) => ($p->getQuantita() ?? 0) === 0));

        $valoreTotale = array_reduce(
            $prodotti,
            fn(float $carry, $p): float => $carry + (($p->getQuantita() ?? 0) * ($p->getPrezzo() ?? 0.0)),
            0.0
        );

        return $this->render('magazzino/index.html.twig', [
            'prodotti' => $prodotti,
            'disponibili' => $disponibili,
            'scortaBassa' => $scortaBassa,
            'esauriti' => $esauriti,
            'valoreTotale' => $valoreTotale,
        ]);
    }
}