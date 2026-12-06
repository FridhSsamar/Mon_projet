<?php

namespace App\Controller;

use App\Entity\Prodotto;
use App\Form\ProdottoType;
use App\Repository\ProdottoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MagazzinoController extends AbstractController
{
    #[Route('/magazzino', name: 'app_magazzino')]
    public function index(ProdottoRepository $prodottoRepository): Response
    {
        $prodotti = $prodottoRepository->findAll();

        $disponibili = 0;
        $scortaBassa = 0;
        $esauriti = 0;
        $valoreTotale = 0;

        foreach ($prodotti as $prodotto) {
            $quantita = $prodotto->getQuantita() ?? 0;
            $prezzo = (float) ($prodotto->getPrezzo() ?? 0);
            $valoreTotale += $quantita * $prezzo;

            if ($quantita === 0) {
                $esauriti++;
            } elseif ($quantita < 10) {
                $scortaBassa++;
            } else {
                $disponibili++;
            }
        }

        return $this->render('magazzino/index.html.twig', [
            'prodotti' => $prodotti,
            'disponibili' => $disponibili,
            'scortaBassa' => $scortaBassa,
            'esauriti' => $esauriti,
            'valoreTotale' => $valoreTotale,
        ]);
    }

    #[Route('/magazzino/nuovo', name: 'app_magazzino_nuovo')]
    public function nuovo(Request $request, EntityManagerInterface $entityManager): Response
    {
        $prodotto = new Prodotto();
        $form = $this->createForm(ProdottoType::class, $prodotto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($prodotto);
            $entityManager->flush();

            $this->addFlash('success', 'Prodotto aggiunto con successo.');

            return $this->redirectToRoute('app_magazzino');
        }

        return $this->render('magazzino/nuovo.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/magazzino/{id}/modifica', name: 'app_magazzino_modifica')]
    public function modifica(Prodotto $prodotto, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProdottoType::class, $prodotto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Prodotto aggiornato con successo.');

            return $this->redirectToRoute('app_magazzino');
        }

        return $this->render('magazzino/modifica.html.twig', [
            'form' => $form,
            'prodotto' => $prodotto,
        ]);
    }

   #[Route('/magazzino/{id}/elimina', name: 'app_magazzino_elimina', methods: ['POST'])]
public function elimina(Prodotto $prodotto, Request $request, EntityManagerInterface $entityManager): Response
{
    $this->denyAccessUnlessGranted('ROLE_ADMIN');

    if ($this->isCsrfTokenValid('elimina' . $prodotto->getId(), $request->request->getString('_token'))) {
        $entityManager->remove($prodotto);
        $entityManager->flush();

        $this->addFlash('success', 'Prodotto eliminato con successo.');
    }

    return $this->redirectToRoute('app_magazzino');
}
}