<?php

namespace App\Entity;

use App\Repository\ConsultationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ConsultationRepository::class)]
class Consultation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $numeroconclusion = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateconsultation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroconclusion(): ?int
    {
        return $this->numeroconclusion;
    }

    public function setNumeroconclusion(int $numeroconclusion): static
    {
        $this->numeroconclusion = $numeroconclusion;

        return $this;
    }

    public function getDateconsultation(): ?\DateTime
    {
        return $this->dateconsultation;
    }

    public function setDateconsultation(\DateTime $dateconsultation): static
    {
        $this->dateconsultation = $dateconsultation;

        return $this;
    }
}
