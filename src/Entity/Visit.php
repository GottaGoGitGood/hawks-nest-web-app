<?php

namespace App\Entity;

use App\Enum\Reason;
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
    #[Groups(['get_visit'])]
    private ?\DateTime $visitDate = null;

    #[ORM\Column]
    #[Groups(['get_user', 'get_visit'])]
    private ?\DateTime $creationDate = null;

    #[ORM\Column(enumType: Reason::class)]
    #[Groups(['get_visit'])]
    private ?Reason $reason = null;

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

    public function getVisitDate(): ?\DateTime
    {
        return $this->visitDate;
    }

    public function setVisitDate(\DateTime $visitDate): static
    {
        $this->visitDate = $visitDate;

        return $this;
    }

    public function getCreationDate(): ?\DateTime
    {
        return $this->creationDate;
    }

    public function setCreationDate(\DateTime $creationDate): static
    {
        $this->creationDate = $creationDate;

        return $this;
    }

    public function getReason(): ?Reason
    {
        return $this->reason;
    }

    public function setReason(Reason $reason): static
    {
        $this->reason = $reason;

        return $this;
    }
}
