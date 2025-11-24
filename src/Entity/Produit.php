<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
/**
 * Produit
 *
 * @ORM\Table(name="produit", indexes={@ORM\Index(name="id_cat", columns={"id_cat"})})
 * @ORM\Entity
 */
class Produit
{
    /**
     * @var int
     *
     * @ORM\Column(name="idp", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idp;

    /**
     * @var string
     *
     * @ORM\Column(name="nom", type="string", length=255, nullable=false)
     */
    #[ORM\Column(length: 150, unique: false), 

// le nom doit contenir au moins deux caractères
]
    #[Assert\NotBlank(message: "veuillez renseigner le champ nom."),

        // le nom doit contenir au moins deux caractères
        Assert\Regex(
            pattern: '/[a-zA-Z]/',
            message: 'Le nom ne doit contenir que des caractères'
        ), // le nom contient au moin deux caractères

        Assert\Length(
            min: 3, minMessage: 'La description doit contenir au moins {{ limit }} caractères',
            max: 10, maxMessage: 'La description ne doit pas contenir plus de {{ limit }} caractères'
        ),
        
        ]
    private $nom;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string", length=255, nullable=false)
     */
    #[ORM\Column(length: 40, unique: false, type: "text", nullable: false,  name: "description"),
]
 

#[Assert\NotBlank(message: "veuillez renseigner le champ description."),

 // le nom contient au moin deux caractères

// le minimum de description est 12 caractères 

// le minimum de description est 12 caractères 
Assert\Length(
    min: 12, minMessage: 'La description doit contenir au moins {{ limit }} caractères',
    max: 400, maxMessage: 'La description ne doit pas contenir plus de {{ limit }} caractères'
),


]
    
    private $description;

    /**
     * @var float
     *
     * @ORM\Column(name="prix", type="float", precision=10, scale=0, nullable=false)
     */
    #[ORM\Column(length: 40, unique: false, type: "float", nullable: false,  name: "prix"),
]
#[Assert\NotBlank(message: "veuillez renseigner le champ prix."),




  Assert\Type("float", message: "Le prix doit etre de type float."),

  // le prix doit etre supperieure a 0
  Assert\GreaterThan(0, message: "La quantite doit etre superieure a 0."),
  ]
 
    private $prix;

    /**
     * @var int
     *
     * @ORM\Column(name="quantite", type="integer", nullable=false)
     */

     #[ORM\Column(length: 40, unique: false, type: "float", nullable: false,  name: "quantite"),


  Assert\NotBlank(message: "veuillez renseigner le champ quantite."),

  // le quantite doive etre supperieure a 0

  Assert\GreaterThan(0, message: "La quantite doit etre superieure a 0."),

  // le quantite doit etre inferieure a 1000

  Assert\LessThan(1000, message: "La quantite doit etre inferieure a 1000."),

  // la quantite doit etre des nombre entier

  Assert\Type("integer", message: "La quantite doit etre des nombre entier."),
]
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="image", type="string", length=255, nullable=false)
     */
    
    private $image;

    /**
     * @var int
     *
     * @ORM\Column(name="id_cat", type="integer", nullable=false)
     */
    // faire un controle de saisie pour l'idCat
    #[ORM\Column(length: 40, unique: false, type: "integer", nullable: false,  name: "id_cat"),

    Assert\NotBlank(message: "veuillez renseigner le champ idCat."),

    // l'id cat doit etre supperieure a 0 et existe dans la table Categories

    Assert\GreaterThan(0, message: "L'id cat doit etre superieure a 0."),

    
    ]



   private $idCat;

    /**
     * @var string
     *
     * @ORM\Column(name="certif", type="string", length=255, nullable=false)
     */
    
    #[ORM\Column(length: 40, unique: false, type: "text", nullable: false,  name: "certif"),

    Assert\NotBlank(message: "veuillez renseigner le champ certif."),

    // le nom contient au moin deux caractères
    Assert\Length(min: 2, minMessage: "Le nom doit contenir au moin deux caractères.")

    ]
    private $certif;

    

    public function getIdp(): ?int
    {
        return $this->idp;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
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

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(float $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getIdCat(): ?int
    {
        return $this->idCat;
    }

    public function setIdCat(int $idCat): static
    {
        $this->idCat = $idCat;

        return $this;
    }

    public function getCertif(): ?string
    {
        return $this->certif;
    }

    public function setCertif(string $certif): static
    {
        $this->certif = $certif;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->idCat;
    }

    public function setCategorie(Categorie $categorie): self
    {
        $this->idCat = $categorie->getIdCategori();

        return $this;

    }
    
}
