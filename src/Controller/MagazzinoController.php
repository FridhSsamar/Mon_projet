<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MagazzinoController extends AbstractController
{
   #[Route('/magazzino', name: 'app_magazzino')]
    #[Route('/magazzino', name: 'app_magazzino')]
    #[Route('/magazzino', name: 'app_magazzino')]
    public function index(): Response
    {
        $prodotti = [
            ['sku' => 'SKU-001', 'nome' => 'Cavo USB-C 2m', 'quantita' => 25, 'prezzo' => 9.90],
            ['sku' => 'SKU-002', 'nome' => 'Tastiera Meccanica', 'quantita' => 6, 'prezzo' => 59.00],
            ['sku' => 'SKU-003', 'nome' => 'Mouse Wireless', 'quantita' => 0, 'prezzo' => 24.50],
        ];

        $disponibili = count(array_filter($prodotti, fn($p) => $p['quantita'] >= 10));
        $scortaBassa = count(array_filter($prodotti, fn($p) => $p['quantita'] > 0 && $p['quantita'] < 10));
        $esauriti = count(array_filter($prodotti, fn($p) => $p['quantita'] === 0));

        $valoreTotale = array_reduce(
            $prodotti,
            fn(float $carry, array $p): float => $carry + ($p['quantita'] * $p['prezzo']),
            0.0
        );

        return $this->render('magazzino/index.html.twig', [
            'controller_name' => 'MagazzinoController',
            'prodotti' => $prodotti,
            'disponibili' => $disponibili,
            'scorta_bassa' => $scortaBassa,
            'esauriti' => $esauriti,
            'valore_totale' => $valoreTotale,
        ]);
    }
}
