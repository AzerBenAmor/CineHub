<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;
/**
 * Categorie
 *
 * @ORM\Table(name="categorie")
 * @ORM\Entity
 */
class Categorie
{
    /**
     * @var int
     *
     * @ORM\Column(name="id_categori", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idCategori;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string", length=255, nullable=false)
     */
    // faire un controle de saisie pour la description
    #[ORM\Column(length: 40, unique: false, type: "text", nullable: false,  name: "description"),
    ]
     
    
    #[Assert\NotBlank(message: "veuillez renseigner le champ description."),
    
     // le nom contient au moin deux caractères
    
    // le minimum de description est 12 caractères 
    
    // le minimum de description est 12 caractères 
    Assert\Length(
        min: 12, minMessage: 'La description doit contenir au moins {{ limit }} caractères',
        max: 40, maxMessage: 'La description ne doit pas contenir plus de {{ limit }} caractères'
    ),
    
    
    ]

    private $description;

    public function getIdCategori(): ?int
    {
        return $this->idCategori;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

/**
     * @ORM\OneToMany(targetEntity="App\Entity\Produit", mappedBy="categorie")
     */

    private $produits;

    public function getProduits(): ?Produit
    {
        return $this->produits;
    }

    public function setProduits(?Produit $produits): self
    {
        $this->produits = $produits;

        return $this;
    }

  
}
