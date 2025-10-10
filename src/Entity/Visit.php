<?php

namespace App\Entity;

use App\Enum\VisitStatus;
use App\Repository\VisitRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: VisitRepository::class)]
class Visit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['get_user', 'get_visit'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'visits')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['get_visit'])]
    private ?User $user = null;

    #[ORM\Column]
    #[Groups(['get_user', 'get_visit'])]
    private ?\DateTime $date = null;

    #[ORM\Column(enumType: VisitStatus::class)]
    #[Groups(['get_visit'])]
    private ?VisitStatus $visitStatus = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getVisitStatus(): ?VisitStatus
    {
        return $this->visitStatus;
    }

    public function setVisitStatus(VisitStatus $visitStatus): static
    {
        $this->visitStatus = $visitStatus;

        return $this;
    }
}
