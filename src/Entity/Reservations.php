<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reservations
 *
 * @ORM\Table(name="reservations", indexes={@ORM\Index(name="reservations_ibfk_1", columns={"IDUtilisateur"}), @ORM\Index(name="reservations_ibfk_2", columns={"FilmID"})})
 * @ORM\Entity
 */
class Reservations
{
    /**
     * @var int
     *
     * @ORM\Column(name="ReservationID", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $reservationid;

    /**
     * @var int|null
     *
     * @ORM\Column(name="FilmID", type="integer", nullable=true, options={"default"="NULL"})
     */
    private $filmid = NULL;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="DateReservation", type="date", nullable=true, options={"default"="NULL"})
     */
    private $datereservation = 'NULL';

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="HeureReservation", type="time", nullable=true, options={"default"="NULL"})
     */
    private $heurereservation = 'NULL';

    /**
     * @var int|null
     *
     * @ORM\Column(name="NombrePlacesReservees", type="integer", nullable=true, options={"default"="NULL"})
     */
    private $nombreplacesreservees = NULL;

    /**
     * @var int
     *
     * @ORM\Column(name="NombrePlacesDisponibles", type="integer", nullable=false)
     */
    private $nombreplacesdisponibles;

    /**
     * @var \User
     *
     * @ORM\ManyToOne(targetEntity="User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="IDUtilisateur", referencedColumnName="id")
     * })
     */
    private $idutilisateur;

    public function getReservationid(): ?int
    {
        return $this->reservationid;
    }

    public function getFilmid(): ?int
    {
        return $this->filmid;
    }

    public function setFilmid(?int $filmid): static
    {
        $this->filmid = $filmid;

        return $this;
    }

    public function getDatereservation(): ?\DateTimeInterface
    {
        return $this->datereservation;
    }

    public function setDatereservation(?\DateTimeInterface $datereservation): static
    {
        $this->datereservation = $datereservation;

        return $this;
    }

    public function getHeurereservation(): ?\DateTimeInterface
    {
        return $this->heurereservation;
    }

    public function setHeurereservation(?\DateTimeInterface $heurereservation): static
    {
        $this->heurereservation = $heurereservation;

        return $this;
    }

    public function getNombreplacesreservees(): ?int
    {
        return $this->nombreplacesreservees;
    }

    public function setNombreplacesreservees(?int $nombreplacesreservees): static
    {
        $this->nombreplacesreservees = $nombreplacesreservees;

        return $this;
    }

    public function getNombreplacesdisponibles(): ?int
    {
        return $this->nombreplacesdisponibles;
    }

    public function setNombreplacesdisponibles(int $nombreplacesdisponibles): static
    {
        $this->nombreplacesdisponibles = $nombreplacesdisponibles;

        return $this;
    }

    public function getIdutilisateur(): ?User
    {
        return $this->idutilisateur;
    }

    public function setIdutilisateur(?User $idutilisateur): static
    {
        $this->idutilisateur = $idutilisateur;

        return $this;
    }


}
