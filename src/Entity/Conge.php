<?php

namespace App\Entity;

use App\Repository\CongeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: CongeRepository::class)]
#[ORM\Table(name: 'conge')]
class Conge
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'conges', targetEntity: Collaborateur::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Le collaborateur est obligatoire.')]
    private ?Collaborateur $collaborateur = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: 'La date de début est obligatoire.')]
    #[Assert\GreaterThanOrEqual(
        value: 'today',
        message: 'La date de début doit être supérieure ou égale au présent (aujourd\'hui).'
    )]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: 'La date de fin est obligatoire.')]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(length: 100)]
    private ?string $type = 'Congé annuel';

    #[ORM\Column(length: 50)]
    private ?string $statut = 'En attente';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $motif = null;

    #[Assert\Callback]
    public function validateDates(ExecutionContextInterface $context, mixed $payload): void
    {
        $today = new \DateTime('today');

        if ($this->dateDebut !== null) {
            $dateDebutOnly = (clone $this->dateDebut)->setTime(0, 0, 0);
            if ($dateDebutOnly < $today) {
                $context->buildViolation('La date de début doit être supérieure ou égale au présent (aujourd\'hui).')
                    ->atPath('dateDebut')
                    ->addViolation();
            }
        }

        if ($this->dateDebut !== null && $this->dateFin !== null) {
            $dateDebutOnly = (clone $this->dateDebut)->setTime(0, 0, 0);
            $dateFinOnly = (clone $this->dateFin)->setTime(0, 0, 0);
            if ($dateFinOnly <= $dateDebutOnly) {
                $context->buildViolation('La date de fin doit être strictement supérieure à la date de début.')
                    ->atPath('dateFin')
                    ->addViolation();
            }
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCollaborateur(): ?Collaborateur
    {
        return $this->collaborateur;
    }
    public function setCollaborateur(?Collaborateur $collaborateur): static
    {
        $this->collaborateur = $collaborateur;
        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }
    public function setDateDebut(\DateTimeInterface $dateDebut): static
    {
        $this->dateDebut = $dateDebut;
        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }
    public function setDateFin(\DateTimeInterface $dateFin): static
    {
        $this->dateFin = $dateFin;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }
    public function setType(string $type): static
    {
        $this->type = $type;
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

    public function getMotif(): ?string
    {
        return $this->motif;
    }
    public function setMotif(?string $motif): static
    {
        $this->motif = $motif;
        return $this;
    }

    public function getNombreJours(): int
    {
        if ($this->dateDebut && $this->dateFin) {
            return $this->dateDebut->diff($this->dateFin)->days + 1;
        }
        return 0;
    }
}
