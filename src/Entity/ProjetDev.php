<?php

namespace App\Entity;

use App\Repository\ProjetDevRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProjetDevRepository::class)]
class ProjetDev
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Validation: Project name cannot be empty
    #[Assert\NotBlank(message: 'Project name is required.')]
    #[ORM\Column(length: 255)]
    private ?string $nomProjet = null;

    // Validation: Creation date must be between 2002-01-01 and today
    #[Assert\NotBlank(message: 'Creation date is required.')]
    #[Assert\GreaterThanOrEqual('2002-01-01', message: 'The creation date must be from 2002 onwards.')]
    #[Assert\LessThanOrEqual('today', message: 'The creation date cannot be in the future.')]
    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $created_At = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    // Validation: Duration must be a positive integer (> 0)
    #[Assert\NotBlank(message: 'Duration is required.')]
    #[Assert\Positive(message: 'Duration must be greater than 0.')]
    #[ORM\Column]
    private ?int $duree = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    // Programming language / tool used for the project (used for filtering)
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $outil = null;

    /**
     * @var Collection<int, Tasks>
     */
    #[ORM\OneToMany(targetEntity: Tasks::class, mappedBy: 'projetDev', orphanRemoval: true)]
    private Collection $tasks;

    public function __construct()
    {
        $this->tasks = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomProjet(): ?string
    {
        return $this->nomProjet;
    }

    public function setNomProjet(string $nomProjet): static
    {
        $this->nomProjet = $nomProjet;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->created_At;
    }

    public function setCreatedAt(\DateTimeInterface $created_At): static
    {
        $this->created_At = $created_At;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(int $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getOutil(): ?string
    {
        return $this->outil;
    }

    public function setOutil(?string $outil): static
    {
        $this->outil = $outil;

        return $this;
    }

    /**
     * @return Collection<int, Tasks>
     */
    public function getTasks(): Collection
    {
        return $this->tasks;
    }

    public function addTask(Tasks $task): static
    {
        if (!$this->tasks->contains($task)) {
            $this->tasks->add($task);
            $task->setProjetDev($this);
        }

        return $this;
    }

    public function removeTask(Tasks $task): static
    {
        if ($this->tasks->removeElement($task)) {
            if ($task->getProjetDev() === $this) {
                $task->setProjetDev(null);
            }
        }

        return $this;
    }

    /**
     * Additionne les honoraires de toutes les Tasks associées à ce projet.
     */
    public function getCoutTotal(): float
    {
        $total = 0.0;
        foreach ($this->tasks as $task) {
            $total += (float) $task->getHonoraire();
        }
        return $total;
    }

    /**
     * Calcule le pourcentage de tâches ayant le statut "Terminé".
     */
    public function getPourcentageTermine(): int
    {
        $total = $this->tasks->count();
        if ($total === 0) {
            return 0;
        }
        $terminees = 0;
        foreach ($this->tasks as $task) {
            if ($task->getStatut() === 'Terminé') {
                $terminees++;
            }
        }
        return (int) round(($terminees / $total) * 100);
    }

    public function __toString(): string
    {
        return (string) $this->nomProjet;
    }
}
