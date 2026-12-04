<?php

namespace App\Entity;

use App\Repository\TasksRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TasksRepository::class)]
class Tasks
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Validation: Task name is required
    #[Assert\NotBlank(message: 'Task name is required.')]
    #[ORM\Column(length: 255)]
    private ?string $nomTask = null;

    // Validation: Fee must be 0 or positive
    #[Assert\NotBlank(message: 'Fee is required.')]
    #[Assert\PositiveOrZero(message: 'Fee cannot be negative.')]
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $honoraire = null;

    // Validation: Tool is required
    #[Assert\NotBlank(message: 'Tool is required.')]
    #[ORM\Column(length: 255)]
    private ?string $outil = null;

    // Validation: Number of days must be positive
    #[Assert\NotBlank(message: 'Number of days is required.')]
    #[Assert\Positive(message: 'Number of days must be greater than 0.')]
    #[ORM\Column(length: 255)]
    private ?string $nbreJours = null;

    #[ORM\Column(length: 50)]
    private ?string $statut = 'À faire';

    #[ORM\ManyToOne(inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ProjetDev $projetDev = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomTask(): ?string
    {
        return $this->nomTask;
    }

    public function setNomTask(string $nomTask): static
    {
        $this->nomTask = $nomTask;

        return $this;
    }

    public function getHonoraire(): ?string
    {
        return $this->honoraire;
    }

    public function setHonoraire(string $honoraire): static
    {
        $this->honoraire = $honoraire;

        return $this;
    }

    public function getOutil(): ?string
    {
        return $this->outil;
    }

    public function setOutil(string $outil): static
    {
        $this->outil = $outil;

        return $this;
    }

    public function getNbreJours(): ?string
    {
        return $this->nbreJours;
    }

    public function setNbreJours(string $nbreJours): static
    {
        $this->nbreJours = $nbreJours;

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

    public function getProjetDev(): ?ProjetDev
    {
        return $this->projetDev;
    }

    public function setProjetDev(?ProjetDev $projetDev): static
    {
        $this->projetDev = $projetDev;

        return $this;
    }
}
