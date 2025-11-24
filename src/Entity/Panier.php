<?php

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Produit;

/**
 * Panier
 *
 * @ORM\Table(name="panier")
 * @ORM\Entity
 */
class Panier
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     * @ORM\Column(name="id_panier", type="integer")
     */
    private $idPanier;

    /**
     * @ORM\Column(name="quantite", type="integer", nullable=false)
     * @Assert\NotBlank(message="Veuillez renseigner le champ quantite.")
     * @Assert\GreaterThan(value=0, message="La quantite doit être supérieure à 0.")
     * @Assert\LessThan(value=1000, message="La quantite doit être inférieure à 1000.")
     * @Assert\Type(type="integer", message="La quantite doit être un nombre entier.")
     */
    private $quantite;

    /**
     * @ORM\ManyToOne(targetEntity=Produit::class, inversedBy="panier")
     * @ORM\JoinColumn(name="idp", referencedColumnName="idp", nullable=false)
     */
    private $produit;

    public function getIdPanier(): ?int
    {
        return $this->idPanier;
    }

    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): self
    {
        $this->quantite = $quantite;
        return $this;
    }

    public function getProduit(): ?Produit
    {
        return $this->produit;
    }

    public function setProduit(?Produit $produit): self
    {
        $this->produit = $produit;
        return $this;
    }
}
