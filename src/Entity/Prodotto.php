<?php

namespace App\Entity;

use App\Repository\ProdottoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: ProdottoRepository::class)]
class Prodotto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

   #[Assert\NotBlank(message: 'Il codice SKU è obbligatorio.')]
#[Assert\Length(max: 50, maxMessage: 'Il codice SKU non può superare {{ limit }} caratteri.')]
private ?string $sku = null;

   #[Assert\NotBlank(message: 'Il nome del prodotto è obbligatorio.')]
#[Assert\Length(min: 2, max: 120, minMessage: 'Il nome deve avere almeno {{ limit }} caratteri.')]
private ?string $nome = null;

#[Assert\NotNull(message: 'La quantità è obbligatoria.')]
#[Assert\PositiveOrZero(message: 'La quantità non può essere negativa.')]
private ?int $quantita = null;

   #[Assert\NotNull(message: 'Il prezzo è obbligatorio.')]
#[Assert\Positive(message: 'Il prezzo deve essere maggiore di zero.')]
private ?string $prezzo = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSku(): ?string
    {
        return $this->sku;
    }

    public function setSku(string $sku): static
    {
        $this->sku = $sku;

        return $this;
    }

    public function getNome(): ?string
    {
        return $this->nome;
    }

    public function setNome(string $nome): static
    {
        $this->nome = $nome;

        return $this;
    }

    public function getQuantita(): ?int
    {
        return $this->quantita;
    }

    public function setQuantita(int $quantita): static
    {
        $this->quantita = $quantita;

        return $this;
    }

    public function getPrezzo(): ?string
    {
        return $this->prezzo;
    }

    public function setPrezzo(string $prezzo): static
    {
        $this->prezzo = $prezzo;

        return $this;
    }
}