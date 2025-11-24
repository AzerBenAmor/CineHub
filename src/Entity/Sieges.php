<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Sieges
 *
 * @ORM\Table(name="sieges", indexes={@ORM\Index(name="ReservationID", columns={"ReservationID"})})
 * @ORM\Entity
 */
class Sieges
{
    /**
     * @var int
     *
     * @ORM\Column(name="SiegeID", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $siegeid;

    /**
     * @var string|null
     *
     * @ORM\Column(name="NumeroSiege", type="string", length=50, nullable=true, options={"default"="NULL"})
     */
    private $numerosiege = 'NULL';

    /**
     * @var string
     *
     * @ORM\Column(name="Statut", type="string", length=20, nullable=false)
     */
    private $statut;

    /**
     * @var \Reservations
     *
     * @ORM\ManyToOne(targetEntity="Reservations")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="ReservationID", referencedColumnName="ReservationID")
     * })
     */
    private $reservationid;

    public function getSiegeid(): ?int
    {
        return $this->siegeid;
    }

    public function getNumerosiege(): ?string
    {
        return $this->numerosiege;
    }

    public function setNumerosiege(?string $numerosiege): static
    {
        $this->numerosiege = $numerosiege;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getReservationid(): ?Reservations
    {
        return $this->reservationid;
    }

    public function setReservationid(?Reservations $reservationid): static
    {
        $this->reservationid = $reservationid;

        return $this;
    }


}
